<?php

use App\Models\Hospital;
use Database\Seeders\HospitalSeeder;
use Database\Seeders\RegionSeeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

it('prefers the local copy, then the remote logo url, then initials', function () {
    Storage::fake('public');

    $hospital = Hospital::factory()->make(['logo_url' => null, 'logo_path' => null]);
    expect($hospital->logo_src)->toBeNull();

    $hospital->logo_url = 'https://rs.example.go.id/logo.png';
    expect($hospital->logo_src)->toBe('https://rs.example.go.id/logo.png');

    $hospital->logo_path = 'hospitals/logos/rs.png';
    expect($hospital->logo_src)->toBe(Storage::disk('public')->url('hospitals/logos/rs.png'));
});

it('seeds logo urls from the hospital data file', function () {
    $this->seed([RegionSeeder::class, HospitalSeeder::class]);

    $rows = collect(require database_path('seeders/data/hospitals.php'));

    expect(Hospital::whereNotNull('logo_url')->count())
        ->toBe($rows->whereNotNull('logo_source_url')->count())
        ->and(Hospital::whereNotNull('logo_path')->count())->toBe(0);
});

it('copies remote logos to storage and fills logo_path', function () {
    Storage::fake('public');
    Http::fake([
        'rs-a.example.go.id/*' => Http::response('PNGDATA', 200, ['Content-Type' => 'image/png']),
        'rs-b.example.go.id/*' => Http::response('<svg><script>alert(1)</script></svg>', 200, ['Content-Type' => 'image/svg+xml']),
    ]);

    $a = Hospital::factory()->create(['slug' => 'rs-a', 'logo_url' => 'https://rs-a.example.go.id/logo.png']);
    $b = Hospital::factory()->create(['slug' => 'rs-b', 'logo_url' => 'https://rs-b.example.go.id/logo.svg']);

    $this->artisan('hospitals:fetch-logos')->assertSuccessful();

    expect($a->fresh()->logo_path)->toBe('hospitals/logos/rs-a.png')
        ->and($b->fresh()->logo_path)->toBeNull();
    Storage::disk('public')->assertExists('hospitals/logos/rs-a.png');

    $this->get(route('hospitals.show', $a))->assertSee(Storage::disk('public')->url('hospitals/logos/rs-a.png'), false);
    $this->get(route('hospitals.show', $b))->assertSee('https://rs-b.example.go.id/logo.svg', false);
});
