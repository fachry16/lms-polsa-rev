<?php

namespace App\Http\Controllers;

use App\Models\MasterMahasiswa;
use App\Models\MasterProdi;
use App\Models\MasterTahunAjaran; // ✔ FIX: Menggunakan nama model yang benar
use App\Imports\MahasiswaImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = MasterMahasiswa::all();
        $prodis = MasterProdi::all(); 
        return view('mahasiswa.index', compact('mahasiswas', 'prodis'));
    }

    public function import(Request $request) 
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:2048'
        ]);

        try {
            Excel::import(new MahasiswaImport, $request->file('file_excel'));
            return redirect()->back()->with('success', 'Data Mahasiswa berhasil diproses (Insert/Update)!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal import! Pastikan Kode Prodi di Excel sudah terdaftar.');
        }
    }

    // 1. Fungsi STORE (Tambah Data Manual)
    public function store(Request $request)
    {
        // ✔ FIX: Menembak model MasterTahunAjaran dan kolom status_aktif
        $tahunAjaranAktif = MasterTahunAjaran::where('status_aktif', 'Aktif')
            ->orWhere('status_aktif', 1)
            ->first();

        if (!$tahunAjaranAktif) {
            return redirect()->back()->with('error', 'Gagal menambahkan data. Tahun Ajaran aktif belum diatur.');
        }

        // Ekstraksi 4 digit angka tahun pertama
        preg_match('/\d{4}/', $tahunAjaranAktif->nama_tahun_ajaran, $matches);
        $tahunDasar = isset($matches[0]) ? (int)$matches[0] : (int)date('Y');

        $request->validate([
            'nim'            => 'required|unique:master_mahasiswas,nim',
            'nama_mahasiswa' => 'required',
            'id_prodi'       => 'required',
            'angkatan'       => 'required|numeric',
            'kelas'          => 'required', 
        ]);

        // Proteksi logika tahun angkatan
        if ((int)$request->angkatan > $tahunDasar) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal Simpan! Tahun ajaran aktif saat ini masih periode ' . $tahunAjaranAktif->nama_tahun_ajaran . '. Anda belum bisa menambahkan mahasiswa angkatan ' . $request->angkatan);
        }
        
        MasterMahasiswa::create([
            'nim'              => $request->nim,
            'nama_mahasiswa'   => $request->nama_mahasiswa,
            'id_prodi'         => $request->id_prodi,
            'angkatan'         => $request->angkatan,
            'kelas'            => $request->kelas,
            'status_mahasiswa' => 'Aktif',
        ]);

        return redirect()->back()->with('success', 'Data Mahasiswa Berhasil Ditambahkan!');
    }

    // 2. Fungsi UPDATE (Edit Data)
    public function update(Request $request, $id)
    {
        $mahasiswa = MasterMahasiswa::where('nim', $id)->firstOrFail();
        
        // ✔ FIX: Menembak model MasterTahunAjaran dan kolom status_aktif
        $tahunAjaranAktif = MasterTahunAjaran::where('status_aktif', 'Aktif')
            ->orWhere('status_aktif', 1)
            ->first();
        
        $request->validate([
            'nama_mahasiswa' => 'required|string|max:150',
            'id_prodi'       => 'required',
            'angkatan'       => 'required|numeric',
            'kelas'          => 'required|string|max:10',
        ]);

        if ($tahunAjaranAktif) {
            preg_match('/\d{4}/', $tahunAjaranAktif->nama_tahun_ajaran, $matches);
            $tahunDasar = isset($matches[0]) ? (int)$matches[0] : (int)date('Y');

            // Proteksi agar tidak bisa melompatkan angkatan ke 2026 saat edit
            if ((int)$request->angkatan > $tahunDasar) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Gagal Memperbarui! Tahun ajaran aktif saat ini masih periode ' . $tahunAjaranAktif->nama_tahun_ajaran . '. Anda tidak diperbolehkan mengubah angkatan mahasiswa ke tahun ' . $request->angkatan);
            }
        }

        $mahasiswa->update([
            'nama_mahasiswa' => $request->nama_mahasiswa,
            'id_prodi'       => $request->id_prodi,
            'angkatan'       => $request->angkatan,
            'kelas'          => $request->kelas,
        ]);

        return redirect()->back()->with('success', 'Data Mahasiswa ' . $mahasiswa->nama_mahasiswa . ' Berhasil Diperbarui!');
    }

    // 3. Fungsi UPDATE STATUS
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_mahasiswa' => 'required',
        ]);

        $mahasiswa = MasterMahasiswa::where('nim', $id)->firstOrFail();
        $mahasiswa->status_mahasiswa = $request->status_mahasiswa;
        $mahasiswa->save();
        
        return redirect()->back()->with('success', 'Status Mahasiswa ' . $mahasiswa->nama_mahasiswa . ' Berhasil Diperbarui!');
    }

    // 4. Fungsi DESTROY (Hapus)
    public function destroy($id)
    {
        $mahasiswa = MasterMahasiswa::where('nim', $id)->firstOrFail();
        $mahasiswa->delete();
        
        return redirect()->back()->with('success', 'Data Mahasiswa Berhasil Dihapus!');
    }
}