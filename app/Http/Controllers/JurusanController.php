<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $jurusan = Jurusan::where('nama_jurusan', 'like', "%".$search."%")
            ->orWhere('kode_jurusan', 'like', "%".$search."%")
            ->paginate(5);

        return view('jurusan.index', compact('jurusan'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        Jurusan::create($request->all());

        return redirect('/jurusan')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $jurusan->update($request->all());

        return redirect('/jurusan')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $jurusan->delete();

        return redirect('/jurusan')
            ->with('success', 'Data berhasil dihapus');
    }
}