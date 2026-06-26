@extends('layouts.app')

@section('title', 'Master Matakuliah - My Polsa LMS')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Master Data Mata Kuliah</h2>
        <div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                [+] Tambah MatKul
            </button>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalImport">
                [↑] Import Excel
            </button>
        </div>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <table class="table table-bordered table-striped align-middle mt-3">
        <thead class="table-dark">
            <tr>
                <th>Kode MK</th>
                <th>Nama Mata Kuliah</th>
                <th class="text-center" style="width: 100px;">SKS</th>
                <th class="text-center">Semester</th>
                <th>Prodi</th>
                <th>Kurikulum</th>
                <th>Dosen Pengampu</th>
                <th class="text-center" style="width: 150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($matakuliahs as $mk)
            <tr>
                <td><span class="badge bg-dark">{{ $mk->id_matakuliah }}</span></td>
                <td>{{ $mk->nama_matakuliah }}</td>
                <td class="text-center fw-bold">{{ $mk->sks }} SKS</td>
                <td class="text-center fw-bold text-primary">Semester {{ $mk->semester_rekomendasi }}</td>
                <td><span class="badge bg-secondary">{{ $mk->id_prodi }}</span></td>
                <td><small>{{ $mk->kurikulum->nama_kurikulum ?? $mk->id_kurikulum }}</small></td>
                <td><span class="text-dark fw-semibold">👤 {{ $mk->dosen->nama_dosen ?? 'Belum Diatur' }}</span></td>
                <td class="text-center">
                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $mk->id_matakuliah }}">Edit</button>
                    <form action="{{ route('matakuliah.destroy', $mk->id_matakuliah) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus MK ini?')">Hapus</button>
                    </form>
                </td>
            </tr>

            <!-- MODAL EDIT MK -->
            <div class="modal fade" id="modalEdit{{ $mk->id_matakuliah }}" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-warning text-dark">
                            <h5 class="modal-title fw-bold">Edit Mata Kuliah Paket</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('matakuliah.update', $mk->id_matakuliah) }}" method="POST">
                            @csrf @method('PUT')
                            <div class="modal-body text-start">
                                <div class="mb-3">
                                    <label class="fw-bold small">Kode MK (Kunci)</label>
                                    <input type="text" class="form-control" value="{{ $mk->id_matakuliah }}" disabled>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold small">Nama Mata Kuliah</label>
                                    <input type="text" name="nama_matakuliah" class="form-control" value="{{ $mk->nama_matakuliah }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold small">Jumlah SKS</label>
                                    <input type="number" name="sks" class="form-control" value="{{ $mk->sks }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold small">Semester</label>
                                    <input type="number" name="semester_rekomendasi" class="form-control" min="1" max="8" value="{{ $mk->semester_rekomendasi }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold small">Prodi</label>
                                    <select name="id_prodi" class="form-select" required>
                                        @foreach($prodis as $p)
                                            <option value="{{ $p->id_prodi }}" {{ $mk->id_prodi == $p->id_prodi ? 'selected' : '' }}>{{ $p->id_prodi }} - {{ $p->nama_prodi }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold small">Kurikulum Basis</label>
                                    <select name="id_kurikulum" class="form-select" required>
                                        @foreach($kurikulums as $k)
                                            <option value="{{ $k->id_kurikulum }}" {{ $mk->id_kurikulum == $k->id_kurikulum ? 'selected' : '' }}>{{ $k->nama_kurikulum }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold small">Dosen Pengampu</label>
                                    <select name="id_dosen" class="form-select" required>
                                        @foreach($dosens as $dsn)
                                            <option value="{{ $dsn->id_dosen }}" {{ $mk->id_dosen == $dsn->id_dosen ? 'selected' : '' }}>{{ $dsn->nama_dosen }}</option>
                                        @endforeach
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
            </div>
            @empty
            <tr>
                <td colspan="8" class="text-center text-muted">Belum ada paket data mata kuliah. Silakan buat baru atau import excel.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- MODAL TAMBAH MK -->
    <div class="modal fade" id="modalTambah" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Tambah Mata Kuliah Manual</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('matakuliah.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="fw-bold small">Kode Mata Kuliah</label>
                            <input type="text" name="id_matakuliah" class="form-control" placeholder="Contoh: TI402" required>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold small">Nama Mata Kuliah</label>
                            <input type="text" name="nama_matakuliah" class="form-control" placeholder="Contoh: Pemrograman Framework" required>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold small">Jumlah SKS</label>
                            <input type="number" name="sks" class="form-control" value="3" required>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold small">Semester</label>
                            <input type="number" name="semester_rekomendasi" class="form-control" min="1" max="8" placeholder="Contoh: 4" required>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold small">Prodi</label>
                            <select name="id_prodi" class="form-select" required>
                                @foreach($prodis as $p)
                                    <option value="{{ $p->id_prodi }}">{{ $p->id_prodi }} - {{ $p->nama_prodi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold small">Kurikulum Basis</label>
                            <select name="id_kurikulum" class="form-select" required>
                                @foreach($kurikulums as $k)
                                    <option value="{{ $k->id_kurikulum }}">{{ $k->nama_kurikulum }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold small">Dosen Pengampu</label>
                            <select name="id_dosen" class="form-select" required>
                                <option value="" disabled selected>-- Pilih Dosen --</option>
                                @foreach($dosens as $dsn)
                                    <option value="{{ $dsn->id_dosen }}">{{ $dsn->nama_dosen }}</option>
                                @endforeach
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
    </div>

    <!-- JENDELA POP-UP (MODAL) IMPORT EXCEL -->
    <div class="modal fade" id="modalImport" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold">Import / Update Massal via Excel</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('matakuliah.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body text-start">
                        <div class="mb-3">
                            <label class="fw-bold small mb-2">Pilih File Excel (.xlsx, .xls, .csv)</label>
                            <input type="file" name="file_excel" class="form-control" required>
                        </div>
                        <div class="alert alert-info py-2 mb-0">
                            <small class="fw-bold d-block mb-1">Aturan Format Header Excel (Wajib Huruf Kecil):</small>
                            <code class="small text-dark">kode_mk | nama_mk | sks | semester | kode_prodi | kode_kurikulum | nidn_dosen</code>
                            <small class="text-muted d-block mt-1">*Aturan: Kode prodi, kurikulum, dan NIDN dosen wajib sudah terdaftar lebih dulu di sistem.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Proses Upload Excel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection