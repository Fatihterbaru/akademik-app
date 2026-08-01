<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jurusan;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        Jurusan::create([
            'nama_jurusan' => 'Teknik Informatika',
            'kode_jurusan' => 'TI',
        ]);

        Jurusan::create([
            'nama_jurusan' => 'Sistem Informasi',
            'kode_jurusan' => 'SI',
        ]);

        Jurusan::create([
            'nama_jurusan' => 'Manajemen Informatika',
            'kode_jurusan' => 'MI',
        ]);
    }
}