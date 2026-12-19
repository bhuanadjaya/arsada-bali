<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('board_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // "2026–2030"
            $table->string('decree_number')->nullable();
            $table->date('decree_date')->nullable();
            $table->string('decree_file_path')->nullable();
            $table->boolean('is_current')->default(false)->index();
            $table->timestamps();
        });

        Schema::create('board_divisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('board_period_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('kind', 20); // advisory|executive|division|extraordinary
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('board_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('board_division_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('position', 30);
            $table->string('photo_path')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('board_members');
        Schema::dropIfExists('board_divisions');
        Schema::dropIfExists('board_periods');
    }
};
