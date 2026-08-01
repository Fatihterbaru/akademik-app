<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Jurusan;
use App\Models\MataKuliah;

class DashboardController extends Controller
{
    public function index()
{
    $totalMahasiswa = \App\Models\Mahasiswa::count();

    $totalJurusan = \App\Models\Jurusan::count();

    $totalMataKuliah = \App\Models\MataKuliah::count();

    $totalNilai = \App\Models\Nilai::count();

    $ti = \App\Models\Mahasiswa::whereHas(
        'jurusan',
        function ($q) {

            $q->where('kode_jurusan', 'TI');

        }
    )->count();

    $si = \App\Models\Mahasiswa::whereHas(
        'jurusan',
        function ($q) {

            $q->where('kode_jurusan', 'SI');

        }
    )->count();

    $mi = \App\Models\Mahasiswa::whereHas(
        'jurusan',
        function ($q) {

            $q->where('kode_jurusan', 'MI');

        }
    )->count();

    return view('dashboard', compact(
        'totalMahasiswa',
        'totalJurusan',
        'totalMataKuliah',
        'totalNilai',
        'ti',
        'si',
        'mi'
    ));
}
}