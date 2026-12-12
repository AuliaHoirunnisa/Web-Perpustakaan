<?php

namespace App\Models;

use App\Support\LibrarySampleData;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Throwable;

class LibraryProfile extends Model
{
    use HasFactory;

    protected $table = 'profil_perpustakaan';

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

        if (!$record) {
            return $fallback;
        }

        return [
            'nama' => $record->nama,
            'singkatan' => $record->singkatan ?? $fallback['singkatan'],
            'tagline' => $record->tagline ?? $fallback['tagline'],
            'is_placeholder' => false,
            'catatan_placeholder' => $fallback['catatan_placeholder'],
            'identitas' => $record->identitas ?? $fallback['identitas'],
            'sejarah' => !empty($record->sejarah) ? $record->sejarah : $fallback['sejarah'],
            'visi' => $record->visi ?? $fallback['visi'],
            'misi' => !empty($record->misi) ? $record->misi : $fallback['misi'],
            'layanan' => !empty($record->layanan) ? $record->layanan : $fallback['layanan'],
            'alamat' => $record->alamat ?? $fallback['alamat'],
            'kontak' => [
                'telepon' => $record->telepon ?? $fallback['kontak']['telepon'],
                'email' => $record->email ?? $fallback['kontak']['email'],
                'jam_operasional' => !empty($record->jam_operasional)
                    ? $record->jam_operasional
                    : $fallback['kontak']['jam_operasional'],
            ],
            'kegiatan' => !empty($record->kegiatan) ? $record->kegiatan : $fallback['kegiatan'],
            'foto_gedung' => $record->foto_gedung,
        ];
    }

    /**
     * Hitung status buka/tutup perpustakaan saat ini berdasarkan jadwal operasional WIB (Asia/Jakarta).
     *
     * @return array{is_open: bool, label: string, today_hours: string, open_minutes: int|null, close_minutes: int|null, is_holiday: bool}
     */
    public static function openStatusNow(?array $profile = null): array
    {
        if ($profile === null) {
            $profile = LibrarySampleData::profile();
            try {
                if (Schema::hasTable('profil_perpustakaan')) {
                    $profile = static::currentOrFallback();
                }
            } catch (Throwable) {
                // Gunakan fallback bila database belum siap
            }
        }

        $now = Carbon::now('Asia/Jakarta');
        $dayIdx = $now->dayOfWeekIso; // 1 = Senin .. 7 = Minggu
        $currentMinutes = ($now->hour * 60) + $now->minute;

        $dayMap = [
            'senin' => 1,
            'selasa' => 2,
            'rabu' => 3,
            'kamis' => 4,
            'jumat' => 5,
            'sabtu' => 6,
            'minggu' => 7,
        ];

        $schedule = $profile['kontak']['jam_operasional'] ?? [];
        foreach ($schedule as $row) {
            $hariRaw = mb_strtolower((string) ($row['hari'] ?? ''));
            $waktuRaw = (string) ($row['waktu'] ?? '');

            $matchesDay = str_contains($hariRaw, 'setiap hari');
            if (!$matchesDay) {
                $foundDays = [];
                foreach ($dayMap as $name => $num) {
                    if (str_contains($hariRaw, $name)) {
                        $foundDays[] = $num;
                    }
                }
                if (count($foundDays) >= 2 && (str_contains($hariRaw, '-') || str_contains($hariRaw, '–') || str_contains($hariRaw, 's.d'))) {
                    $minDay = min($foundDays);
                    $maxDay = max($foundDays);
                    $matchesDay = $dayIdx >= $minDay && $dayIdx <= $maxDay;
                } elseif (count($foundDays) >= 1) {
                    $matchesDay = in_array($dayIdx, $foundDays, true);
                }
            }

            if (!$matchesDay) {
                continue;
            }

            if (str_contains(mb_strtolower($waktuRaw), 'tutup') || str_contains(mb_strtolower($waktuRaw), 'libur')) {
                return [
                    'is_open' => false,
                    'label' => 'Tutup',
                    'today_hours' => $waktuRaw ?: 'Tutup',
                    'open_minutes' => null,
                    'close_minutes' => null,
                    'is_holiday' => true,
                ];
            }

            if (preg_match('/(\d{1,2})[:.](\d{2})\s*(?:[-–—]|s\.?d\.?|sampai)\s*(\d{1,2})[:.](\d{2})/iu', $waktuRaw, $m)) {
                $openMin = ((int) $m[1] * 60) + (int) $m[2];
                $closeMin = ((int) $m[3] * 60) + (int) $m[4];
                $isOpen = $currentMinutes >= $openMin && $currentMinutes < $closeMin;

                return [
                    'is_open' => $isOpen,
                    'label' => $isOpen ? 'Buka' : 'Tutup',
                    'today_hours' => $waktuRaw,
                    'open_minutes' => $openMin,
                    'close_minutes' => $closeMin,
                    'is_holiday' => false,
                ];
            }

            // Fallback default 10.00 - 19.00 WIB bila format waktu tidak standar
            $isOpen = $currentMinutes >= (10 * 60) && $currentMinutes < (19 * 60);

            return [
                'is_open' => $isOpen,
                'label' => $isOpen ? 'Buka' : 'Tutup',
                'today_hours' => $waktuRaw ?: '10.00 – 19.00 WIB',
                'open_minutes' => 10 * 60,
                'close_minutes' => 19 * 60,
                'is_holiday' => false,
            ];
        }

        return [
            'is_open' => false,
            'label' => 'Tutup',
            'today_hours' => 'Di luar jam layanan',
            'open_minutes' => null,
            'close_minutes' => null,
            'is_holiday' => true,
        ];
    }
}
