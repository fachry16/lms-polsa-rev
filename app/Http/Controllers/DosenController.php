<?php

namespace App\Http\Controllers;

use App\Models\MasterDosen;
use App\Models\MasterProdi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DosenController extends Controller
{
    public function index()
    {
        // Gunakan with('jabatans') biar query-nya cepat (Eager Loading)
        $dosens = MasterDosen::with('jabatans')->get();
        $prodis = MasterProdi::all();
        $jabatans = DB::table('master_jabatans')->get(); 

        return view('dosen.index', compact('dosens', 'prodis', 'jabatans'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Inputan Form (id_prodi asal sudah bersih)
        $request->validate([
            'id_dosen' => 'required|unique:master_dosens,id_dosen|max:30',
            'nama_dosen' => 'required|max:150',
        ]);

        // 2. Simpan Data Dosen Baru ke Tabel master_dosens
        $dosen = MasterDosen::create([
            'id_dosen' => $request->id_dosen,
            'nama_dosen' => $request->nama_dosen,
            'status_dosen' => 'Aktif', // Default awal aktif
        ]);

        // 3. Kaitkan Jabatan dan Wilayah Prodi ke Tabel Pivot
        if ($request->has('id_jabatans')) {
            foreach ($request->id_jabatans as $jabatan) {
                // Jika jabatannya KAPRODI, ambil id_prodi_kaprodi dari form. Kalau jabatan lain, set NULL.
                $idProdiPivot = ($jabatan === 'KAPRODI') ? $request->id_prodi_kaprodi : null;

                // ✔ PERBAIKAN: Masukkan variabel array pivot agar id_prodi ikut tersimpan di database
                $dosen->jabatans()->attach($jabatan, [
                    'id_prodi' => $idProdiPivot
                ]);
            }
        }

        return redirect()->back()->with('success', 'Data Dosen dan Otoritas Wilayah Jabatan Berhasil Disimpan!');
    }

    public function update(Request $request, $id)
    {
        // 1. Validasi Inputan Form Edit
        $request->validate([
            'nama_dosen' => 'required|max:150',
            'status_dosen' => 'required',
        ]);

        // 2. Cari Data Dosen yang Dimaksud
        $dosen = MasterDosen::findOrFail($id);

        // 3. Update Data Master Dosen
        $dosen->update([
            'nama_dosen' => $request->nama_dosen,
            'status_dosen' => $request->status_dosen,
        ]);

        // 4. Sinkronisasi Ulang Data Jabatan di Tabel Pivot (Metode Sync)
        $syncData = [];
        if ($request->has('id_jabatans')) {
            foreach ($request->id_jabatans as $jabatan) {
                $idProdiPivot = ($jabatan === 'KAPRODI') ? $request->id_prodi_kaprodi : null;
                
                // Format array khusus untuk sync database many-to-many di Laravel
                $syncData[$jabatan] = ['id_prodi' => $idProdiPivot];
            }
        }

        // Perintah sync otomatis menghapus jabatan lama yang tidak dicentang,
        // dan memperbarui/menambah jabatan baru yang dicentang.
        $dosen->jabatans()->sync($syncData);

        return redirect()->back()->with('success', 'Perubahan Data Dosen Berhasil Diperbarui!');
    }

    public function destroy($id)
    {
        $dosen = MasterDosen::findOrFail($id);
        $dosen->jabatans()->detach(); // Putus semua relasi jabatan di pivot dulu
        $dosen->delete();
        return redirect()->back()->with('success', 'Data dosen berhasil dihapus!');
    }
}