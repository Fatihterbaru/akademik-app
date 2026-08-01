@extends('layouts.app')

@section('content')

<div class="d-flex
            justify-content-between
            align-items-center
            mb-4">

    <h2>
        Data Nilai Mahasiswa
    </h2>

    <a href="/nilai/create"
       class="btn btn-primary">

        Tambah Nilai

    </a>

</div>

<table class="table table-bordered">

    <thead class="table-dark">

        <tr>
            <th>No</th>
            <th>Mahasiswa</th>
            <th>Mata Kuliah</th>
            <th>Nilai</th>
            <th>Aksi</th>
        </tr>

    </thead>

    <tbody>

        @forelse($nilai as $item)

        <tr>

            <td>{{ ($nilai->currentPage()-1)
    * $nilai->perPage()
    + $loop->iteration }}</td>

            <td>
                {{ $item->mahasiswa->nama }}
            </td>

            <td>
                {{ $item->mataKuliah->nama_mk }}
            </td>

            <td>
                {{ $item->nilai }}
            </td>

            <td>

    <div class="d-flex flex-wrap gap-2">

                <a href="/nilai/{{ $item->id }}/edit"
                   class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form action="/nilai/{{ $item->id }}"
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

    <td colspan="7"
        class="text-center text-muted">

        Data nilai kosong

    </td>

</tr>
        @endforelse

    </tbody>

</table>

{{ $nilai->links() }}
@endsection