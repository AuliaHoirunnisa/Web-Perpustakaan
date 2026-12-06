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
        Schema::create('ebooks', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ebook', 40)->unique();
            $table->string('judul')->index();
            $table->string('penulis');
            $table->string('kategori', 100)->index();
            $table->unsignedSmallInteger('tahun_terbit')->nullable();
            $table->unsignedInteger('halaman')->nullable();
            $table->string('format', 60)->nullable();
            $table->string('file_path')->nullable();
            $table->string('sampul_aksen', 20)->default('#48829E');
            $table->text('ringkasan')->nullable();
            $table->string('status_file', 30)->default('belum_tersedia');
            $table->string('status_publikasi', 60)->default('Menunggu unggah file');
            $table->json('pratinjau_bab')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ebooks');
    }
};
