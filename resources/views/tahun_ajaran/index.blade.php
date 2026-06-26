@extends('layouts.app')

@section('title', 'Master Tahun Ajaran - My Polsa LMS')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Master Data Tahun Ajaran</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahTA">
            [+] Tambah Tahun Ajaran Baru
        </button>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 150px;">Kode TA</th>
                        <th>Nama Tahun Ajaran</th>
                        <th class="text-center" style="width: 180px;">Status Sistem</th>
                        <th class="text-center" style="width: 200px;">Aksi Aktivasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tahunAjarans as $ta)
                    <tr>
                        <td class="fw-bold text-secondary">{{ $ta->id_tahun_ajaran }}</td>
                        <td class="fw-semibold">{{ $ta->nama_tahun_ajaran }}</td>
                        <td class="text-center">
                            @if($ta->status_aktif == 1 || $ta->status_aktif == '1')
                                <span class="badge bg-success px-3 py-2">✓ SEDANG AKTIF</span>
                            @else
                                <span class="badge bg-secondary px-3 py-2">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($ta->status_aktif == 0 || $ta->status_aktif == '0')
                                <form action="{{ route('tahun_ajaran.aktif', $ta->id_tahun_ajaran) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-outline-success btn-sm fw-bold" onclick="return confirm('Ganti sistem aktif ke {{ $ta->nama_tahun_ajaran }}?')">
                                        [ Ganti Jadi Aktif ]
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-success btn-sm fw-bold" disabled>✓ Sistem Terkunci</button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalTambahTA" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Tambah Tahun Ajaran Baru</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('tahun_ajaran.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="fw-bold small">Kode Tahun Ajaran (Primary Key)</label>
                            <input type="text" name="id_tahun_ajaran" class="form-control" placeholder="Contoh: 20261 (Ganjil) atau 20262 (Genap)" required>
                            <small class="text-muted">*Format standar kampus: [Tahun][Kode Semester]</small>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold small">Nama Tahun Ajaran</label>
                            <input type="text" name="nama_tahun_ajaran" class="form-control" placeholder="Contoh: 2026/2027 Ganjil" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Tahun Ajaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection