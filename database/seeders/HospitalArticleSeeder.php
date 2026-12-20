<?php

namespace Database\Seeders;

use App\Enums\ArticleSource;
use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\Hospital;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Satu berita terbaru per RS anggota, diambil dari situs resmi RS (per 19 Des 2026).
 * Gambar memakai URL asli di situs sumber (cover_image_url), tidak diunduh.
 * Body dikosongkan (excerpt_only): halaman detail menautkan ke source_url.
 */
class HospitalArticleSeeder extends Seeder
{
    public function run(): void
    {
        $categoryId = Category::where('slug', 'berita-rs-anggota')->value('id')
            ?? throw new \RuntimeException('Kategori berita-rs-anggota belum di-seed.');

        $hospitals = Hospital::pluck('id', 'slug');
        $rows = require __DIR__.'/data/hospitals.php';

        foreach ($rows as $row) {
            $item = $row['latest_article'];

            if ($item === null) {
                continue;
            }

            $publishedAt = Carbon::parse($item['source_published_at'], 'Asia/Makassar');
            $hash = hash('sha256', rtrim($item['source_url'], '/'));

            $article = Article::firstOrNew(['source_url_hash' => $hash]);

            $article->fill([
                'source' => ArticleSource::Hospital,
                'hospital_id' => $hospitals[$row['slug']],
                'category_id' => $categoryId,
                'title' => $item['title'],
                'excerpt' => $item['excerpt'],
                'body' => null,
                'cover_image_url' => $item['cover_image_url'],
                'source_url' => $item['source_url'],
                'source_published_at' => $publishedAt,
                'ingested_at' => now(),
                'status' => ArticleStatus::Published,
                'published_at' => $publishedAt,
            ]);

            if (! $article->exists) {
                $base = Str::slug(Str::limit($item['title'], 90, ''));
                $article->slug = Article::where('slug', $base)->exists()
                    ? $base.'-'.Str::lower(Str::random(5))
                    : $base;
            }

            $article->save();
        }

        Hospital::whereIn('slug', collect($rows)->whereNotNull('latest_article')->pluck('slug'))
            ->update(['last_ingested_at' => now()]);
    }
}
