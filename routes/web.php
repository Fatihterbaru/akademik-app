<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\NilaiController;

Route::get('/', [PageController::class, 'home']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/profile', [PageController::class, 'profile']);
Route::get(
    '/mahasiswa/detail/{id}',
    [MahasiswaController::class, 'detail']
);
Route::get(
    '/mahasiswa/kartu/{id}',
    [MahasiswaController::class, 'kartu']
);
Route::post(
    '/mahasiswa/{id}/nilai',
    [MahasiswaController::class, 'storeNilai']
);
Route::resource('mahasiswa', MahasiswaController::class);
Route::get('/', [DashboardController::class, 'index']);
Route::resource('jurusan', JurusanController::class);
Route::resource('mata-kuliah', MataKuliahController::class);
Route::resource('nilai', NilaiController::class);
Route::view('/about', 'about');