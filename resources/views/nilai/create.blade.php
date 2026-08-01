@extends('layouts.app')

@section('content')

<h2>Tambah Nilai</h2>

<form action="/nilai" method="POST">

    @csrf

    <div class="mb-3">

        <label>Mahasiswa</label>

        <select name="mahasiswa_id" class="form-control">

            <option value="">
                -- Pilih Mahasiswa --
            </option>

            @foreach($mahasiswa as $m)

            <option value="{{ $m->id }}">
                {{ $m->nama }}
            </option>

            @endforeach

        </select>

        @error('mahasiswa_id')
        <div class="text-danger">
            {{ $message }}
        </div>
        @enderror

    </div>

    <div class="mb-3">

        <label>Mata Kuliah</label>

        <select name="mata_kuliah_id" class="form-control">

            <option value="">
                -- Pilih Mata Kuliah --
            </option>

            @foreach($mataKuliah as $mk)

            <option value="{{ $mk->id }}">
                {{ $mk->nama_mk }}
            </option>

            @endforeach

        </select>

        @error('mata_kuliah_id')
        <div class="text-danger">
            {{ $message }}
        </div>
        @enderror

    </div>

    <div class="mb-3">

        <label>Nilai</label>

        <input type="number"
               name="nilai"
               class="form-control">

        @error('nilai')
        <div class="text-danger">
            {{ $message }}
        </div>
        @enderror

    </div>

    <button class="btn btn-success">
        Simpan
    </button>

    <a href="/nilai" class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection