<?php

namespace App\Http\Controllers;

use App\Models\MasterMatakuliah;
use App\Models\MasterProdi;
use App\Models\MasterKurikulum;
use App\Models\MasterDosen;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index()
    {
        $matakuliahs = MasterMatakuliah::with(['prodi', 'kurikulum', 'dosen'])->get();
        $prodis = MasterProdi::all();
        $kurikulums = MasterKurikulum::all();
        $dosens = MasterDosen::whereHas('jabatans', function($query) {
            $query->where('master_jabatans.id_jabatan', 'DSN');
        })->get(); // Untuk dropdown select di form
        
        return view('matakuliah.index', compact('matakuliahs', 'prodis', 'kurikulums', 'dosens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_matakuliah' => 'required|unique:master_matakuliahs,id_matakuliah|max:20',
            'nama_matakuliah' => 'required|max:150',
            'sks' => 'required|numeric|between:1,6',
            'semester_rekomendasi' => 'required|numeric|between:1,8',
            'id_prodi' => 'required|exists:master_prodis,id_prodi',
            'id_kurikulum' => 'required|exists:master_kurikulums,id_kurikulum',
            'id_dosen' => 'required|exists:master_dosens,id_dosen',
        ]);

        MasterMatakuliah::create($request->all());
        return redirect()->back()->with('success', 'Mata Kuliah paket berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_matakuliah' => 'required|max:150',
            'sks' => 'required|numeric|between:1,6',
            'semester_rekomendasi' => 'required|numeric|between:1,8',
            'id_prodi' => 'required|exists:master_prodis,id_prodi',
            'id_kurikulum' => 'required|exists:master_kurikulums,id_kurikulum',
            'id_dosen' => 'required|exists:master_dosens,id_dosen',
        ]);

        $mk = MasterMatakuliah::findOrFail($id);
        $mk->update($request->all());

        return redirect()->back()->with('success', 'Data Mata Kuliah berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $mk = MasterMatakuliah::findOrFail($id);
        $mk->delete();
        return redirect()->back()->with('success', 'Mata Kuliah berhasil dihapus!');
    }
}