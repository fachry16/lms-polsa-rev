<?php

namespace App\Http\Controllers;

use App\Models\MasterMahasiswa;
use App\Models\MasterMatakuliah;
use App\Models\MasterDosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil data dosen yang sedang login (Menggunakan Auth bawaan Laravel)
        // Kita asumsikan user yang login terikat dengan data dosennya
        $user = Auth::user(); 
        
        // Ambil data masternya berdasarkan kode dosen/NIDN yang disimpan di tabel users
        $dosenAktif = MasterDosen::where('id_dosen', $user->id_dosen)->first();

        // Jika tidak ditemukan data dosennya (misal login sebagai Admin Utama/BAAK)
        if (!$dosenAktif) {
            $mahasiswas = MasterMahasiswa::all();
            $matakuliahs = MasterMatakuliah::all();
            $statusAkses = "Akses Full Admin / BAAK (Melihat Semua Prodi)";
            
            return view('dashboard.monitoring', compact('mahasiswas', 'matakuliahs', 'statusAkses'));
        }

        // 2. JALANKAN LOGIKA LANGKAH 3 (Deteksi Hak Wilayah Pimpinan)
        $prodiKaprodi = $dosenAktif->prodiYangDibawahi(); // Fungsi pintar yang kita buat di Model Dosen kemarin

        if ($prodiKaprodi) {
            // JIKA DIA SEORANG KAPRODI: Kunci data! Hanya mengambil mahasiswa & matkul di prodinya sendiri
            $mahasiswas = MasterMahasiswa::where('id_prodi', $prodiKaprodi)->get();
            $matakuliahs = MasterMatakuliah::where('id_prodi', $prodiKaprodi)->get();
            $statusAkses = "Akses Terkunci Sebagai Kaprodi " . $prodiKaprodi;
        } else {
            // JIKA DOSEN PENGAMPU BIASA: Berikan akses umum atau sesuaikan dengan matkul yang dia ajar saja
            $mahasiswas = MasterMahasiswa::all();
            $matakuliahs = MasterMatakuliah::where('id_dosen', $dosenAktif->id_dosen)->get();
            $statusAkses = "Akses Dosen Pengampu Biasa";
        }

        // Kirim hasil saringan data ke halaman view dashboard monitoring dosen
        return view('dashboard.monitoring', compact('mahasiswas', 'matakuliahs', 'statusAkses'));
    }
}