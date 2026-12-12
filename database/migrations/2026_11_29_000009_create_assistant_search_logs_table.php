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
        Schema::create('riwayat_pencarian_asisten', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->index();
            $table->text('pertanyaan');
            $table->string('kata_kunci')->nullable();
            $table->string('hasil_fisik', 60);
            $table->string('alternatif_ebook', 120)->nullable();
            $table->string('status_tindak_lanjut', 40)->default('Belum ditindaklanjuti')->index();
            $table->text('catatan_petugas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_pencarian_asisten');
    }
};
