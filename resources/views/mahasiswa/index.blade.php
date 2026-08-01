@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="d-flex
            justify-content-between
            align-items-center
            mb-4">

    <h2>
        Data Mahasiswa
    </h2>

    <a href="/mahasiswa/create"
       class="btn btn-primary">

        Tambah Mahasiswa

    </a>

</div>
<div class="mb-3 d-flex gap-2">

    <a href="/mahasiswa"
       class="btn btn-dark">

        Semua

    </a>

    <a href="/mahasiswa?jurusan=TI"
       class="btn btn-primary">

        TI

    </a>

    <a href="/mahasiswa?jurusan=SI"
       class="btn btn-success">

        SI

    </a>

    <a href="/mahasiswa?jurusan=MI"
       class="btn btn-warning">

        MI

    </a>

</div>
<form action="/mahasiswa" method="GET" class="mb-3">

    <div class="row">

        <div class="col-md-4">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari nama atau NIM">
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary">
                Search
            </button>
        </div>

    </div>

</form>

    <div class="table-responsive">

<table class="table table-bordered align-middle">
        <thead class="table-dark">

    <tr>

        <th>No</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>No Kartu</th>
        <th>Mata Kuliah</th>
        <th>Aksi</th>

    </tr>

</thead>

        <tbody>

@forelse($mahasiswa as $item)

<tr>

    <td>

        {{ ($mahasiswa->currentPage()-1)
            * $mahasiswa->perPage()
            + $loop->iteration }}

    </td>

    <td>{{ $item->nim }}</td>

    <td>{{ $item->nama }}</td>

    <td>

        {{ $item->jurusan->nama_jurusan }}

    </td>

    <td>

        {{ $item->kartuMahasiswa->nomor_kartu ?? '-' }}

    </td>

    <td>

        @forelse($item->nilai as $nilai)

            <span class="badge bg-primary mb-1">

                {{ $nilai->mataKuliah->nama_mk }}
                ({{ $nilai->nilai }})

            </span>

        @empty

            <span class="text-muted">

                Belum ada nilai

            </span>

        @endforelse

    </td>

    <td>

        <div class="d-flex flex-wrap gap-2">

            <a href="/mahasiswa/detail/{{ $item->id }}"
   class="btn btn-info btn-sm d-flex align-items-center justify-content-center"
   style="height:31px;">

    Detail

</a>

            <a href="/mahasiswa/kartu/{{ $item->id }}"
   class="btn btn-dark btn-sm d-flex align-items-center justify-content-center"
   style="height:31px;">

    Kartu

</a>

            <a href="/mahasiswa/{{ $item->id }}/edit"
   class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
   style="height:31px;">

    Edit

</a>

            <form action="/mahasiswa/{{ $item->id }}"
                  method="POST"
                  class="form-delete">

                @csrf
                @method('DELETE')

                <button class="btn btn-danger btn-sm d-flex align-items-center justify-content-center"
        style="height:31px;">

    Hapus

</button>

            </form>

        </div>

    </td>

</tr>

@empty

<tr>

    <td colspan="7"
        class="text-center text-muted">

        Data mahasiswa kosong

    </td>

</tr>

@endforelse

</tbody>
    </table>
    <div class="mt-3">
    {{ $mahasiswa->links() }}
</div>
</div>
</div>
@endsection