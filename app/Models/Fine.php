<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fine extends Model
{
    use HasFactory;

    protected $table = 'denda';

    protected $fillable = [
        'id_denda',
        'loan_id',
        'hari_terlambat',
        'nominal',
        'status_pembayaran',
        'tanggal_catat',
        'tanggal_lunas',
    ];

    protected $casts = [
        'hari_terlambat' => 'integer',
        'nominal' => 'integer',
        'tanggal_catat' => 'date',
        'tanggal_lunas' => 'date',
    ];

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }
}
