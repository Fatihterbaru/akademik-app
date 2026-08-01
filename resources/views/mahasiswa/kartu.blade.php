@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-center">

    <div class="card shadow"
         style="width: 400px;
                border-radius: 20px;">

        <div class="card-header
                    bg-primary
                    text-white
                    text-center">

            <h4>
                KARTU MAHASISWA
            </h4>

        </div>

        <div class="card-body">

            <div class="text-center mb-4">

                <img src="https://ui-avatars.com/api/?name={{ $mahasiswa->nama }}"
                     class="rounded-circle">

            </div>

            <table class="table">

                <tr>
                    <th>NIM</th>
                    <td>{{ $mahasiswa->nim }}</td>
                </tr>

                <tr>
                    <th>Nama</th>
                    <td>{{ $mahasiswa->nama }}</td>
                </tr>

                <tr>
                    <th>Jurusan</th>

                    <td>
                        {{ $mahasiswa->jurusan->nama_jurusan }}
                    </td>

                </tr>

                <tr>
                    <th>No Kartu</th>

                    <td>
                        {{ $mahasiswa->kartuMahasiswa->nomor_kartu ?? '-' }}
                    </td>

                </tr>

            </table>

            <div class="text-center">

                <a href="/mahasiswa"
                   class="btn btn-secondary">

                    Kembali

                </a>

            </div>

        </div>

    </div>

</div>

@endsection