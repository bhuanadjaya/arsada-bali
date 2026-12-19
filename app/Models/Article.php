<?php

namespace App\Models;

use App\Enums\ArticleSource;
use App\Enums\ArticleStatus;
use App\Support\HtmlSanitizer;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'source', 'hospital_id', 'category_id', 'title', 'slug', 'excerpt', 'body',
    'cover_image_path', 'cover_image_url', 'source_url', 'source_url_hash',
    'source_published_at', 'ingested_at', 'status', 'published_at', 'author_id',
])]
class Article extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'source' => ArticleSource::class,
            'status' => ArticleStatus::class,
            'source_published_at' => 'datetime',
            'ingested_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Hospital, $this> */
    public function hospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class);
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return BelongsTo<User, $this> */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** @param Builder<Article> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', ArticleStatus::Published)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /** Newest first by the date shown to readers. @param Builder<Article> $query */
    public function scopeLatestFirst(Builder $query): void
    {
        $query->orderByDesc('published_at')->orderByDesc('id');
    }

    /** @param Builder<Article> $query */
    public function scopeFromSource(Builder $query, ArticleSource $source): void
    {
        $query->where('source', $source);
    }

    public function isFromHospital(): bool
    {
        return $this->source === ArticleSource::Hospital;
    }

    /** Hospital article that only carries a summary; the full text lives on the RS site. */
    public function isExcerptOnly(): bool
    {
        return $this->isFromHospital() && blank($this->body);
    }

    /** Date readers see: publication date on the source site, falling back to our own. */
    public function displayDate(): ?Carbon
    {
        return $this->isFromHospital()
            ? ($this->source_published_at ?? $this->published_at)
            : $this->published_at;
    }

    /** Name shown on the source badge. */
    public function sourceName(): string
    {
        if ($this->isFromHospital()) {
            return $this->hospital?->short_name ?: ($this->hospital?->name ?? 'RS Anggota');
        }

        return 'ARSADA Bali';
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if ($this->cover_image_path) {
                return Storage::disk('public')->url($this->cover_image_path);
            }

            return $this->cover_image_url;
        });
    }

    /** Body HTML, sanitized again on output as defence in depth. */
    protected function safeBody(): Attribute
    {
        return Attribute::get(fn (): string => $this->body
            ? ($this->isFromHospital()
                ? HtmlSanitizer::scraped($this->body)
                : HtmlSanitizer::editor($this->body))
            : '');
    }

    /** Plain-text summary for cards and meta description. */
    public function summary(int $limit = 180): string
    {
        $text = $this->excerpt ?: strip_tags((string) $this->body);

        return Str::limit(trim(preg_replace('/\s+/u', ' ', html_entity_decode($text))), $limit, '…', preserveWords: true);
    }

    /** Unique slug from a title, adding a short random suffix on collision. */
    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($title), 180, '') ?: 'berita';
        $slug = $base;

        while (static::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId, fn (Builder $q) => $q->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.Str::lower(Str::random(5));
        }

        return $slug;
    }
}
