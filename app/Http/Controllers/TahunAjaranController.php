<?php

namespace App\Http\Controllers;

use App\Models\MasterTahunAjaran;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    public function index()
    {
        $tahunAjarans = MasterTahunAjaran::orderBy('id_tahun_ajaran', 'desc')->get();
        return view('tahun_ajaran.index', compact('tahunAjarans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_tahun_ajaran' => 'required|unique:master_tahun_ajarans,id_tahun_ajaran|max:10',
            'nama_tahun_ajaran' => 'required|max:50',
        ]);

        // Kirim angka 0 untuk status tidak aktif bawaan
        MasterTahunAjaran::create([
            'id_tahun_ajaran' => $request->id_tahun_ajaran,
            'nama_tahun_ajaran' => $request->nama_tahun_ajaran,
            'status_aktif' => 0 
        ]);

        return redirect()->back()->with('success', 'Tahun Ajaran baru berhasil ditambahkan!');
    }

    public function setAktif($id)
    {
        // 1. Set semua menjadi 0 (Tidak Aktif)
        MasterTahunAjaran::where('status_aktif', 1)->update(['status_aktif' => 0]);

        // 2. Set data yang dipilih menjadi 1 (Aktif)
        $ta = MasterTahunAjaran::findOrFail($id);
        $ta->update(['status_aktif' => 1]);

        return redirect()->back()->with('success', 'Tahun Ajaran ' . $ta->nama_tahun_ajaran . ' sekarang aktif!');
    }
}