<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regulations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type', 30);
            $table->string('number')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamps();

            $table->index(['type', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('regulations');
    }
};
