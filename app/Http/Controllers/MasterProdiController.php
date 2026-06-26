<?php

namespace App\Http\Controllers;

use App\Models\MasterProdi;
use Illuminate\Http\Request;

class MasterProdiController extends Controller
{
    // halaman daftar prodi
    public function index()
    {
        $prodis = MasterProdi::all();
        return view('master_prodi.index', compact('prodis'));
    }
    // halaman form tambah prodi
    public function create()
    {
        return view('master_prodi.create');
    }
    // proses simpan prodi
    public function store(Request $request)
    {
        $request->validate([
            'id_prodi' => 'required|unique:master_prodis,id_prodi|max:10',
            'nama_prodi' => 'required|max:100',
            'jenjang' => 'required|max:10',
        ]);

        MasterProdi::create($request->all());
        return redirect()->route('master-prodi.index')->with('success', 'Prodi berhasil ditambahkan.');
    }
    // proses hapus data prodi
    public function destroy($id)
    {
        $prodi = MasterProdi::findOrFail($id);
        try {
            $prodi->delete();
            return redirect()->route('master-prodi.index')->with('success', 'Prodi berhasil dihapus');
        } catch (\Exception $e) {
            // buat mencegah error jika prodi udah terikat dengan mahasiswa/dosen Constraint Restrict
            return redirect()->route('master-prodi.index')->with('error', 'Prodi tidak bisa dihapus karena sudah digunakan oleh data lain.');

        }
    }
    // update
        public function update(Request $request, $id)
    {
        $request->validate([
            'nama_prodi' => 'required|max:100',
            'jenjang' => 'required|max:10',
        ]);

        $prodi = MasterProdi::findOrFail($id);
        $prodi->update($request->all());

        return redirect()->route('master-prodi.index')->with('success', 'Data prodi berhasil diubah!');
    }
}   
