<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssistantSearchLog extends Model
{
    use HasFactory;

    protected $table = 'riwayat_pencarian_asisten';

    protected $fillable = [
        'tanggal',
        'pertanyaan',
        'kata_kunci',
        'hasil_fisik',
        'alternatif_ebook',
        'status_tindak_lanjut',
        'catatan_petugas',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}
