<?php

namespace Database\Seeders;

use App\Models\LibraryProfile;
use App\Support\LibrarySampleData;
use Illuminate\Database\Seeder;

class LibraryProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sample = LibrarySampleData::profile();

        LibraryProfile::updateOrCreate(
            ['nama' => $sample['nama']],
            [
                'singkatan' => $sample['singkatan'],
                'tagline' => $sample['tagline'],
                'identitas' => $sample['identitas'],
                'sejarah' => $sample['sejarah'],
                'visi' => $sample['visi'],
                'misi' => $sample['misi'],
                'layanan' => $sample['layanan'],
                'alamat' => $sample['alamat'],
                'telepon' => $sample['kontak']['telepon'],
                'email' => $sample['kontak']['email'],
                'jam_operasional' => $sample['kontak']['jam_operasional'],
                'kegiatan' => $sample['kegiatan'],
                'foto_gedung' => null,
            ]
        );
    }
}
