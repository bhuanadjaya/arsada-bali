<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

Artisan::command('arsada:scraper-token {email : Email akun scraper} {--name=scraper : Nama token}', function (string $email) {
    $user = User::firstOrCreate(
        ['email' => $email],
        ['name' => 'Scraper Berita RS', 'password' => Str::password(40), 'role' => UserRole::Scraper],
    );

    if ($user->role !== UserRole::Scraper) {
        $this->error('Akun ini bukan akun scraper. Gunakan email lain.');

        return 1;
    }

    $token = $user->createToken($this->option('name'), ['articles:ingest']);

    $this->info('Token dibuat untuk '.$user->email.'. Simpan sekarang — tidak akan ditampilkan lagi:');
    $this->line($token->plainTextToken);

    return 0;
})->purpose('Buat token API Sanctum (articles:ingest) untuk scraper berita RS');
