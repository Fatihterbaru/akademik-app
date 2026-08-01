<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $mataKuliah = MataKuliah::where('nama_mk', 'like', "%".$search."%")
            ->orWhere('kode_mk', 'like', "%".$search."%")
            ->paginate(5);

        return view('mata_kuliah.index', compact('mataKuliah'));
    }

    public function create()
    {
        return view('mata_kuliah.create');
    }

    public function store(Request $request)
    {
        MataKuliah::create($request->all());

        return redirect('/mata-kuliah')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $mataKuliah = MataKuliah::findOrFail($id);

        return view('mata_kuliah.edit', compact('mataKuliah'));
    }

    public function update(Request $request, $id)
    {
        $mataKuliah = MataKuliah::findOrFail($id);

        $mataKuliah->update($request->all());

        return redirect('/mata-kuliah')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $mataKuliah = MataKuliah::findOrFail($id);

        $mataKuliah->delete();

        return redirect('/mata-kuliah')
            ->with('success', 'Data berhasil dihapus');
    }
}