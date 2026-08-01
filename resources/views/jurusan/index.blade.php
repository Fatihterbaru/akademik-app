@extends('layouts.app')

@section('content')

<div class="d-flex
            justify-content-between
            align-items-center
            mb-4">

    <h2>
        Data Jurusan
    </h2>

    <a href="/jurusan/create"
       class="btn btn-primary">

        Tambah Jurusan

    </a>

</div>

<form action="/jurusan" method="GET" class="mb-3">

    <div class="row">

        <div class="col-md-4">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari jurusan">
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary">
                Search
            </button>
        </div>

    </div>

</form>

<table class="table table-bordered">

    <thead class="table-dark">

        <tr>
            <th>No</th>
            <th>Kode Jurusan</th>
            <th>Nama Jurusan</th>
            <th>Aksi</th>
        </tr>

    </thead>

    <tbody>

    @forelse($jurusan as $item)

    <tr>

        <td>{{ ($jurusan->currentPage()-1) * $jurusan->perPage() + $loop->iteration }}</td>
        <td>{{ $item->kode_jurusan }}</td>
        <td>{{ $item->nama_jurusan }}</td>

        <td>
            <div class="d-flex flex-wrap gap-2">

                <a href="/jurusan/{{ $item->id }}/edit"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="/jurusan/{{ $item->id }}"
                      method="POST"
                      class="form-delete">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">
                        Hapus
                    </button>

                </form>

            </div>
        </td>

    </tr>

    @empty

    <tr>
        <td colspan="4" class="text-center text-muted">
            Data jurusan kosong
        </td>
    </tr>

    @endforelse

</tbody>

</table>
{{ $jurusan->links() }}
@endsection
