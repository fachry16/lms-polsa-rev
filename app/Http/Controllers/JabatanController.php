<?php

namespace App\Http\Controllers;

use App\Models\MasterJabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    public function index()
    {
        $jabatans = MasterJabatan::all();
        return view('jabatan.index', compact('jabatans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_jabatan' => 'required|unique:master_jabatans,id_jabatan|max:10',
            'nama_jabatan' => 'required|max:100',
        ]);

        MasterJabatan::create($request->all());
        return redirect()->back()->with('success', 'Jabatan baru berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $jabatan = MasterJabatan::findOrFail($id);
        $jabatan->delete();
        return redirect()->back()->with('success', 'Jabatan berhasil dihapus!');
    }
}