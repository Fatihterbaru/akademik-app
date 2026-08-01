@extends('layouts.app')

@section('content')

<h2>Edit Jurusan</h2>

<form action="/jurusan/{{ $jurusan->id }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Kode Jurusan</label>

        <input type="text"
               name="kode_jurusan"
               class="form-control"
               value="{{ $jurusan->kode_jurusan }}">
    </div>

    <div class="mb-3">
        <label>Nama Jurusan</label>

        <input type="text"
               name="nama_jurusan"
               class="form-control"
               value="{{ $jurusan->nama_jurusan }}">
    </div>

    <button class="btn btn-primary">
        Update
    </button>

    <a href="/jurusan" class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection