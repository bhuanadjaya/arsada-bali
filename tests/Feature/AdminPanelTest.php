<?php

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\Hospital;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('redirects guests to the login page', function () {
    $this->get('/admin')->assertRedirect(route('admin.login'));
});

it('logs in admins and editors but not scraper accounts', function () {
    $editor = User::factory()->editor()->create(['email' => 'editor@example.com']);
    $scraper = User::factory()->scraper()->create(['email' => 'scraper@example.com']);

    $this->post(route('admin.login.store'), ['email' => 'scraper@example.com', 'password' => 'password'])
        ->assertSessionHasErrors('email');
    $this->assertGuest();

    $this->post(route('admin.login.store'), ['email' => 'editor@example.com', 'password' => 'password'])
        ->assertRedirect(route('admin.dashboard'));
    $this->assertAuthenticatedAs($editor);
});

it('renders every admin page for an admin', function (string $route) {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route($route))
        ->assertOk();
})->with([
    'admin.dashboard', 'admin.articles.index', 'admin.articles.create', 'admin.hospital-articles.index',
    'admin.hospitals.index', 'admin.hospitals.create', 'admin.board.periods.index', 'admin.board.periods.create',
    'admin.events.index', 'admin.events.create', 'admin.regulations.index', 'admin.regulations.create',
    'admin.messages.index', 'admin.users.index', 'admin.users.create',
]);

it('keeps settings pages admin-only', function () {
    $this->actingAs(User::factory()->editor()->create());

    $this->get(route('admin.hospitals.index'))->assertForbidden();
    $this->get(route('admin.users.index'))->assertForbidden();
    $this->get(route('admin.articles.index'))->assertOk();
});

it('bulk publishes and rejects hospital articles', function () {
    $hospital = Hospital::where('slug', 'rsud-wangaya')->first();
    $hospital->update(['website_url' => 'https://rsudwangaya.example.go.id']);
    $category = Category::where('slug', Category::HOSPITAL)->first();
    [$a, $b, $c] = Article::factory()->count(3)->for($category)->fromHospital($hospital)->pending()->create();

    $this->actingAs(User::factory()->editor()->create())
        ->post(route('admin.hospital-articles.moderate'), ['ids' => [$a->id, $b->id], 'action' => 'publish'])
        ->assertRedirect()
        ->assertSessionHas('status', '2 berita diterbitkan.');

    expect($a->fresh()->status)->toBe(ArticleStatus::Published)
        ->and($a->fresh()->published_at)->not->toBeNull()
        ->and($c->fresh()->status)->toBe(ArticleStatus::Pending);

    $this->post(route('admin.hospital-articles.moderate'), ['ids' => [$c->id], 'action' => 'reject']);
    expect($c->fresh()->status)->toBe(ArticleStatus::Rejected);

    $this->get(route('articles.show', $a))->assertOk();
    $this->get(route('articles.show', $c))->assertNotFound();
});

it('creates an ARSADA article with sanitized rich text', function () {
    $user = User::factory()->editor()->create();
    $category = Category::where('slug', Category::ARSADA)->first();

    $this->actingAs($user)->post(route('admin.articles.store'), [
        'title' => 'Rapat Pleno Pertama',
        'category_id' => $category->id,
        'body' => '<div>Isi <strong>penting</strong></div><script>alert(1)</script>',
        'status' => 'published',
    ])->assertRedirect();

    $article = Article::where('title', 'Rapat Pleno Pertama')->sole();
    expect($article->slug)->toBe('rapat-pleno-pertama')
        ->and($article->body)->toContain('<strong>penting</strong>')->not->toContain('script')
        ->and($article->author_id)->toBe($user->id)
        ->and($article->status)->toBe(ArticleStatus::Published);

    $this->get(route('articles.show', $article))->assertOk()->assertSee('penting');
});

it('issues an ingest token for scraper accounts only once', function () {
    $admin = User::factory()->admin()->create();
    $scraper = User::factory()->scraper()->create();

    $this->actingAs($admin)
        ->post(route('admin.users.tokens.store', $scraper), ['token_name' => 'produksi'])
        ->assertRedirect(route('admin.users.edit', $scraper))
        ->assertSessionHas('plain_token');

    expect($scraper->tokens()->sole()->can('articles:ingest'))->toBeTrue();

    $this->post(route('admin.users.tokens.store', $admin), ['token_name' => 'x'])->assertForbidden();
});

it('requires a website url before scraping can be enabled', function () {
    $hospital = Hospital::where('slug', 'rsud-wangaya')->first();

    $this->actingAs(User::factory()->admin()->create())
        ->put(route('admin.hospitals.update', $hospital), [
            'name' => $hospital->name,
            'slug' => $hospital->slug,
            'region_id' => $hospital->region_id,
            'type' => 'RSUD',
            'sort_order' => 3,
            'max_excerpt_chars' => 400,
            'scrape_enabled' => '1',
        ])
        ->assertSessionHasErrors('website_url');

    $this->put(route('admin.hospitals.update', $hospital), [
        'name' => $hospital->name,
        'slug' => $hospital->slug,
        'region_id' => $hospital->region_id,
        'type' => 'RSUD',
        'sort_order' => 3,
        'max_excerpt_chars' => 400,
        'scrape_enabled' => '1',
        'excerpt_only' => '1',
        'website_url' => 'https://rsudwangaya.example.go.id',
    ])->assertSessionHasNoErrors();

    expect($hospital->fresh())->scrape_enabled->toBeTrue()->is_active->toBeFalse();
});
