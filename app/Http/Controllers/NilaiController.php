<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $nilai = Nilai::with('mahasiswa', 'mataKuliah')
            ->paginate(5);

        return view('nilai.index', compact('nilai'));
    }

    public function create()
    {
        $mahasiswa = Mahasiswa::all();
        $mataKuliah = MataKuliah::all();

        return view('nilai.create', compact(
            'mahasiswa',
            'mataKuliah'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required',
            'mata_kuliah_id' => 'required',
            'nilai' => 'required|numeric|min:0|max:100',
        ]);

        Nilai::create($request->all());

        return redirect('/nilai')
            ->with('success', 'Data nilai berhasil ditambahkan');
    }

    public function edit($id)
    {
        $nilai = Nilai::findOrFail($id);

        $mahasiswa = Mahasiswa::all();
        $mataKuliah = MataKuliah::all();

        return view('nilai.edit', compact(
            'nilai',
            'mahasiswa',
            'mataKuliah'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'mahasiswa_id' => 'required',
            'mata_kuliah_id' => 'required',
            'nilai' => 'required|numeric|min:0|max:100',
        ]);

        $nilai = Nilai::findOrFail($id);

        $nilai->update($request->all());

        return redirect('/nilai')
            ->with('success', 'Data nilai berhasil diupdate');
    }

    public function destroy($id)
    {
        $nilai = Nilai::findOrFail($id);

        $nilai->delete();

        return redirect('/nilai')
            ->with('success', 'Data nilai berhasil dihapus');
    }
}