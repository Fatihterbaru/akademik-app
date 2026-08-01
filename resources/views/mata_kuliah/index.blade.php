@extends('layouts.app')

@section('content')

<div class="d-flex
            justify-content-between
            align-items-center
            mb-4">

    <h2>
        Data Mata Kuliah
    </h2>

    <a href="/mata-kuliah/create"
       class="btn btn-primary">

        Tambah Mata Kuliah

    </a>

</div>

<form action="/mata-kuliah" method="GET" class="mb-3">

    <div class="row">

        <div class="col-md-4">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari mata kuliah">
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
            <th>Kode MK</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Aksi</th>
        </tr>

    </thead>

    <tbody>

        @forelse($mataKuliah as $item)

        <tr>

            <td>{{ ($mataKuliah->currentPage()-1)
    * $mataKuliah->perPage()
    + $loop->iteration }}</td>
            <td>{{ $item->kode_mk }}</td>
            <td>{{ $item->nama_mk }}</td>
            <td>{{ $item->sks }}</td>

            <td>

    <div class="d-flex flex-wrap gap-2">

                <a href="/mata-kuliah/{{ $item->id }}/edit"
                   class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form action="/mata-kuliah/{{ $item->id }}"
      method="POST"
      class="form-delete">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            >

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

        Data mata kuliah kosong

    </td>

</tr>
        @endforelse

    </tbody>

</table>

{{ $mataKuliah->links() }}
@endsection