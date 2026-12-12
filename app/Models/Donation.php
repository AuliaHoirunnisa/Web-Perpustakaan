<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    protected $table = 'donasi';

    protected $fillable = [
        'nama_donatur',
        'judul_buku',
        'jumlah_buku',
        'tanggal_donasi',
        'keterangan',
    ];

    protected $casts = [
        'jumlah_buku' => 'integer',
        'tanggal_donasi' => 'date',
    ];
}
