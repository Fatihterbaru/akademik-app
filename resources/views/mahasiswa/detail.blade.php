@extends('layouts.app')

@section('content')

<h2 class="mb-4">
    Detail Mahasiswa
</h2>

<div class="card shadow mb-4">

    <div class="card-header bg-primary text-white">
        Biodata Mahasiswa
    </div>

    <div class="card-body">

        <table class="table">

            <tr>
                <th width="200">NIM</th>
                <td>{{ $mahasiswa->nim }}</td>
            </tr>

            <tr>
                <th>Nama</th>
                <td>{{ $mahasiswa->nama }}</td>
            </tr>

            <tr>
                <th>Email</th>
                <td>{{ $mahasiswa->email }}</td>
            </tr>

            <tr>
                <th>Jenis Kelamin</th>
                <td>{{ $mahasiswa->jenis_kelamin }}</td>
            </tr>

            <tr>
                <th>Alamat</th>
                <td>{{ $mahasiswa->alamat }}</td>
            </tr>

            <tr>
                <th>Jurusan</th>
                <td>{{ $mahasiswa->jurusan->nama_jurusan }}</td>
            </tr>

            <tr>
                <th>No Kartu</th>

                <td>
                    {{ $mahasiswa->kartuMahasiswa->nomor_kartu ?? '-' }}
                </td>

            </tr>

        </table>

    </div>

</div>

<div class="card shadow">
<div class="card shadow mb-4">

    <div class="card-header bg-dark text-white">

        Tambah Nilai

    </div>

    <div class="card-body">

        <form action="/mahasiswa/{{ $mahasiswa->id }}/nilai"
              method="POST">

            @csrf

            <div class="row">

                <div class="col-md-5">

                    <select name="mata_kuliah_id"
                            class="form-control">

                        <option value="">
                            -- Pilih Mata Kuliah --
                        </option>

                        @foreach($mataKuliah as $mk)

                        <option value="{{ $mk->id }}">

                            {{ $mk->nama_mk }}

                        </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-5">

                    <input type="number"
                           name="nilai"
                           class="form-control"
                           placeholder="Input nilai">

                </div>

                <div class="col-md-2">

                    <button class="btn btn-success w-100">

                        Simpan

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>
    <div class="card-header bg-success text-white">
        Nilai Mata Kuliah
    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead class="table-dark">

                <tr>
                    <th>No</th>
                    <th>Kode MK</th>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Nilai</th>
                </tr>

            </thead>

            <tbody>

                @forelse($mahasiswa->nilai as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ $item->mataKuliah->kode_mk }}
                    </td>

                    <td>
                        {{ $item->mataKuliah->nama_mk }}
                    </td>

                    <td>
                        {{ $item->mataKuliah->sks }}
                    </td>

                    <td>
                        <span class="badge bg-primary">
                            {{ $item->nilai }}
                        </span>
                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5" class="text-center">
                        Belum ada nilai
                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        <a href="/mahasiswa" class="btn btn-secondary">
            Kembali
        </a>

    </div>

</div>

@endsection