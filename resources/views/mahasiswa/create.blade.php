@extends('layouts.app')
@section('content')
    <title>Tambah Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>


<div class="container mt-5">

    <h2>Tambah Mahasiswa</h2>

    <form action="/mahasiswa" method="POST">
        @csrf

        <div class="mb-3">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control">

@error('nim')
<div class="text-danger">
    {{ $message }}
</div>
@enderror
</div>

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control">
        @error('nama')
<div class="text-danger">
    {{ $message }}
</div>
@enderror
</div>


        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        @error('email')
<div class="text-danger">
    {{ $message }}
</div>
@enderror
</div>

        <div class="mb-3">
            <label>Jurusan</label>

            <select name="jurusan_id" class="form-control">

    <option value="">
        -- Pilih Jurusan --
    </option>

    @foreach($jurusan as $j)

        <option value="{{ $j->id }}">
            {{ $j->nama_jurusan }}
        </option>

    @endforeach

</select>

@error('jurusan_id')
<div class="text-danger">
    {{ $message }}
</div>
@enderror
        </div>

        <div class="mb-3">
            <label>Jenis Kelamin</label>

            <select name="jenis_kelamin" class="form-control">

    <option value="">
        -- Pilih Jenis Kelamin --
    </option>

    <option value="L">Laki-laki</option>
    <option value="P">Perempuan</option>

</select>

@error('jenis_kelamin')
<div class="text-danger">
    {{ $message }}
</div>
@enderror
        </div>

        <div class="mb-3">
            <label>Alamat</label>

            <textarea name="alamat" class="form-control"></textarea>
            @error('alamat')
<div class="text-danger">
    {{ $message }}
</div>
@enderror

        </div>

        <button class="btn btn-success">
            Simpan
        </button>
        <a href="/mahasiswa" class="btn btn-secondary">
    Kembali
</a>

    </form>

</div>

@endsection