@extends('layouts.app')

@section('title', 'Sistem Manajemen KRS - My Polsa')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Pusat Kendali Kelas Kuliah (KRS)</h2>
            <p class="text-muted mb-0">Manajemen tunggal pembukaan mata kuliah, pembagian kelas, pengampu dosen, dan plotting mahasiswa.</p>
        </div>
        <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalSetKrs">
            ⚡ Set KRS (Buka Kelas Baru)
        </button>
    </div>

    @if(session('success')) <div class="alert alert-success fw-bold">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger fw-bold">{{ session('error') }}</div> @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th>Tahun Akademik</th>
                        <th>Prodi</th>
                        <th>Mata Kuliah</th>
                        <th>Dosen Pengampu</th>
                        <th class="text-center">Kelas</th>
                        <th class="text-center">Jumlah Mhs</th>
                        <th class="text-center" style="width: 280px;">Aksi Manajemen</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kelasKrs as $index => $k)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td><span class="badge bg-dark px-2 py-1">{{ $k->tahunAjaran->nama_tahun_ajaran ?? $k->id_tahun_ajaran }}</span></td>
                        <td class="fw-bold text-secondary">{{ $k->id_prodi }}</td>
                        <td>
                            <strong class="text-primary">{{ $k->matakuliah->nama_matakuliah ?? '' }}</strong>
                            <small class="text-muted d-block">Kode: {{ $k->id_matakuliah }} | Sem: {{ $k->semester_berjalan }}</small>
                        </td>
                        <td class="fw-semibold">👤 {{ $k->dosen->nama_dosen ?? 'Belum Diatur' }}</td>
                        <td class="text-center"><span class="badge bg-secondary px-3">{{ $k->kelas }}</span></td>
                        <td class="text-center fw-bold text-success">{{ $k->details_count }} Mhs</td>
                        <td class="text-center">
                            <a href="{{ route('krs.kelola', $k->id_krs) }}" class="btn btn-sm btn-info text-white fw-bold">
                                👥 Kelola Mahasiswa
                            </a>
                            <button type="button" class="btn btn-warning btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $k->id_krs }}">
                                Edit
                            </button>
                            <form action="{{ route('krs.destroy', $k->id_krs) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kelas kuliah ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalEdit{{ $k->id_krs }}" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content text-start">
                                <div class="modal-header bg-warning text-dark"><h5 class="modal-title fw-bold">Edit Kelas Kuliah</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <form action="{{ route('krs.update', $k->id_krs) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="fw-bold small">Tahun Akademik</label>
                                            <select name="id_tahun_ajaran" class="form-select" required>
                                                @foreach($tahunAjarans as $ta) <option value="{{ $ta->id_tahun_ajaran }}" {{ $k->id_tahun_ajaran == $ta->id_tahun_ajaran ? 'selected' : '' }}>{{ $ta->nama_tahun_ajaran }}</option> @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="fw-bold small">Program Studi</label>
                                            <select name="id_prodi" class="form-select" required>
                                                @foreach($prodis as $pr) <option value="{{ $pr->id_prodi }}" {{ $k->id_prodi == $pr->id_prodi ? 'selected' : '' }}>{{ $pr->nama_prodi }}</option> @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="fw-bold small">Mata Kuliah</label>
                                            <select name="id_matakuliah" class="form-select" required>
                                                @foreach($matakuliahs as $mk) <option value="{{ $mk->id_matakuliah }}" {{ $k->id_matakuliah == $mk->id_matakuliah ? 'selected' : '' }}>{{ $mk->nama_matakuliah }}</option> @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="fw-bold small">Dosen Pengampu</label>
                                            <select name="id_dosen" class="form-select">
                                                <option value="">-- Belum Ditentukan --</option>
                                                @foreach($dosens as $ds) <option value="{{ $ds->id_dosen }}" {{ $k->id_dosen == $ds->id_dosen ? 'selected' : '' }}>{{ $ds->nama_dosen }}</option> @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="fw-bold small">Kelas (Rombel)</label>
                                            <input type="text" name="kelas" class="form-control" value="{{ $k->kelas }}" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-warning fw-bold">Simpan Perubahan</button></div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data kelas dibuka. Klik tombol "Set KRS" di atas untuk memulai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalSetKrs" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">⚡ Formulir Set KRS Paket</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('krs.store') }}" method="POST">
                    @csrf
                    <div class="modal-body text-start">
                        <div class="mb-3">
                            <label class="fw-bold small">1. Pilih Tahun Ajaran / Akademik Aktif</label>
                            <select name="id_tahun_ajaran" class="form-select" required>
                                <option value="">-- Pilih Tahun Akademik --</option>
                                @foreach($tahunAjarans as $ta) <option value="{{ $ta->id_tahun_ajaran }}">{{ $ta->nama_tahun_ajaran }}</option> @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold small">2. Pilih Program Studi</label>
                            <select name="id_prodi" class="form-select" required>
                                <option value="">-- Pilih Program Studi --</option>
                                @foreach($prodis as $pr) <option value="{{ $pr->id_prodi }}">{{ $pr->id_prodi }} - {{ $pr->nama_prodi }}</option> @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold small">3. Target Angkatan Mahasiswa</label>
                            <select name="angkatan" class="form-select" required>
                                <option value="">-- Pilih Tahun Angkatan --</option>
                                @for($year = date('Y'); $year >= date('Y')-3; $year--)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold small">4. Pilih Mata Kuliah</label>
                            <select name="id_matakuliah" class="form-select" required>
                                <option value="">-- Pilih Mata Kuliah --</option>
                                @foreach($matakuliahs as $mk) 
                                    <option value="{{ $mk->id_matakuliah }}">{{ $mk->id_matakuliah }} - {{ $mk->nama_matakuliah }} (Semester Paket: {{ $mk->semester_rekomendasi ?? 1 }})</option> 
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold small">5. Pilih Dosen Pengampu</label>
                            <select name="id_dosen" class="form-select">
                                <option value="">-- Pilih Dosen Pengampu --</option>
                                @foreach($dosens as $ds) <option value="{{ $ds->id_dosen }}">{{ $ds->nama_dosen }}</option> @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold small">6. Tentukan Rombel Kelas</label>
                            <select name="kelas" class="form-select" required>
                                <option value="A">Kelas A (Pagi)</option>
                                <option value="B">Kelas B (Sore)</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary fw-bold">🚀 Buka Kelas & Plotting Otomatis</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection