<?php

namespace App\Actions;

use App\Enums\ArticleSource;
use App\Enums\ArticleStatus;
use App\Exceptions\IngestRejectedException;
use App\Jobs\DownloadArticleCover;
use App\Models\Article;
use App\Models\Category;
use App\Models\Hospital;
use App\Support\HtmlSanitizer;
use App\Support\SourceUrl;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Throwable;

/**
 * Stores one article pushed by the external hospital-news scraper.
 *
 * Idempotent on source_url_hash: a known URL updates title/excerpt/body/image when
 * they changed, and never touches the moderation status.
 */
class IngestHospitalArticle
{
    /** @var array<string, Hospital|null> */
    private array $hospitals = [];

    private ?Category $category = null;

    /**
     * @param  array<string, mixed>  $item
     *
     * @throws IngestRejectedException
     */
    public function handle(array $item): IngestResult
    {
        $data = $this->validate($item);
        $hospital = $this->resolveHospital($data['hospital_slug']);

        $this->assertSameHost($hospital, $data['source_url']);

        $hash = SourceUrl::hash($data['source_url']);
        $attributes = $this->contentAttributes($hospital, $data);

        $article = Article::withTrashed()->where('source_url_hash', $hash)->first();

        $result = match (true) {
            $article !== null && $article->trashed() => IngestResult::Skipped,
            $article !== null => $this->updateExisting($article, $attributes),
            default => $this->create($hospital, $data, $hash, $attributes),
        };

        $hospital->forceFill(['last_ingested_at' => now()])->saveQuietly();

        return $result;
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    private function validate(array $item): array
    {
        $validator = Validator::make($item, [
            'hospital_slug' => ['required', 'string', 'max:255'],
            'source_url' => ['required', 'string', 'max:2048', 'url:http,https'],
            'title' => ['required', 'string', 'max:500'],
            'excerpt' => ['nullable', 'string', 'max:20000'],
            'body_html' => ['nullable', 'string', 'max:1000000'],
            'image_url' => ['nullable', 'string', 'max:2048', 'url:http,https'],
            'published_at' => ['nullable', 'date'],
        ]);

        if ($validator->fails()) {
            throw new IngestRejectedException($validator->errors()->first());
        }

        return $validator->validated();
    }

    private function resolveHospital(string $slug): Hospital
    {
        if (! array_key_exists($slug, $this->hospitals)) {
            $this->hospitals[$slug] = Hospital::query()->where('slug', $slug)->first();
        }

        $hospital = $this->hospitals[$slug];

        if ($hospital === null) {
            throw new IngestRejectedException("RS dengan slug '{$slug}' tidak dikenal.");
        }

        if (! $hospital->scrape_enabled) {
            throw new IngestRejectedException("Pengambilan berita untuk {$hospital->name} tidak diaktifkan.");
        }

        return $hospital;
    }

    private function assertSameHost(Hospital $hospital, string $sourceUrl): void
    {
        $expected = $hospital->websiteHost();

        if ($expected === null) {
            throw new IngestRejectedException("URL situs resmi {$hospital->name} belum diatur.");
        }

        $actual = Hospital::normalizeHost($sourceUrl);

        if ($actual !== $expected) {
            throw new IngestRejectedException("Host source_url ({$actual}) tidak cocok dengan situs {$hospital->name} ({$expected}).");
        }
    }

    /**
     * Title/excerpt/body/image as they should be stored for this hospital's settings.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function contentAttributes(Hospital $hospital, array $data): array
    {
        $body = HtmlSanitizer::scraped($data['body_html'] ?? null) ?: null;
        $excerpt = $this->plainText($data['excerpt'] ?? null) ?: $this->plainText($body);

        if ($hospital->excerpt_only) {
            $body = null;
            $excerpt = Str::limit($excerpt, max(50, $hospital->max_excerpt_chars), '…', preserveWords: true);
        }

        $attributes = [
            'title' => Str::limit($this->plainText($data['title']), 250, '…', preserveWords: true),
            'excerpt' => $excerpt ?: null,
            'body' => $body,
            'cover_image_url' => $data['image_url'] ?? null,
        ];

        if ($publishedAt = $this->parseDate($data['published_at'] ?? null)) {
            $attributes['source_published_at'] = $publishedAt;
        }

        if ($attributes['title'] === '') {
            throw new IngestRejectedException('Judul kosong setelah HTML dibersihkan.');
        }

        return $attributes;
    }

    /** @param array<string, mixed> $attributes */
    private function updateExisting(Article $article, array $attributes): IngestResult
    {
        $article->fill($attributes);

        if (! $article->isDirty()) {
            return IngestResult::Skipped;
        }

        $coverChanged = $article->isDirty('cover_image_url');
        $article->save();

        if ($coverChanged) {
            $this->queueCoverDownload($article);
        }

        return IngestResult::Updated;
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $attributes
     */
    private function create(Hospital $hospital, array $data, string $hash, array $attributes): IngestResult
    {
        $autoPublish = (bool) config('arsada.ingest.auto_publish');

        $article = Article::create([
            ...$attributes,
            'source' => ArticleSource::Hospital,
            'hospital_id' => $hospital->id,
            'category_id' => $this->category()->id,
            'slug' => Article::uniqueSlug($attributes['title']),
            'source_url' => $data['source_url'],
            'source_url_hash' => $hash,
            'ingested_at' => now(),
            'status' => $autoPublish ? ArticleStatus::Published : ArticleStatus::Pending,
            'published_at' => $autoPublish ? now() : null,
        ]);

        $this->queueCoverDownload($article);

        return IngestResult::Created;
    }

    private function queueCoverDownload(Article $article): void
    {
        if ($article->cover_image_url && $article->hospital?->download_covers) {
            DownloadArticleCover::dispatch($article);
        }
    }

    private function category(): Category
    {
        return $this->category ??= Category::firstOrCreate(
            ['slug' => Category::HOSPITAL],
            ['name' => 'Berita RS Anggota'],
        );
    }

    private function plainText(?string $value): string
    {
        if (blank($value)) {
            return '';
        }

        // Sanitize first so the contents of <script>/<style> are dropped, not kept as text.
        $html = str_replace(['<br>', '<br/>', '<br />', '</p>', '</li>'], ' ', HtmlSanitizer::scraped($value));
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    private function parseDate(?string $value): ?Carbon
    {
        if (blank($value)) {
            return null;
        }

        try {
            return Carbon::parse($value)->setTimezone(config('app.timezone'));
        } catch (Throwable) {
            return null;
        }
    }
}
