<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hospitals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('region_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_name')->nullable();
            $table->string('type', 20); // RSUD|RSU|RSJ|RS Mata|RS Pratama
            $table->string('director_name')->nullable();
            $table->string('website_url')->nullable();
            // Kontak diisi dari situs resmi RS; null bila tidak tercantum (jangan diisi data rekaan).
            $table->string('address')->nullable();
            $table->string('phone', 100)->nullable();
            $table->string('email')->nullable();
            $table->string('logo_url', 2048)->nullable(); // URL logo di situs RS
            $table->string('logo_path')->nullable(); // salinan lokal di disk public (hospitals:fetch-logos)
            $table->text('notes')->nullable(); // catatan internal admin, tidak tampil publik
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            // Pengaturan sumber berita (ingest dari scraper eksternal)
            $table->boolean('scrape_enabled')->default(false);
            $table->boolean('excerpt_only')->default(true);
            $table->unsignedInteger('max_excerpt_chars')->default(400);
            $table->boolean('download_covers')->default(false);
            $table->timestamp('last_ingested_at')->nullable();

            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospitals');
    }
};
