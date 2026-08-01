@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-body">

        <h1 class="mb-4">
            About
        </h1>

        <p>
            Sistem Akademik Mahasiswa berbasis Laravel.
        </p>

        <p>
            Project ini dibuat untuk memenuhi tugas UTS
            Pemrograman Web Framework.
        </p>

        <hr>

        <h5>Fitur Aplikasi</h5>

        <ul>

            <li>CRUD Mahasiswa</li>
            <li>CRUD Jurusan</li>
            <li>CRUD Mata Kuliah</li>
            <li>CRUD Nilai</li>
            <li>Dashboard Statistik</li>
            <li>Search & Pagination</li>
            <li>SweetAlert Notification</li>

        </ul>

        <hr>

        <h5>Teknologi</h5>

        <ul>

            <li>Laravel 12</li>
            <li>Bootstrap 5</li>
            <li>MySQL</li>
            <li>SweetAlert2</li>

        </ul>

    </div>

</div>

@endsection