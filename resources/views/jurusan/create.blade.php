@extends('layouts.app')

@section('content')

<h2>Tambah Jurusan</h2>

<form action="/jurusan" method="POST">

    @csrf

    <div class="mb-3">
        <label>Kode Jurusan</label>

        <input type="text"
               name="kode_jurusan"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Nama Jurusan</label>

        <input type="text"
               name="nama_jurusan"
               class="form-control">
    </div>

    <button class="btn btn-success">
        Simpan
    </button>

    <a href="/jurusan" class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection