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
            // Alamat & telepon belum tersedia untuk seluruh RS; jangan diisi data rekaan.
            $table->string('address')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('logo_path')->nullable();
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
