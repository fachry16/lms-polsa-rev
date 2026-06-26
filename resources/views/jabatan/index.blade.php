@extends('layouts.app')

@section('title', 'Master Jabatan - My Polsa LMS')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Master Data Jabatan Dosen</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahJabatan">
            [+] Tambah Jabatan Baru
        </button>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <div class="card shadow-sm border-0 col-md-8">
        <div class="card-body p-0">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 150px;">Kode Jabatan</th>
                        <th>Nama Jabatan Struktural / Fungsional</th>
                        <th class="text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jabatans as $jb)
                    <tr>
                        <td><span class="badge bg-dark px-3 py-2">{{ $jb->id_jabatan }}</span></td>
                        <td class="fw-semibold text-secondary">{{ $jb->nama_jabatan }}</td>
                        <td class="text-center">
                            <form action="{{ route('jabatan.destroy', $jb->id_jabatan) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus jabatan ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-3">Data jabatan masih kosong. Silakan tambah data baru untuk keperluan simulasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalTambahJabatan" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Tambah Jabatan Baru</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('jabatan.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="fw-bold small">Kode Jabatan (Singkatan Kapital)</label>
                            <input type="text" name="id_jabatan" class="form-control" placeholder="Contoh: DSN atau KAPRODI" required>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold small">Nama Jabatan</label>
                            <input type="text" name="nama_jabatan" class="form-control" placeholder="Contoh: Dosen Pengampu / Ketua Program Studi" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Jabatan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection