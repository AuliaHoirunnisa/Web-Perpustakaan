<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $table = 'buku';

    protected $fillable = [
        'kode_buku',
        'isbn',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'kategori',
        'rak',
        'stok',
        'ringkasan',
    ];

    protected $casts = [
        'tahun_terbit' => 'integer',
        'stok' => 'integer',
    ];

    protected $appends = ['status'];

    /**
     * Status ketersediaan buku fisik berdasarkan sisa stok.
     */
    protected function status(): Attribute
    {
        return Attribute::get(fn () => $this->stok > 0 ? 'tersedia' : 'kosong');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }
}
