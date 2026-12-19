<?php

namespace Database\Seeders;

use App\Enums\ArticleSource;
use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\Hospital;
use Illuminate\Database\Seeder;

/**
 * Contoh berita untuk pengembangan lokal saja (judul diberi awalan "[Contoh]").
 * Jalankan manual: php artisan db:seed --class=DemoSeeder. Jangan dipakai di produksi.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->error('DemoSeeder tidak boleh dijalankan di produksi.');

            return;
        }

        $arsada = Category::where('slug', Category::ARSADA)->firstOrFail();
        $rs = Category::where('slug', Category::HOSPITAL)->firstOrFail();

        $items = [
            [ArticleSource::Arsada, null, '[Contoh] Rapat koordinasi pengurus wilayah', 2],
            [ArticleSource::Hospital, 'rsud-wangaya', '[Contoh] Edukasi kesehatan masyarakat di poliklinik rawat jalan', 7],
            [ArticleSource::Hospital, 'rsud-mangusada', '[Contoh] Peluncuran layanan antrean daring', 9],
            [ArticleSource::Hospital, 'rsud-sanjiwani', '[Contoh] Pelatihan bantuan hidup dasar bagi tenaga kesehatan', 11],
            [ArticleSource::Hospital, 'rsud-kabupaten-buleleng', '[Contoh] Kunjungan studi banding manajemen BLUD', 14],
            [ArticleSource::Hospital, 'rs-mata-bali-mandara', '[Contoh] Skrining kesehatan mata untuk pelajar', 16],
            [ArticleSource::Hospital, 'rsud-wangaya', '[Contoh] Donor darah bersama keluarga besar rumah sakit', 20],
            [ArticleSource::Arsada, null, '[Contoh] Penyusunan program kerja bidang', 25],
        ];

        foreach ($items as [$source, $hospitalSlug, $title, $daysAgo]) {
            $hospital = $hospitalSlug ? Hospital::where('slug', $hospitalSlug)->first() : null;
            $date = now()->subDays($daysAgo)->setTime(9, 0);

            Article::updateOrCreate(['title' => $title], [
                'source' => $source,
                'hospital_id' => $hospital?->id,
                'category_id' => $hospital ? $rs->id : $arsada->id,
                'slug' => Article::uniqueSlug($title),
                'excerpt' => '[Contoh ringkasan berita. Teks ini hanya untuk melihat tampilan dan bukan berita sebenarnya.]',
                'body' => $hospital ? null : '<p>[Contoh isi berita ARSADA Bali — bukan berita sebenarnya.]</p><p>[Paragraf kedua.]</p>',
                'source_url' => $hospital ? 'https://example.org/berita/'.str($title)->slug() : null,
                'source_url_hash' => $hospital ? hash('sha256', 'demo-'.$title) : null,
                'source_published_at' => $hospital ? $date : null,
                'ingested_at' => $hospital ? $date->copy()->addHours(3) : null,
                'status' => ArticleStatus::Published,
                'published_at' => $date,
            ]);
        }
    }
}
