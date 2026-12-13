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
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('target_name')->unique(); // Samakan dengan nama Image Target Unity (misal: Action1, Artefact1)
            $table->string('name'); // Nama kartu yang tampil di UI & Web
            $table->text('effect'); // Deskripsi efek kartu / syarat misi
            $table->integer('point_or_coin')->default(0); // Nilai poin atau koin
            $table->string('image')->nullable(); // File gambar untuk Web Katalog
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
