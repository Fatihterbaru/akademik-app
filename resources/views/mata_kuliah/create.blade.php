@extends('layouts.app')

@section('content')

<h2>Tambah Mata Kuliah</h2>

<form action="/mata-kuliah" method="POST">

    @csrf

    <div class="mb-3">
        <label>Kode MK</label>

        <input type="text"
               name="kode_mk"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Nama Mata Kuliah</label>

        <input type="text"
               name="nama_mk"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>SKS</label>

        <input type="number"
               name="sks"
               class="form-control">
    </div>

    <button class="btn btn-success">
        Simpan
    </button>

    <a href="/mata-kuliah" class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection