<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::create([
            'jurusan_id' => 1,
            'nim' => '230001',
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jakarta',
        ]);

        Mahasiswa::create([
            'jurusan_id' => 2,
            'nim' => '230002',
            'nama' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'jenis_kelamin' => 'P',
            'alamat' => 'Bandung',
        ]);
    }
}