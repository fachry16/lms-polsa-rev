@extends('layouts.app')

@section('title', 'Master Prodi')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Master Data Program Studi</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            [+] Tambah Prodi Manual
        </button>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <table class="table table-bordered table-striped align-middle mt-3">
        <thead class="table-dark">
            <tr>
                <th>Kode Prodi</th>
                <th>Nama Program Studi</th>
                <th>Jenjang</th>
                <th class="text-center" style="width: 180px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prodis as $p)
            <tr>
                <td><span class="badge bg-secondary">{{ $p->id_prodi }}</span></td>
                <td>{{ $p->nama_prodi }}</td>
                <td>{{ $p->jenjang }}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $p->id_prodi }}">Edit</button>
                    <form action="{{ route('master-prodi.destroy', $p->id_prodi) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus prodi ini?')">Hapus</button>
                    </form>
                </td>
            </tr>

            <div class="modal fade" id="modalEdit{{ $p->id_prodi }}" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                <div class="modal-content modal-dialog">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title fw-bold">Edit Data Program Studi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('master-prodi.update', $p->id_prodi) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="modal-body text-start">
                            <div class="mb-3">
                                <label class="fw-bold small">Kode Prodi</label>
                                <input type="text" class="form-control" value="{{ $p->id_prodi }}" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold small">Nama Program Studi</label>
                                <input type="text" name="nama_prodi" class="form-control" value="{{ $p->nama_prodi }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold small">Jenjang</label>
                                <select name="jenjang" class="form-select" required>
                                    <option value="D3" {{ $p->jenjang == 'D3' ? 'selected' : '' }}>D3</option>
                                    <option value="S1" {{ $p->jenjang == 'S1' ? 'selected' : '' }}>S1</option>
                                    <option value="S1-Vokasi" {{ $p->jenjang == 'S1-Vokasi' ? 'selected' : '' }}>S1-Vokasi</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
            @endforeach
        </tbody>
    </table>

    <div class="modal fade" id="modalTambah" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-content modal-dialog">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">Tambah Prodi Manual</h5>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('master-prodi.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="fw-bold small">Kode Prodi</label>
                        <input type="text" name="id_prodi" class="form-control" placeholder="Contoh: TI, BD, AK" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small">Nama Program Studi</label>
                        <input type="text" name="nama_prodi" class="form-control" placeholder="Contoh: Bisnis Digital" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small">Jenjang</label>
                        <select name="jenjang" class="form-select" required>
                            <option value="D3">D3</option>
                            <option value="S1">S1</option>
                            <option value="S1-Vokasi">S1-Vokasi</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
@endsection