# Situs ARSADA Wilayah Provinsi Bali

Company profile Pengurus Wilayah ARSADA Provinsi Bali (periode 2026–2030): profil, pengurus,
21 RS anggota, berita ARSADA, berita RS anggota (via API ingest), kegiatan, regulasi, kontak,
dan panel admin. Panduan pengembangan lengkap ada di `CLAUDE.md`.

## Menjalankan

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
# isi ADMIN_EMAIL & ADMIN_PASSWORD di .env
php artisan migrate --seed
php artisan storage:link
composer run dev
```

Panel admin: `/admin`. Data contoh (lokal saja): `php artisan db:seed --class=DemoSeeder`.

## API ingest berita RS

Buat token scraper: `php artisan arsada:scraper-token scraper@domain` (atau lewat menu
*Pengguna & token API*). Kirim `POST /api/ingest/articles` dengan header
`Authorization: Bearer <token>` dan payload sesuai `CLAUDE.md`. Sebelum RS bisa menerima
berita, admin harus mengisi URL situs resmi dan mengaktifkan *Terima berita dari scraper*.

## Perintah

```bash
php artisan test     # Pest
./vendor/bin/pint    # format
npm run build        # aset produksi
```
