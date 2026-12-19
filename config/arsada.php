<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Organization info
    |--------------------------------------------------------------------------
    |
    | Data sekretariat belum ditetapkan. Nilai null ditampilkan sebagai
    | placeholder "[...]" di tampilan publik; jangan isi dengan data rekaan.
    |
    */

    'organization' => [
        'name' => 'ARSADA Wilayah Provinsi Bali',
        'short_name' => 'ARSADA Wilayah Bali',
        'long_name' => 'Pengurus Wilayah Asosiasi Rumah Sakit Daerah Seluruh Indonesia Provinsi Bali',
        'address' => env('ARSADA_ADDRESS'),
        'phone' => env('ARSADA_PHONE'),
        'email' => env('ARSADA_EMAIL'),
        'map_embed_url' => env('ARSADA_MAP_EMBED_URL'),
        'chair_greeting' => env('ARSADA_CHAIR_GREETING'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Related links (footer & beranda)
    |--------------------------------------------------------------------------
    |
    | Tautan dengan url null ditampilkan sebagai teks biasa sampai URL resminya
    | dikonfirmasi.
    |
    */

    'related_links' => [
        ['label' => 'ARSADA Pusat', 'url' => 'https://arsada.org'],
        ['label' => 'Dinas Kesehatan Provinsi Bali', 'url' => null],
        ['label' => 'PERSI Wilayah Bali', 'url' => null],
        ['label' => 'Kementerian Kesehatan', 'url' => 'https://kemkes.go.id'],
        ['label' => 'BPJS Kesehatan', 'url' => 'https://bpjs-kesehatan.go.id'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Hospital article ingest
    |--------------------------------------------------------------------------
    */

    'ingest' => [
        // Terbitkan langsung artikel hasil ingest tanpa moderasi manual.
        'auto_publish' => (bool) env('ARSADA_INGEST_AUTO_PUBLISH', false),

        // Jumlah maksimum item per permintaan ingest.
        'max_items' => 50,

        // Batas ukuran unduhan gambar sampul (byte) untuk job DownloadArticleCover.
        'max_cover_bytes' => 5 * 1024 * 1024,

        // Parameter query pelacakan yang dibuang saat normalisasi source_url.
        'tracking_params' => ['fbclid', 'gclid', 'mc_cid', 'mc_eid'],
    ],

    'per_page' => 12,

    /*
    |--------------------------------------------------------------------------
    | Initial admin (AdminUserSeeder)
    |--------------------------------------------------------------------------
    */

    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrator'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];
