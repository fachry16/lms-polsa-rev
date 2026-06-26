@extends('layouts.app')
@section('title', 'Master Kurikulum')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Master Data Kurikulum</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">[+] Tambah Kurikulum</button>
    </div>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>Kode Kurikulum</th>
                <th>Nama Kurikulum</th>
                <th>Basis Prodi</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kurikulums as $k)
            <tr>
                <td><span class="badge bg-dark">{{ $k->id_kurikulum }}</span></td>
                <td>{{ $k->nama_kurikulum }}</td>
                <td><span class="badge bg-secondary">{{ $k->id_prodi }}</span></td>
                <td class="text-center">
                    <form action="{{ route('kurikulum.destroy', $k->id_kurikulum) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kurikulum ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center text-muted">Belum ada data kurikulum.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="modal fade" id="modalTambah" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog"><div class="modal-content">
            <div class="modal-header bg-primary text-white"><h5 class="modal-title fw-bold">Tambah Kurikulum</h5></div>
            <form action="{{ route('kurikulum.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3"><label class="fw-bold small">Kode Kurikulum</label><input type="text" name="id_kurikulum" class="form-control" placeholder="Contoh: K25" required></div>
                    <div class="mb-3"><label class="fw-bold small">Nama Kurikulum</label><input type="text" name="nama_kurikulum" class="form-control" placeholder="Contoh: Kurikulum 2025" required></div>
                    <div class="mb-3">
                        <label class="fw-bold small">Prodi</label>
                        <select name="id_prodi" class="form-select" required>
                            @foreach($prodis as $p) <option value="{{ $p->id_prodi }}">{{ $p->id_prodi }} - {{ $p->nama_prodi }}</option> @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
            </form>
        </div></div>
    </div>
@endsection