<?php

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Hospital;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Carbon;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

it('renders every public page', function (string $url) {
    $this->get($url)->assertOk();
})->with([
    'beranda' => '/',
    'profil' => '/profil',
    'pengurus' => '/pengurus',
    'rs anggota' => '/rs-anggota',
    'rs anggota per wilayah' => '/rs-anggota?wilayah=kabupaten-badung',
    'rs detail' => '/rs-anggota/rsud-wangaya',
    'berita' => '/berita',
    'kegiatan' => '/kegiatan',
    'regulasi' => '/regulasi',
    'regulasi per jenis' => '/regulasi?jenis=dokumen-arsada',
    'kontak' => '/kontak',
]);

it('shows the board from the decree', function () {
    $this->get('/pengurus')
        ->assertSee('dr. I Gusti Ngurah Putra Dharma Jaya, M.Kes')
        ->assertSee('Transformasi Digital, Data dan Inovasi')
        ->assertSee('dr. Ni Made Yuniti, M.M.')
        ->assertSee('47/ARSADA/Peng.Org/XI/2026');
});

it('lists all 21 member hospitals and filters by region', function () {
    $response = $this->get('/rs-anggota')->assertSee('RSJ Manah Shanti Mahottama');
    expect(substr_count($response->getContent(), 'Profil &amp; berita RS'))->toBe(21);

    $this->get('/rs-anggota?wilayah=kabupaten-badung')
        ->assertSee('RSUD Mangusada')
        ->assertDontSee('RSUD Wangaya');
});

it('shows the vision and mission on the profile page', function () {
    $this->get('/profil')
        ->assertSee('Terwujudnya wadah berorganisasi Rumah Sakit Daerah se-Indonesia yang andal.')
        ->assertSee('Membangun kapasitas Rumah Sakit Daerah.')
        ->assertSee('Mendorong advokasi pemerintah daerah agar memperhatikan Rumah Sakit')
        ->assertDontSee('[Visi organisasi');
});

it('shows placeholders instead of invented contact data', function () {
    $this->get('/kontak')->assertSee('[ALAMAT SEKRETARIAT]')->assertSee('[TELEPON]');
});

it('only shows published articles', function () {
    $category = Category::where('slug', Category::ARSADA)->first();
    $published = Article::factory()->for($category)->create(['title' => 'Berita sudah terbit']);
    $draft = Article::factory()->for($category)->pending()->create(['title' => 'Berita draf rahasia']);

    $this->get('/berita')->assertSee('Berita sudah terbit')->assertDontSee('Berita draf rahasia');
    $this->get(route('articles.show', $published))->assertOk();
    $this->get(route('articles.show', $draft))->assertNotFound();
});

it('filters articles by search, source, and hospital', function () {
    $hospital = Hospital::where('slug', 'rsud-wangaya')->first();
    $hospital->update(['website_url' => 'https://rsudwangaya.example.go.id']);
    $rsCategory = Category::where('slug', Category::HOSPITAL)->first();
    $arsadaCategory = Category::where('slug', Category::ARSADA)->first();

    Article::factory()->for($rsCategory)->fromHospital($hospital)->create(['title' => 'Layanan antrean daring']);
    Article::factory()->for($arsadaCategory)->create(['title' => 'Rapat pleno pengurus']);

    $this->get('/berita?q=antrean')->assertSee('Layanan antrean daring')->assertDontSee('Rapat pleno pengurus');
    $this->get('/berita?sumber=arsada')->assertSee('Rapat pleno pengurus')->assertDontSee('Layanan antrean daring');
    $this->get('/berita?rs=rsud-wangaya')->assertSee('Layanan antrean daring')->assertDontSee('Rapat pleno pengurus');
    $this->get('/rs-anggota/rsud-wangaya')->assertSee('Layanan antrean daring');
});

it('shows an excerpt-only hospital article with source link and canonical url', function () {
    $hospital = Hospital::where('slug', 'rsud-wangaya')->first();
    $hospital->update(['website_url' => 'https://rsudwangaya.example.go.id']);

    $article = Article::factory()
        ->for(Category::where('slug', Category::HOSPITAL)->first())
        ->fromHospital($hospital)
        ->create(['title' => 'Skrining kesehatan', 'excerpt' => 'Ringkasan singkat.']);

    $this->get(route('articles.show', $article))
        ->assertOk()
        ->assertSee('Dari RSUD Wangaya')
        ->assertSee('Baca selengkapnya di situs RS')
        ->assertSee('<link rel="canonical" href="'.$article->source_url.'">', false)
        ->assertSee('rel="noopener"', false)
        ->assertSee('Ringkasan singkat.');
});

it('renders the sitemap with published articles only', function () {
    $category = Category::where('slug', Category::ARSADA)->first();
    $published = Article::factory()->for($category)->create();
    $draft = Article::factory()->for($category)->create(['status' => ArticleStatus::Rejected]);

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertSee(route('articles.show', $published), false)
        ->assertDontSee(route('articles.show', $draft), false)
        ->assertSee(route('hospitals.show', 'rsud-wangaya'), false);
});

it('stores contact messages', function () {
    $this->post('/kontak', [
        'name' => 'Made',
        'email' => 'made@example.com',
        'institution' => 'RSUD Contoh',
        'message' => 'Mohon informasi jadwal kegiatan.',
    ])->assertRedirect('/kontak')->assertSessionHas('status');

    expect(ContactMessage::count())->toBe(1);
});

it('silently drops contact messages that fill the honeypot', function () {
    $this->post('/kontak', [
        'name' => 'Bot',
        'email' => 'bot@example.com',
        'message' => 'Spam spam spam spam',
        'website' => 'http://spam.test',
    ])->assertRedirect('/kontak');

    expect(ContactMessage::count())->toBe(0);
});

it('validates the contact form in Indonesian', function () {
    $this->post('/kontak', [])->assertSessionHasErrors(['name' => 'Nama wajib diisi.']);
});

it('rate limits the contact form', function () {
    $payload = ['name' => 'Made', 'email' => 'made@example.com', 'message' => 'Pesan yang cukup panjang.'];

    foreach (range(1, 3) as $_) {
        $this->post('/kontak', $payload)->assertRedirect();
    }

    $this->post('/kontak', $payload)->assertTooManyRequests();
});

it('formats dates in Indonesian WITA', function () {
    expect(format_date(Carbon::parse('2026-12-12 09:00', 'Asia/Makassar')))->toBe('12 Des 2026')
        ->and(format_datetime(Carbon::parse('2026-12-12 14:05', 'Asia/Makassar')))->toBe('12 Des 2026, 14.05 WITA');
});
