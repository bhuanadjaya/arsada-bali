<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Pengaman: RefreshDatabase menjalankan migrate:fresh. Bila config ter-cache, nilai
// phpunit.xml (SQLite :memory:) diabaikan dan test akan mengosongkan database lokal.
if (file_exists(__DIR__.'/../bootstrap/cache/config.php')) {
    fwrite(STDERR, "\nConfig ter-cache (bootstrap/cache/config.php). Jalankan `php artisan config:clear` sebelum test, agar database lokal tidak terhapus.\n\n");
    exit(1);
}

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');
