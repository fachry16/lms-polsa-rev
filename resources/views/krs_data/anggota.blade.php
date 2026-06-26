@extends('layouts.app')

@section('title', 'Daftar Mahasiswa Kelas')

@section('content')
    <div class="mb-3">
        <a href="{{ route('krs_data.index') }}" class="btn btn-secondary btn-sm"><- Kembali ke Daftar Kelas</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-info text-white fw-bold">
            👥 Anggota Kelas: {{ $kelas->matakuliah->nama_matakuliah }} (Prodi {{ $kelas->id_prodi }})
        </div>
        <div class="card-body">
            <div class="row mb-3 small">
                <div class="col-md-6">
                    <strong>Dosen Pengampu:</strong> {{ $kelas->dosen->nama_dosen ?? 'Belum Ditentukan' }}<br>
                    <strong>Tahun Ajaran:</strong> {{ $kelas->tahunAjaran->nama_tahun_ajaran ?? $kelas->id_tahun_ajaran }}
                </div>
            </div>

            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 60px;" class="text-center">No</th>
                        <th style="width: 200px;">NIM</th>
                        <th>Nama Lengkap Mahasiswa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kelas->details as $index => $det)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="fw-bold text-primary">{{ $det->nim }}</td>
                        <td class="fw-semibold text-secondary">{{ $det->mahasiswa->nama_mahasiswa ?? 'Data Hilang' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Belum ada mahasiswa yang tergabung di kelas kuliah ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection