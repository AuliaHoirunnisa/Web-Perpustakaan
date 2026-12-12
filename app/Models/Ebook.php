<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ebook extends Model
{
    use HasFactory;

    protected $table = 'ebook';

    protected $fillable = [
        'kode_ebook',
        'judul',
        'penulis',
        'kategori',
        'tahun_terbit',
        'halaman',
        'format',
        'file_path',
        'cover_path',
        'sampul_aksen',
        'ringkasan',
        'status_file',
        'status_publikasi',
        'pratinjau_bab',
    ];

    protected $casts = [
        'tahun_terbit' => 'integer',
        'halaman' => 'integer',
        'pratinjau_bab' => 'array',
    ];
}
