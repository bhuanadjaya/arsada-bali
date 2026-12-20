<?php

namespace App\Console\Commands;

use App\Models\Hospital;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

/**
 * Mengunduh logo RS dari logo_url (situs resmi RS) ke disk public,
 * lalu mengisi logo_path. Aman dijalankan ulang; pakai --force untuk menimpa.
 *
 *   php artisan hospitals:fetch-logos
 *   php artisan hospitals:fetch-logos --force
 */
class FetchHospitalLogos extends Command
{
    protected $signature = 'hospitals:fetch-logos {--force : Unduh ulang walau logo_path sudah terisi}';

    protected $description = 'Salin logo RS anggota dari situs resmi ke storage lokal';

    private const ALLOWED = [
        'image/png' => 'png',
        'image/jpeg' => 'jpg',
        'image/webp' => 'webp',
        'image/svg+xml' => 'svg',
    ];

    public function handle(): int
    {
        $query = Hospital::whereNotNull('logo_url');

        if (! $this->option('force')) {
            $query->whereNull('logo_path');
        }

        foreach ($query->get() as $hospital) {
            try {
                $response = Http::timeout(20)->retry(2, 500)->get($hospital->logo_url);
            } catch (\Throwable $e) {
                $this->warn("{$hospital->name}: gagal mengunduh ({$e->getMessage()})");

                continue;
            }

            $type = strtolower(trim(explode(';', $response->header('Content-Type'))[0]));
            $ext = self::ALLOWED[$type] ?? null;

            if (! $response->successful() || $ext === null || strlen($response->body()) > 5 * 1024 * 1024) {
                $this->warn("{$hospital->name}: dilewati (status {$response->status()}, tipe {$type})");

                continue;
            }

            $body = $response->body();

            // SVG bisa berisi script: hanya simpan jika tidak ada elemen/atribut berbahaya.
            if ($ext === 'svg' && preg_match('/<script|on\w+\s*=|<foreignObject|javascript:/i', $body)) {
                $this->warn("{$hospital->name}: SVG berisi konten aktif, dilewati");

                continue;
            }

            $path = "hospitals/logos/{$hospital->slug}.{$ext}";
            Storage::disk('public')->put($path, $body);
            $hospital->update(['logo_path' => $path]);

            $this->info("{$hospital->name}: {$path}");
        }

        return self::SUCCESS;
    }
}
