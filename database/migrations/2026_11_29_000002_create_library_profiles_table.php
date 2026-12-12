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
        Schema::create('profil_perpustakaan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('singkatan', 100)->nullable();
            $table->string('tagline')->nullable();
            $table->json('identitas')->nullable();
            $table->json('sejarah')->nullable();
            $table->text('visi')->nullable();
            $table->json('misi')->nullable();
            $table->json('layanan')->nullable();
            $table->text('alamat')->nullable();
            $table->string('telepon', 60)->nullable();
            $table->string('email', 120)->nullable();
            $table->json('jam_operasional')->nullable();
            $table->json('kegiatan')->nullable();
            $table->string('foto_gedung')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profil_perpustakaan');
    }
};
