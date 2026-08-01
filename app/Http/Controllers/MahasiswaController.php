<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;
    $jurusan = $request->jurusan;

    $mahasiswa = Mahasiswa::with(
        'jurusan',
        'kartuMahasiswa',
        'nilai.mataKuliah'
    )

    ->when($search, function ($query) use ($search) {

        $query->where('nama', 'like', "%".$search."%")
              ->orWhere('nim', 'like', "%".$search."%");

    })

    ->when($jurusan, function ($query) use ($jurusan) {

        $query->whereHas('jurusan', function ($q) use ($jurusan) {

            $q->where('kode_jurusan', $jurusan);

        });

    })

    ->paginate(5);

    return view('mahasiswa.index', compact('mahasiswa'));
}

    public function create()
    {
        $jurusan = Jurusan::all();

        return view('mahasiswa.create', compact('jurusan'));
    }

    public function store(Request $request)
{
    $request->validate([
        'nim' => 'required',
        'nama' => 'required',
        'email' => 'required|email',
        'jurusan_id' => 'required',
        'jenis_kelamin' => 'required',
        'alamat' => 'required',
    ]);

    Mahasiswa::create($request->all());

    return redirect('/mahasiswa')
        ->with('success', 'Data berhasil ditambahkan');
}
    public function edit($id)
{
    $mahasiswa = Mahasiswa::findOrFail($id);
    $jurusan = Jurusan::all();

    return view('mahasiswa.edit', compact('mahasiswa', 'jurusan'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nim' => 'required',
        'nama' => 'required',
        'email' => 'required|email',
        'jurusan_id' => 'required',
        'jenis_kelamin' => 'required',
        'alamat' => 'required',
    ]);

    $mahasiswa = Mahasiswa::findOrFail($id);

    $mahasiswa->update($request->all());

    return redirect('/mahasiswa')
        ->with('success', 'Data berhasil diupdate');
}
public function destroy($id)
{
    $mahasiswa = Mahasiswa::findOrFail($id);

    $mahasiswa->delete();

    return redirect('/mahasiswa')
        ->with('success', 'Data berhasil dihapus');
}
public function detail($id)
{
    $mahasiswa = Mahasiswa::with(
        'jurusan',
        'kartuMahasiswa',
        'nilai.mataKuliah'
    )->findOrFail($id);

    $mataKuliah = \App\Models\MataKuliah::all();

    return view(
        'mahasiswa.detail',
        compact('mahasiswa', 'mataKuliah')
    );
}
public function kartu($id)
{
    $mahasiswa = Mahasiswa::with(
        'jurusan',
        'kartuMahasiswa'
    )->findOrFail($id);

    return view('mahasiswa.kartu', compact('mahasiswa'));
}
public function storeNilai(Request $request, $id)
{
    $request->validate([

        'mata_kuliah_id' => 'required',

        'nilai' => 'required|numeric|min:0|max:100',

    ]);
$cek = \App\Models\Nilai::where(
    'mahasiswa_id',
    $id
)
->where(
    'mata_kuliah_id',
    $request->mata_kuliah_id
)
->exists();

if ($cek) {

    return redirect()->back()
        ->with('success',
            'Mata kuliah sudah diambil');

}
    \App\Models\Nilai::create([

        'mahasiswa_id' => $id,

        'mata_kuliah_id' => $request->mata_kuliah_id,

        'nilai' => $request->nilai,

    ]);

    return redirect()->back()
        ->with('success', 'Nilai berhasil ditambahkan');
}
}