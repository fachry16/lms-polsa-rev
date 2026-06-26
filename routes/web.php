<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\MasterProdiController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\KurikulumController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\KrsGeneratorController;
use App\Http\Controllers\KrsDataController;
use App\Http\Controllers\KrsController;

Route::get('/', function () {
    return view('welcome');
});

// jabatan
Route::get('jabatan', [JabatanController::class, 'index'])->name('jabatan.index');
Route::post('jabatan', [JabatanController::class, 'store'])->name('jabatan.store');
Route::delete('jabatan/{id}', [JabatanController::class, 'destroy'])->name('jabatan.destroy');

// mahasiswa
Route::get('mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
Route::post('mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
Route::post('mahasiswa/import', [MahasiswaController::class, 'import'])->name('mahasiswa.import');
Route::patch('mahasiswa/{id}/update-status', [MahasiswaController::class, 'updateStatus'])->name('mahasiswa.update-status');
Route::delete('mahasiswa/{id}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
Route::put('mahasiswa/{id}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');

// dosen
Route::get('dosen', [DosenController::class, 'index'])->name('dosen.index');
Route::post('dosen', [DosenController::class, 'store'])->name('dosen.store');
Route::post('dosen/import', [DosenController::class, 'import'])->name('dosen.import');
Route::put('dosen/{id}', [DosenController::class, 'update'])->name('dosen.update');
Route::delete('dosen/{id}', [DosenController::class, 'destroy'])->name('dosen.destroy');

// Route Jaringan Master Matakuliah
Route::get('matakuliah', [MatakuliahController::class, 'index'])->name('matakuliah.index');
Route::post('matakuliah', [MatakuliahController::class, 'store'])->name('matakuliah.store');
Route::put('matakuliah/{id}', [MatakuliahController::class, 'update'])->name('matakuliah.update');
Route::delete('matakuliah/{id}', [MatakuliahController::class, 'destroy'])->name('matakuliah.destroy');
Route::post('matakuliah/import', [MatakuliahController::class, 'import'])->name('matakuliah.import');

// kurikulum
Route::resource('kurikulum', KurikulumController::class)->only(['index', 'store', 'destroy']);

// tahun ajaran
Route::get('tahun-ajaran', [TahunAjaranController::class, 'index'])->name('tahun_ajaran.index');
Route::post('tahun-ajaran', [TahunAjaranController::class, 'store'])->name('tahun_ajaran.store');
Route::patch('tahun-ajaran/{id}/aktif', [TahunAjaranController::class, 'setAktif'])->name('tahun_ajaran.aktif');

// prodi
Route::resource('master-prodi', MasterProdiController::class);

// ==================== SISTEM MANAJEMEN KRS TERPADU (REVISI) ====================
Route::get('krs-data', [KrsController::class, 'index'])->name('krs.index');
Route::post('krs-data', [KrsController::class, 'store'])->name('krs.store');
Route::put('krs-data/{id}', [KrsController::class, 'update'])->name('krs.update');
Route::delete('krs-data/{id}', [KrsController::class, 'destroy'])->name('krs.destroy');

// Route Kelola Anggota Kelas Kuliah
Route::get('krs-data/{id}/kelola', [KrsController::class, 'kelolaMahasiswa'])->name('krs.kelola');
Route::post('krs-data/{id}/tambah-mhs', [KrsController::class, 'tambahMahasiswa'])->name('krs.tambah_mhs');
Route::delete('krs-data/detail/{id_detail}', [KrsController::class, 'hapusMahasiswa'])->name('krs.hapus_mhs');