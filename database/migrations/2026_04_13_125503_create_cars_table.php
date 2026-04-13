<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            // BASIC
            $table->string('name');
            $table->string('slug')->unique();
            $table->integer('price')->nullable();

            // INFO UTAMA
            $table->string('service_type')->nullable();
            // contoh: Unit + Driver

            $table->string('duration')->nullable();
            // contoh: Full Day

            $table->string('area')->nullable();
            // contoh: Malang - Batu

            // DESKRIPSI
            $table->text('description')->nullable();

            // INCLUDE / EXCLUDE
            $table->text('include')->nullable();
            $table->text('exclude')->nullable();

            // CATATAN PENTING
            $table->text('notes')->nullable();

            // GAMBAR (1 saja)
            $table->string('image')->nullable();

            // STATUS
            $table->boolean('is_available')->default(true);
            $table->boolean('is_featured')->default(false);

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
