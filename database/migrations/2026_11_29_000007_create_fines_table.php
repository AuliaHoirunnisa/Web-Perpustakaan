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
        Schema::create('denda', function (Blueprint $table) {
            $table->id();
            $table->string('id_denda', 40)->unique();
            $table->foreignId('loan_id')->constrained('peminjaman')->cascadeOnDelete();
            $table->unsignedInteger('hari_terlambat')->default(0);
            $table->unsignedInteger('nominal')->default(0);
            $table->string('status_pembayaran', 30)->default('belum_dibayar')->index();
            $table->date('tanggal_catat');
            $table->date('tanggal_lunas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('denda');
    }
};
