<?php

namespace App\Models;

use App\Support\LibrarySampleData;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'singkatan',
        'tagline',
        'identitas',
        'sejarah',
        'visi',
        'misi',
        'layanan',
        'alamat',
        'telepon',
        'email',
        'jam_operasional',
        'kegiatan',
        'foto_gedung',
    ];

    protected $casts = [
        'identitas' => 'array',
        'sejarah' => 'array',
        'misi' => 'array',
        'layanan' => 'array',
        'jam_operasional' => 'array',
        'kegiatan' => 'array',
    ];

    /**
     * Kembalikan array profil terstruktur dengan fallback aman.
     */
    public static function currentOrFallback(): array
    {
        $fallback = LibrarySampleData::profile();
        $record = static::first();

        if (! $record) {
            return $fallback;
        }

        return [
            'nama' => $record->nama,
            'singkatan' => $record->singkatan ?? $fallback['singkatan'],
            'tagline' => $record->tagline ?? $fallback['tagline'],
            'is_placeholder' => false,
            'catatan_placeholder' => $fallback['catatan_placeholder'],
            'identitas' => $record->identitas ?? $fallback['identitas'],
            'sejarah' => ! empty($record->sejarah) ? $record->sejarah : $fallback['sejarah'],
            'visi' => $record->visi ?? $fallback['visi'],
            'misi' => ! empty($record->misi) ? $record->misi : $fallback['misi'],
            'layanan' => ! empty($record->layanan) ? $record->layanan : $fallback['layanan'],
            'alamat' => $record->alamat ?? $fallback['alamat'],
            'kontak' => [
                'telepon' => $record->telepon ?? $fallback['kontak']['telepon'],
                'email' => $record->email ?? $fallback['kontak']['email'],
                'jam_operasional' => ! empty($record->jam_operasional)
                    ? $record->jam_operasional
                    : $fallback['kontak']['jam_operasional'],
            ],
            'kegiatan' => ! empty($record->kegiatan) ? $record->kegiatan : $fallback['kegiatan'],
            'foto_gedung' => $record->foto_gedung,
        ];
    }
}
