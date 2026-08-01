@extends('layouts.app')

@section('content')

<h2>Edit Mata Kuliah</h2>

<form action="/mata-kuliah/{{ $mataKuliah->id }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Kode MK</label>

        <input type="text"
               name="kode_mk"
               class="form-control"
               value="{{ $mataKuliah->kode_mk }}">
    </div>

    <div class="mb-3">
        <label>Nama Mata Kuliah</label>

        <input type="text"
               name="nama_mk"
               class="form-control"
               value="{{ $mataKuliah->nama_mk }}">
    </div>

    <div class="mb-3">
        <label>SKS</label>

        <input type="number"
               name="sks"
               class="form-control"
               value="{{ $mataKuliah->sks }}">
    </div>

    <button class="btn btn-primary">
        Update
    </button>

    <a href="/mata-kuliah" class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection