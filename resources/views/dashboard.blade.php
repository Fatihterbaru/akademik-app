@extends('layouts.app')

@section('content')

<h1 class="mb-4">
    Dashboard Akademik
</h1>

<div class="row">

    <div class="col-md-4">
        <div class="card bg-primary text-white mb-3">

            <div class="card-body">
                <h5>Total Mahasiswa</h5>

                <h2 class="fw-bold display-5">
    {{ $totalMahasiswa }}
</h2>
            </div>

        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-success text-white mb-3">

            <div class="card-body">
                <h5>Total Jurusan</h5>

                <h2 class="fw-bold display-5">
    {{ $totalJurusan }}
</h2>
            </div>

        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-warning text-white mb-3">

            <div class="card-body">
                <h5>Total Mata Kuliah</h5>

                <h2 class="fw-bold display-5">
                    {{ $totalMataKuliah }}
                </h2>
            </div>

        </div>
    </div>
    <div class="row mt-4">

    <div class="col-md-4 mb-3">

        <div class="card bg-primary text-white shadow">

            <div class="card-body">

                <h5>Teknik Informatika</h5>

                <h2>{{ $ti }}</h2>

                <p>Total Mahasiswa</p>

            </div>

        </div>

    </div>

    <div class="col-md-4 mb-3">

        <div class="card bg-success text-white shadow">

            <div class="card-body">

                <h5>Sistem Informasi</h5>

                <h2>{{ $si }}</h2>

                <p>Total Mahasiswa</p>

            </div>

        </div>

    </div>

    <div class="col-md-4 mb-3">

        <div class="card bg-warning text-dark shadow">

            <div class="card-body">

                <h5>Manajemen Informatika</h5>

                <h2>{{ $mi }}</h2>

                <p>Total Mahasiswa</p>

            </div>

        </div>

    </div>

</div>

</div>

@endsection