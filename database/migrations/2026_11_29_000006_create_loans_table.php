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
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->string('id_peminjaman', 40)->unique();
            $table->foreignId('visitor_id')->constrained('pengunjung')->cascadeOnDelete();
            $table->foreignId('book_id')->constrained('buku')->restrictOnDelete();
            $table->foreignId('petugas_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali_rencana');
            $table->date('tanggal_dikembalikan')->nullable();
            $table->string('status', 30)->default('dipinjam')->index();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
