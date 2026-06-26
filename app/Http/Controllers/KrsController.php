<?php

namespace App\Http\Controllers;

use App\Models\TransaksiKrs;
use App\Models\DetailKrsMahasiswa;
use App\Models\MasterProdi;
use App\Models\MasterMatakuliah;
use App\Models\MasterDosen;
use App\Models\MasterTahunAjaran;
use App\Models\MasterMahasiswa;
use Illuminate\Http\Request;

class KrsController extends Controller
{
    public function index()
    {
        $kelasKrs = TransaksiKrs::with(['prodi', 'matakuliah', 'dosen', 'tahunAjaran'])
                                ->withCount('details')
                                ->get();

        $prodis = MasterProdi::all();
        $matakuliahs = MasterMatakuliah::all();
        $dosens = MasterDosen::all();
        $tahunAjarans = MasterTahunAjaran::all();

        return view('krs_data.index', compact('kelasKrs', 'prodis', 'matakuliahs', 'dosens', 'tahunAjarans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_tahun_ajaran' => 'required',
            'id_prodi'        => 'required',
            'angkatan'        => 'required', 
            'id_matakuliah'   => 'required',
            'id_dosen'        => 'nullable',
            'kelas'           => 'required',
        ]);

        $matkul = MasterMatakuliah::where('id_matakuliah', $request->id_matakuliah)->first();
        $semesterBerjalan = $matkul->semester_rekomendasi ?? 1;

        // 1. Buat baris induk Kelas KRS (Pasti Terbuat)
        $newKrs = TransaksiKrs::create([
            'id_tahun_ajaran'   => $request->id_tahun_ajaran,
            'id_prodi'          => $request->id_prodi,
            'id_matakuliah'     => $request->id_matakuliah,
            'id_dosen'          => $request->id_dosen,
            'semester_berjalan' => $semesterBerjalan,
            'kelas'             => $request->kelas
        ]);

        // 2. Ambil daftar mahasiswa yang cocok
        $mahasiswas = MasterMahasiswa::where('id_prodi', $request->id_prodi)
                                     ->where('angkatan', $request->angkatan)
                                     ->where('kelas', $request->kelas)
                                     ->get();

        // 3. Masukkan massal jika data mahasiswa ditemukan
        if ($mahasiswas->count() > 0) {
            foreach ($mahasiswas as $mhs) {
                DetailKrsMahasiswa::create([
                    'id_krs' => $newKrs->id_krs,
                    'nim'    => $mhs->nim
                ]);
            }
            $pesan = 'Kelas berhasil dibuka dan ' . $mahasiswas->count() . ' mahasiswa otomatis masuk rombel!';
        } else {
            $pesan = 'Kelas berhasil dibuka! (Catatan: Belum ada mahasiswa ter-plotting karena tidak ada mahasiswa angkatan ' . $request->angkatan . ' di Kelas ' . $request->kelas . ')';
        }

        return redirect()->back()->with('success', $pesan);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_tahun_ajaran' => 'required',
            'id_prodi'        => 'required',
            'id_matakuliah'   => 'required',
            'kelas'           => 'required',
        ]);

        $kelas = TransaksiKrs::findOrFail($id);
        $matkul = MasterMatakuliah::where('id_matakuliah', $request->id_matakuliah)->first();
        $semesterBerjalan = $matkul->semester_rekomendasi ?? 1;

        $kelas->update([
            'id_tahun_ajaran'   => $request->id_tahun_ajaran,
            'id_prodi'          => $request->id_prodi,
            'id_matakuliah'     => $request->id_matakuliah,
            'id_dosen'          => $request->id_dosen,
            'semester_berjalan' => $semesterBerjalan,
            'kelas'             => $request->kelas
        ]);

        return redirect()->back()->with('success', 'Data Kelas KRS Berhasil Diperbarui!');
    }

    public function destroy($id)
    {
        $kelas = TransaksiKrs::findOrFail($id);
        $kelas->delete(); 
        return redirect()->back()->with('success', 'Kelas KRS Berhasil Dihapus dari Sistem!');
    }

    public function kelolaMahasiswa($id)
    {
        $kelas = TransaksiKrs::with(['matakuliah', 'dosen', 'details.mahasiswa'])->findOrFail($id);
        $mahasiswaPilihan = MasterMahasiswa::where('id_prodi', $kelas->id_prodi)
            ->whereDoesntHave('details', function($q) use ($id) {
                $q->where('id_krs', $id);
            })->get();

        return view('krs.kelola_mahasiswa', compact('kelas', 'mahasiswaPilihan'));
    }

    public function tambahMahasiswa(Request $request, $id)
    {
        $request->validate(['nim' => 'required']);
        DetailKrsMahasiswa::firstOrCreate(['id_krs' => $id, 'nim' => $request->nim]);
        return redirect()->back()->with('success', 'Mahasiswa berhasil dimasukkan ke dalam kelas!');
    }

    public function hapusMahasiswa($id_detail)
    {
        $detail = DetailKrsMahasiswa::findOrFail($id_detail);
        $detail->delete();
        return redirect()->back()->with('success', 'Mahasiswa berhasil dikeluarkan dari kelas!');
    }
}