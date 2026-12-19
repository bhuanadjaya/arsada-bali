<?php

use App\Enums\ArticleSource;
use App\Enums\ArticleStatus;
use App\Jobs\DownloadArticleCover;
use App\Models\Article;
use App\Models\Hospital;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    $this->seed(CategorySeeder::class);

    $this->hospital = Hospital::factory()->scrapable()->create([
        'name' => 'RSUD Wangaya',
        'slug' => 'rsud-wangaya',
        'website_url' => 'https://rsudwangaya.example.go.id',
    ]);
});

function ingestItem(array $overrides = []): array
{
    return array_merge([
        'hospital_slug' => 'rsud-wangaya',
        'source_url' => 'https://rsudwangaya.example.go.id/berita/edukasi-kesehatan',
        'title' => 'Edukasi kesehatan masyarakat',
        'excerpt' => 'Ringkasan berita dari situs RS.',
        'body_html' => '<p>Isi berita.</p>',
        'image_url' => 'https://rsudwangaya.example.go.id/img/a.jpg',
        'published_at' => '2026-12-12T09:00:00+08:00',
    ], $overrides);
}

function actingAsScraper(): User
{
    $user = User::factory()->scraper()->create();
    Sanctum::actingAs($user, ['articles:ingest']);

    return $user;
}

it('rejects requests without a token', function () {
    $this->postJson('/api/ingest/articles', ['items' => [ingestItem()]])
        ->assertUnauthorized();

    expect(Article::count())->toBe(0);
});

it('rejects tokens without the ingest ability', function () {
    Sanctum::actingAs(User::factory()->scraper()->create(), ['other']);

    $this->postJson('/api/ingest/articles', ['items' => [ingestItem()]])
        ->assertForbidden();
});

it('creates new items as pending', function () {
    actingAsScraper();

    $this->postJson('/api/ingest/articles', ['items' => [ingestItem()]])
        ->assertOk()
        ->assertExactJson(['created' => 1, 'updated' => 0, 'skipped' => 0, 'errors' => []]);

    $article = Article::sole();

    expect($article->status)->toBe(ArticleStatus::Pending)
        ->and($article->source)->toBe(ArticleSource::Hospital)
        ->and($article->hospital_id)->toBe($this->hospital->id)
        ->and($article->published_at)->toBeNull()
        ->and($article->slug)->toBe('edukasi-kesehatan-masyarakat')
        ->and($article->cover_image_url)->toBe('https://rsudwangaya.example.go.id/img/a.jpg')
        ->and($article->source_published_at->format('Y-m-d H:i'))->toBe('2026-12-12 09:00')
        ->and($this->hospital->fresh()->last_ingested_at)->not->toBeNull();
});

it('does not duplicate when the same url is sent again', function () {
    actingAsScraper();

    $this->postJson('/api/ingest/articles', ['items' => [ingestItem()]])->assertOk();

    // Same URL with tracking params and a trailing slash, unchanged content.
    $this->postJson('/api/ingest/articles', ['items' => [ingestItem([
        'source_url' => 'https://rsudwangaya.example.go.id/berita/edukasi-kesehatan/?utm_source=fb&utm_medium=social',
    ])]])->assertOk()->assertJson(['created' => 0, 'updated' => 0, 'skipped' => 1]);

    expect(Article::count())->toBe(1);
});

it('updates content of a known url without touching the moderation status', function () {
    actingAsScraper();

    $this->postJson('/api/ingest/articles', ['items' => [ingestItem()]])->assertOk();
    Article::sole()->update(['status' => ArticleStatus::Rejected]);

    $this->postJson('/api/ingest/articles', ['items' => [ingestItem(['title' => 'Judul diperbarui'])]])
        ->assertOk()
        ->assertJson(['updated' => 1]);

    $article = Article::sole();
    expect($article->title)->toBe('Judul diperbarui')
        ->and($article->status)->toBe(ArticleStatus::Rejected)
        ->and($article->slug)->toBe('edukasi-kesehatan-masyarakat');
});

it('rejects items whose host differs from the hospital website', function () {
    actingAsScraper();

    $this->postJson('/api/ingest/articles', ['items' => [
        ingestItem(['source_url' => 'https://evil.example.com/berita/x']),
        ingestItem(),
    ]])
        ->assertOk()
        ->assertJson(['created' => 1])
        ->assertJsonPath('errors.0.index', 0)
        ->assertJsonPath('errors.0.message', fn (string $message) => str_contains($message, 'tidak cocok'));

    expect(Article::count())->toBe(1);
});

it('rejects unknown hospitals and hospitals with scraping disabled', function () {
    actingAsScraper();
    Hospital::factory()->create(['slug' => 'rsud-nonaktif', 'scrape_enabled' => false]);

    $this->postJson('/api/ingest/articles', ['items' => [
        ingestItem(['hospital_slug' => 'rs-tidak-ada']),
        ingestItem(['hospital_slug' => 'rsud-nonaktif']),
    ]])
        ->assertOk()
        ->assertJson(['created' => 0])
        ->assertJsonCount(2, 'errors');
});

it('sanitizes dangerous html', function () {
    actingAsScraper();
    $this->hospital->update(['excerpt_only' => false]);

    $this->postJson('/api/ingest/articles', ['items' => [ingestItem([
        'excerpt' => '<b>Ringkas</b><script>alert(1)</script>',
        'body_html' => '<p onclick="steal()">Aman</p><script>alert("x")</script>'
            .'<img src="https://rsudwangaya.example.go.id/a.jpg" onerror="alert(1)" alt="Foto">'
            .'<a href="javascript:alert(1)">tautan</a><iframe src="https://x.test"></iframe>',
    ])]])->assertOk()->assertJson(['created' => 1]);

    $article = Article::sole();

    expect($article->body)
        ->toContain('<p>Aman</p>')
        ->toContain('alt="Foto"')
        ->not->toContain('<script')
        ->not->toContain('onerror')
        ->not->toContain('onclick')
        ->not->toContain('javascript:')
        ->not->toContain('<iframe')
        ->and($article->excerpt)->not->toContain('<')->not->toContain('alert');
});

it('truncates the excerpt and drops the body when excerpt_only is on', function () {
    actingAsScraper();
    $this->hospital->update(['excerpt_only' => true, 'max_excerpt_chars' => 60]);

    $longText = str_repeat('Rumah sakit daerah melayani masyarakat dengan sepenuh hati. ', 10);

    $this->postJson('/api/ingest/articles', ['items' => [ingestItem(['excerpt' => $longText])]])
        ->assertOk();

    $article = Article::sole();

    expect($article->body)->toBeNull()
        ->and(mb_strlen($article->excerpt))->toBeLessThanOrEqual(61)
        ->and($article->excerpt)->toEndWith('…')
        // cut at a word boundary
        ->and(mb_substr($article->excerpt, 0, -1))->toBe(rtrim(mb_substr($article->excerpt, 0, -1)))
        ->and(explode(' ', mb_substr($article->excerpt, 0, -1)))->each->toBeIn(explode(' ', trim($longText)));
});

it('validates the batch envelope', function () {
    actingAsScraper();

    $this->postJson('/api/ingest/articles', ['items' => []])->assertUnprocessable();
    $this->postJson('/api/ingest/articles', ['items' => array_fill(0, 51, ingestItem())])->assertUnprocessable();
});

it('reports invalid items without failing the batch', function () {
    actingAsScraper();

    $this->postJson('/api/ingest/articles', ['items' => [
        ingestItem(['title' => '']),
        ingestItem(['source_url' => 'bukan-url']),
        ingestItem(),
    ]])
        ->assertOk()
        ->assertJson(['created' => 1])
        ->assertJsonCount(2, 'errors');
});

it('queues cover download only when enabled for the hospital', function () {
    Queue::fake();
    actingAsScraper();

    $this->postJson('/api/ingest/articles', ['items' => [ingestItem()]])->assertOk();
    Queue::assertNothingPushed();

    $this->hospital->update(['download_covers' => true]);
    $this->postJson('/api/ingest/articles', ['items' => [ingestItem(['source_url' => 'https://rsudwangaya.example.go.id/berita/lain'])]])->assertOk();
    Queue::assertPushed(DownloadArticleCover::class, 1);
});

it('publishes immediately when auto publish is enabled', function () {
    config(['arsada.ingest.auto_publish' => true]);
    actingAsScraper();

    $this->postJson('/api/ingest/articles', ['items' => [ingestItem()]])->assertOk();

    expect(Article::sole()->status)->toBe(ArticleStatus::Published);
});
