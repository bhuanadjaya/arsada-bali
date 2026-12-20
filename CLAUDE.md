# CLAUDE.md — Web Company Profile ARSADA Wilayah Bali

Panduan untuk Claude Code saat bekerja di repositori ini. Baca seluruhnya sebelum mengubah kode.

## Ringkasan proyek

Situs company profile **ARSADA Wilayah Provinsi Bali** (Pengurus Wilayah Asosiasi Rumah Sakit Daerah Seluruh Indonesia), periode kepengurusan 2026–2030.

Fitur utama:
1. Halaman profil organisasi, susunan pengurus, dan daftar 21 RS anggota.
2. **Blog/berita** milik ARSADA Bali (ditulis admin).
3. **Berita RS anggota** yang diambil dari situs resmi masing-masing RS. Scraper adalah **aplikasi terpisah** (bukan bagian repo ini); repo ini hanya menyediakan **API ingest**, moderasi, dan tampilan.
4. Kegiatan/agenda, regulasi & dokumen (unduh PDF), halaman kontak.
5. Panel admin sederhana untuk mengelola semua konten di atas.

Acuan tampilan: `mockup/arsada-bali-mockup.html` (buka di browser; navigasi pakai hash `#beranda`, `#pengurus`, `#berita`, `#detail`, `#admin`, dst). Situs pengurus pusat sebagai referensi struktur menu: https://arsada.org/

Bahasa antarmuka: **Bahasa Indonesia** untuk semua teks yang dilihat pengguna. Kode, nama kelas, kolom DB, dan komentar teknis dalam bahasa Inggris.

## Stack

- PHP 8.4
- Laravel 13
- Blade (komponen Blade anonim + kelas bila perlu logika)
- Tailwind CSS v4 via Vite (`@tailwindcss/vite`), konfigurasi tema di CSS (`@theme`), **tanpa** `tailwind.config.js`
- Database: MySQL/MariaDB (SQLite untuk test)
- Testing: Pest
- Formatting: Laravel Pint (`./vendor/bin/pint`)
- Tidak memakai Livewire/Inertia/SPA. Interaksi kecil (menu seluler, tab filter) pakai Alpine.js atau vanilla JS ringan.

## Perintah

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed        # seed: pengurus, RS anggota, kategori, admin awal
composer run dev                  # server + vite + queue + log
php artisan test                  # Pest
./vendor/bin/pint                 # format sebelum commit
npm run build                     # aset produksi
```

Selalu jalankan `php artisan test` dan `pint` setelah perubahan PHP.

## Desain & tema

Warna diambil dari logo ARSADA (hijau palang + merah):

```css
/* resources/css/app.css */
@import "tailwindcss";
@theme {
  --font-sans: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
  --font-display: "Fraunces", Georgia, serif;   /* judul halaman & section */
  --color-hijau-50:  #eef8f1;
  --color-hijau-100: #d5eedd;
  --color-hijau-600: #00923f;   /* hijau logo */
  --color-hijau-700: #017a35;
  --color-hijau-800: #0b5d2f;   /* hero, tombol utama */
  --color-hijau-900: #083f21;   /* footer */
  --color-merah-50:  #fdf0f0;
  --color-merah-600: #d42a2f;   /* aksen: garis, label section, badge sumber RS */
  --color-merah-700: #b31f24;
  --color-kertas: #fafaf7;      /* latar halaman */
  --color-tinta:  #17201b;      /* teks */
}
```

Aturan visual (ikuti mockup):
- Badge sumber: **hijau** = berita ARSADA Bali, **merah** = berita dari RS anggota (tampilkan nama RS).
- Kartu putih `rounded-2xl border border-black/5`, tombol pil `rounded-full h-11/h-12`.
- Label section: huruf kapital kecil, `tracking-[.18em]`, warna merah-600.
- Ikon: SVG inline stroke; jangan emoji.
- Aksesibilitas: target sentuh ≥ 44px, `<button>`/`<a>` asli, `alt` pada gambar, kontras teks ≥ 4.5:1, halaman berfungsi di lebar 390px.
- Logo: `public/images/logo-arsada.png`.

## Struktur aplikasi

```
app/
  Enums/ArticleSource.php        # Arsada | Hospital
  Enums/ArticleStatus.php        # Pending | Published | Rejected
  Http/Controllers/
    HomeController.php
    ProfileController.php        # profil, pengurus
    HospitalController.php       # index (filter wilayah), show
    ArticleController.php        # index (filter sumber/kategori/RS, cari), show
    EventController.php
    RegulationController.php
    ContactController.php
    Api/IngestArticleController.php
    Admin/...                    # CRUD + moderasi
  Models/
    Hospital.php, Region.php
    Article.php, Category.php
    BoardPeriod.php, BoardDivision.php, BoardMember.php
    Event.php, Regulation.php, ContactMessage.php
resources/views/
  layouts/app.blade.php, layouts/admin.blade.php
  components/                    # x-article-card, x-source-badge, x-page-header, x-hospital-card, ...
  pages/...                      # satu folder per controller
routes/web.php, routes/api.php
```

Konvensi:
- Controller tipis; logika di model/Action class (`app/Actions/...`). Validasi pakai Form Request.
- Route bernama (`articles.index`, `articles.show`, `hospitals.index`, ...). Slug di URL: `/berita/{article:slug}`, `/rs-anggota/{hospital:slug}`.
- URL publik berbahasa Indonesia: `/profil`, `/pengurus`, `/rs-anggota`, `/berita`, `/kegiatan`, `/regulasi`, `/kontak`.
- Eager load relasi di listing (hindari N+1). Paginate 12.
- Tanggal ditampilkan dalam zona `Asia/Makassar` (WITA), format Indonesia (`12 Des 2026`). Set `APP_TIMEZONE=Asia/Makassar`, `APP_LOCALE=id`, pakai `Carbon::translatedFormat`.

## Model data

**regions** — `id, name, type (province|regency|city), slug`
(Provinsi Bali, Kota Denpasar, Kab. Badung, Bangli, Buleleng, Gianyar, Jembrana, Karangasem, Klungkung, Tabanan)

**hospitals** — `id, region_id, name, slug, short_name nullable, type (RSUD|RSU|RSJ|RS Mata|RS Pratama), director_name nullable, website_url nullable, address nullable, phone nullable, email nullable, logo_url nullable (URL logo di situs RS), logo_path nullable (salinan lokal di disk public), notes text nullable, sort_order, is_active`
plus pengaturan sumber berita:
`scrape_enabled bool, excerpt_only bool default true, max_excerpt_chars int default 400, last_ingested_at nullable`

**categories** — `id, name, slug` (Berita ARSADA, Berita RS Anggota, Opini, Pengumuman)

**articles** — satu tabel untuk berita internal dan hasil scraping:
```
id, source (enum: arsada|hospital), hospital_id nullable, category_id,
title, slug unique, excerpt, body longtext nullable,
cover_image_path nullable, cover_image_url nullable,   # url = gambar di situs sumber
source_url nullable unique, source_url_hash char(64) unique nullable,
source_published_at nullable, ingested_at nullable,
status (enum: pending|published|rejected), published_at nullable,
author_id nullable (user), created_at, updated_at, softDeletes
```

**board_periods** — `id, name ("2026–2030"), decree_number, decree_date, decree_file_path, is_current`
**board_divisions** — `id, board_period_id, name, kind (advisory|executive|division|extraordinary), sort_order`
**board_members** — `id, board_division_id, name, position (pembina|ketua|wakil_ketua|sekretaris|bendahara|koordinator|anggota|anggota_luar_biasa), photo_path nullable, sort_order`

**events** — `id, title, slug, description, starts_at, ends_at nullable, location, status (upcoming|done), cover_image_path`
**regulations** — `id, title, type (UU|PP|Perpres|Permenkes|Permendagri|Pergub/Perda|Dokumen ARSADA|Lainnya), number, year, file_path`
**contact_messages** — `id, name, email, institution, message, read_at`

## Integrasi berita dari situs RS (penting)

Scraper berjalan **di luar** aplikasi ini dan mengirim hasil ke endpoint ingest. Jangan menulis scraper di repo ini kecuali diminta.

### Endpoint

`POST /api/ingest/articles` — autentikasi **Sanctum token** milik user `scraper` (ability `articles:ingest`), rate limit 60/menit.

Payload (bisa batch, maks 50 item):
```json
{
  "items": [
    {
      "hospital_slug": "rsud-wangaya",
      "source_url": "https://.../berita/judul-berita",
      "title": "Judul berita",
      "excerpt": "Ringkasan atau paragraf awal (teks polos)",
      "body_html": "<p>...</p>",
      "image_url": "https://.../gambar.jpg",
      "published_at": "2026-12-12T09:00:00+08:00"
    }
  ]
}
```

Respons: `{"created": n, "updated": n, "skipped": n, "errors": [{"index": i, "message": "..."}]}`

Aturan pemrosesan (`App\Actions\IngestHospitalArticle`):
- Idempotent: kunci unik `source_url_hash = sha256(normalized source_url)` (hapus query tracking `utm_*` dan trailing slash; **jangan** ubah huruf besar/kecil path). Seeder `HospitalArticleSeeder` memakai aturan yang sama. Item yang sudah ada → update judul/excerpt/gambar bila berubah, **jangan** ubah status moderasi.
- Tolak item bila `hospital_slug` tidak dikenal, `scrape_enabled = false`, atau host `source_url` berbeda dari host `hospitals.website_url`.
- `body_html` disanitasi (allowlist tag: p, br, strong, em, ul, ol, li, a[href], h2–h4, blockquote, img[src,alt]) — pakai `mews/purifier` atau `symfony/html-sanitizer`. Jangan pernah render HTML hasil scraping tanpa sanitasi.
- Jika `excerpt_only = true` (default): simpan `body = null`, potong `excerpt` ke `max_excerpt_chars` di batas kata. Halaman detail menampilkan ringkasan + tombol **"Baca selengkapnya di situs RS"** ke `source_url` (`rel="noopener"`, `target="_blank"`).
- Gambar: default simpan **URL** saja (`cover_image_url`). Opsi unduh ke storage lewat job antrean `DownloadArticleCover` bila admin mengaktifkannya.
- Status awal `pending` (moderasi manual). Siapkan config `arsada.ingest.auto_publish` (default `false`) untuk opsi terbit otomatis per RS di masa depan.
- Update `hospitals.last_ingested_at`; log ringkas ke channel `ingest`.
- Slug artikel: `Str::slug(title)` + suffix pendek bila bentrok.

Tampilan publik selalu mencantumkan **nama RS sumber**, tanggal terbit di situs sumber, dan tautan kanonik ke artikel asli. Tambahkan `<link rel="canonical">` ke `source_url` pada halaman detail berita RS yang `excerpt_only`.

Test wajib (Pest, `tests/Feature/IngestArticlesTest.php`): auth gagal → 401; item baru dibuat `pending`; kirim ulang URL sama → tidak duplikat; host tidak cocok → ditolak; HTML berbahaya (`<script>`, `onerror`) tersanitasi; `excerpt_only` memotong excerpt dan mengosongkan body.

## Halaman publik (sesuai mockup)

| Route | Isi |
|---|---|
| `/` | Hero, angka ringkas (21 RS, 10 pemda, 9 bidang, 2026–2030), berita terbaru dengan tab Semua / ARSADA Bali / Dari RS Anggota, sambutan ketua, agenda, 8 RS anggota, tautan terkait |
| `/profil` | Profil, dasar hukum SK, visi & misi (placeholder sampai ditetapkan Rapat Pleno), daftar bidang, dewan pembina |
| `/pengurus` | Dewan pembina, pengurus harian, 9 bidang (koordinator + anggota), anggota luar biasa — diambil dari periode `is_current` |
| `/rs-anggota` | Grid 21 RS + filter wilayah; `/rs-anggota/{slug}` profil RS + berita RS tersebut |
| `/berita` | Daftar berita, cari judul, filter sumber/kategori/RS, paginasi; `/berita/{slug}` detail |
| `/kegiatan` | Timeline agenda (akan datang / selesai) |
| `/regulasi` | Tabel dokumen, filter jenis, unduh PDF |
| `/kontak` | Info sekretariat, peta embed, form kontak (rate limit + honeypot) |

SEO: meta title/description per halaman, Open Graph image (cover berita atau logo), `sitemap.xml` (paket `spatie/laravel-sitemap`), hanya artikel `published`.

## Panel admin

Prefix `/admin`, auth bawaan Laravel (Breeze/Blade starter atau auth manual), role sederhana: `admin`, `editor`. Menu: Dasbor, Berita ARSADA (CRUD + editor rich text), Berita RS (antrean moderasi: Menunggu/Terbit/Ditolak, aksi Terbitkan/Tolak massal), Rumah Sakit & sumber (URL situs, toggle scraping, excerpt_only), Pengurus (per periode), Kegiatan, Regulasi, Pesan kontak, Pengguna & token API scraper.

## Seed data (dari SK PP ARSADA No. 47/ARSADA/Peng.Org/XI/2026, 17 November 2026)

Ketua Wilayah terpilih lewat Musyawarah Wilayah 21 Oktober 2026 (SK Muswil No. 07/SK/MUSWIL-ARSADA-BALI/X/2026). Tugas & wewenang pengurus ditetapkan pada Rapat Pleno Pertama.

**Dewan Pembina**: Gubernur Bali; Kepala Dinas Kesehatan Provinsi Bali; Ketua PERSI Wilayah Bali; dr. I. Nyoman Gunarta, MPH

**Pengurus Harian**
- Ketua: dr. I Gusti Ngurah Putra Dharma Jaya, M.Kes
- Wakil Ketua: dr. I Ketut Widiyasa, MPH., S.H., M.H.
- Sekretaris: dr. I Wayan Doddy Setiawan
- Bendahara: dr. Ketut Suteja Wibawa, Sp.DVE, M.Kes, FINSDV, FAADV.

**Bidang** (koordinator → anggota)
1. Organisasi — dr. Kadek Iwan Darmawan, M.P.H. → dr. I Wayan Sudira; dr. I Gusti Ngurah Bagus Juniada, MM.; Ns. Putu Widiastuti, S.Kep., MPH.; I Wayan Periawan, S.Kep.
2. Hukum, Etik, Advokasi dan Mediasi — dr. Anak Agung Made Widiasa, Sp.A., MARS., M.H.Kes → dr. I. Wayan Darta, M.H.Kes; dr. I Dewa Gede Oka Darsana, Sp.An.; Dr. I Dewa Agung Gede Manu, S.H., M.H.; Gede Krisna Udiana, S.KM., M.H.Kes.
3. Mutu, Akreditasi dan Tata Kelola Klinis — dr. Ni Made Suryanadi, Sp.M(K) → Ns. I Wayan Arsiawan Adi, S.Pd, SE, S.Kep, MPH, FISQua; Ns. Ni Putu Sri Wahyuni, S.Kep., MARS; Hari Sujadi, S.Kep., Ns., M.Nurs; dr. Ni Putu Sagita Dewi, Ph.D.; dr. I Nengah Winata, Sp.B-KBD
4. Jaminan Kesehatan, Pembiayaan dan PPK-BLUD — dr. Ni Nyoman Tri Darmayanti, MARS. → dr. I Gusti Ngurah Gede Putra, S.Ked., M.Si.; dr. I Made Pujawan, M.Kes.; dr. Ida Ayu Megawati, M.Kes; dr. I Wayan Edi Wirawan; I Ketut Indrawan, SE., M.Kes; dr. Gede Suputra, M.Biomed., Sp.N, FISQua, Dip.Of Pain, FMIN
5. Pendidikan, Pelatihan dan Pengembangan SDM — dr. Ni Luh Ketut Ayu Ratnawati, M.Kes. → dr. Tjokorda Dalem Pemayun, Sp.D.V.E, FINSDV, FAADV; Ns. I Kade Iman Darmawan, S.Kep., M.Kep; Ns. Ni Luh Maya Maheri, S.Kep., M.Kes.
6. Hubungan Antar Lembaga, Jejaring dan Komunikasi — dr. Ni Wayan Murdani, M.A.P. → dr. Ketut Parining; dr. I Ketut Sukerta; dr. I Made Karnabinawa Nesa
7. Transformasi Digital, Data dan Inovasi — dr. I Nyoman Bayu Widhiartha, M.M. → dr. I Putu Angga Wirayogi; dr. Luh Gede Devita Yudiari, M.Kes.; I Gusti Putu Urip Yogantara, S.Kom., M.Kom
8. Pengabdian Masyarakat dan Kemitraan Sosial — dr. I Gusti Agung Putu Arisantha, M.P.H. → dr. I Ketut Rai Sutapa, S.Ked.; dr. Kadek Ari Arthati Semarini; dr. Putu Ayu Widiastuti, MPH
9. Kesekretariatan — drg. Gusti Ayu Cahya Pramana Putri, M.M. → drg. Kadek Silvia Pradnya Paramitha; Ns. Sukma Wisnu Yoga, S.Kep., M.Kep; Tika Krismayani, S.KM.

**Anggota Luar Biasa**: dr. I Gede Wiryana Patra Jaya, M.Kes; dr. Agus Bintang Suryadhi; dr. Ni Made Yuniti, M.M.

**Anggota Biasa — 21 RS** (urut sesuai SK; situs, alamat & kontak ada di `database/seeders/data/hospitals.php`; kolom yang `null` dibiarkan kosong sampai diisi admin — jangan menebak)

| # | Rumah sakit | Wilayah |
|---|---|---|
| 1 | RSUD Bali Mandara | Provinsi Bali |
| 2 | RSU Dharma Yadnya | Provinsi Bali |
| 3 | RSUD Wangaya | Kota Denpasar |
| 4 | RSUD Mangusada | Kab. Badung |
| 5 | RSUD Giri Asih | Kab. Badung |
| 6 | RSUD Suwiti | Kab. Badung |
| 7 | RSUD Bangli | Kab. Bangli |
| 8 | RSUD Kabupaten Buleleng | Kab. Buleleng |
| 9 | RSUD Giri Emas | Kab. Buleleng |
| 10 | RSUD Tangguwisia | Kab. Buleleng |
| 11 | RSUD Sanjiwani | Kab. Gianyar |
| 12 | RSUD Payangan | Kab. Gianyar |
| 13 | RSU Negara | Kab. Jembrana |
| 14 | RSUD Karangasem | Kab. Karangasem |
| 15 | RS Pratama Kubu | Kab. Karangasem |
| 16 | RSUD Klungkung | Kab. Klungkung |
| 17 | RSUD Gema Santi Nusa Penida | Kab. Klungkung |
| 18 | RSUD Tabanan | Kab. Tabanan |
| 19 | RSUD Singasana | Kab. Tabanan |
| 20 | RS Mata Bali Mandara | Provinsi Bali |
| 21 | RSJ Manah Shanti Mahottama | Provinsi Bali |

Data RS lengkap (situs, alamat, kontak, 1 berita terbaru) ada di `database/seeders/data/hospitals.php` — dikumpulkan dari situs resmi 19 Des 2026.

Logo RS: `HospitalSeeder` mengisi `logo_url`; jalankan `php artisan hospitals:fetch-logos` (app/Console/Commands/FetchHospitalLogos.php) untuk menyalin ke `storage/app/public/hospitals/logos/` dan mengisi `logo_path`. Di Blade tampilkan `logo_path` (via `Storage::url`) bila ada, lalu `logo_url`, lalu inisial RS sebagai cadangan (seperti mockup). Wajib `php artisan storage:link`.

Seeder: `RegionSeeder`, `HospitalSeeder`, `HospitalArticleSeeder`, `BoardSeeder` (periode 2026–2030 `is_current = true`), `CategorySeeder`, `AdminUserSeeder` (kredensial dari `.env`: `ADMIN_EMAIL`, `ADMIN_PASSWORD`, jangan hardcode).

## Yang belum ada (jangan dikarang)

Alamat/telepon/email sekretariat, visi & misi, foto pengurus, nama direktur 7 RS (Giri Asih, Suwiti, Tangguwisia, Sanjiwani, Pratama Kubu, Tabanan, Singasana), situs resmi RSUD Suwiti, Tangguwisia, Singasana & RS Pratama Kubu, kontak yang `null` di data RS, jadwal Rapat Pleno & pelantikan. Tampilkan placeholder `[...]` atau sembunyikan blok bila data kosong; jangan isi dengan data rekaan.

## Batasan

- Jangan commit `.env`, token API, atau kredensial.
- Jangan menambah paket berat (Filament, Livewire, Inertia) tanpa persetujuan.
- Jangan mengubah data pengurus tanpa SK/sumber resmi.
- Perubahan skema selalu lewat migration baru; jangan edit migration yang sudah dijalankan di produksi.
