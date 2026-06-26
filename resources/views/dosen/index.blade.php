@extends('layouts.app')

@section('title', 'Master Dosen - My Polsa LMS')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Master Data Dosen</h2>
        <div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                [+] Tambah Dosen Manual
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
                <th>NIDN / ID</th>
                <th>Nama Lengkap Dosen</th>
                <th>Jabatan Sistem</th>
                <th>Status</th>
                <th class="text-center" style="width: 180px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dosens as $d)
            <tr>
                <td>{{ $d->id_dosen }}</td>
                <td>{{ $d->nama_dosen }}</td>
                <td>
                    @foreach($d->jabatans as $jab)
                        <span class="badge bg-info text-dark mb-1">
                            {{ $jab->nama_jabatan }} 
                            @if($jab->id_jabatan === 'KAPRODI' && $jab->pivot->id_prodi)
                                ({{ $jab->pivot->id_prodi }})
                            @endif
                        </span>
                    @endforeach
                </td>
                <td>
                    <span class="badge {{ $d->status_dosen == 'Aktif' ? 'bg-success' : 'bg-danger' }}">
                        {{ $d->status_dosen }}
                    </span>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $d->id_dosen }}">Edit</button>
                    <form action="{{ route('dosen.destroy', $d->id_dosen) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus dosen ini?')">Hapus</button>
                    </form>
                </td>
            </tr>

            <div class="modal fade" id="modalEdit{{ $d->id_dosen }}" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-warning text-dark">
                            <h5 class="modal-title fw-bold">Edit Data Dosen</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('dosen.update', $d->id_dosen) }}" method="POST">
                            @csrf @method('PUT')
                            <div class="modal-body text-start">
                                <div class="mb-3">
                                    <label class="fw-bold small">NIDN (Kunci)</label>
                                    <input type="text" class="form-control" value="{{ $d->id_dosen }}" disabled>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold small">Nama Lengkap & Gelar</label>
                                    <input type="text" name="nama_dosen" class="form-control" value="{{ $d->nama_dosen }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold small d-block mb-2">Jabatan Struktur (Bisa Pilih Lebih dari 1)</label>
                                    @foreach($jabatans as $j)
                                        @php 
                                            $is_checked = $d->jabatans->contains('id_jabatan', $j->id_jabatan);
                                            $pivot_data = $d->jabatans->where('id_jabatan', 'KAPRODI')->first();
                                            $current_prodi_kaprodi = $pivot_data ? $pivot_data->pivot->id_prodi : null;
                                        @endphp
                                        <div class="form-check form-check-inline mb-2">
                                            <input class="form-check-input check-jabatan-edit" type="checkbox" name="id_jabatans[]" value="{{ $j->id_jabatan }}" id="edit_jab_{{ $d->id_dosen }}_{{ $j->id_jabatan }}"
                                            {{ $is_checked ? 'checked' : '' }} onchange="toggleEditProdiDropdown('{{ $d->id_dosen }}')">
                                            <label class="form-check-label small" for="edit_jab_{{ $d->id_dosen }}_{{ $j->id_jabatan }}">{{ $j->nama_jabatan }}</label>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mb-3 {{ $d->jabatans->contains('id_jabatan', 'KAPRODI') ? '' : 'd-none' }}" id="divProdiKaprodiEdit{{ $d->id_dosen }}">
                                    <label class="fw-bold small text-warning">Target Pimpinan Program Studi (Khusus Kaprodi)</label>
                                    <select name="id_prodi_kaprodi" class="form-select border-warning">
                                        <option value="">-- Pilih Prodi Yang Dipimpin --</option>
                                        @foreach($prodis as $p)
                                            <option value="{{ $p->id_prodi }}" {{ ($current_prodi_kaprodi == $p->id_prodi) ? 'selected' : '' }}>{{ $p->id_prodi }} - {{ $p->nama_prodi }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="fw-bold small">Status Dosen</label>
                                    <select name="status_dosen" class="form-select" required>
                                        <option value="Aktif" {{ $d->status_dosen == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="Cuti" {{ $d->status_dosen == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                        <option value="Non-Aktif" {{ $d->status_dosen == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                                        <option value="Resign" {{ $d->status_dosen == 'Resign' ? 'selected' : '' }}>Resign</option>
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
                <td colspan="5" class="text-center text-muted">Belum ada data dosen. Silakan tambah atau import excel.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="modal fade" id="modalTambah" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Tambah Dosen Manual</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('dosen.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="fw-bold small">NIDN / Kode Dosen</label>
                            <input type="text" name="id_dosen" class="form-control" placeholder="Contoh: 062308xxxx" required>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold small">Nama Lengkap & Gelar</label>
                            <input type="text" name="nama_dosen" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold small d-block mb-2">Jabatan Struktur (Bisa Pilih Lebih dari 1)</label>
                            @foreach($jabatans as $j)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="id_jabatans[]" value="{{ $j->id_jabatan }}" id="add_jab_{{ $j->id_jabatan }}" onchange="toggleAddProdiDropdown()">
                                    <label class="form-check-label small" for="add_jab_{{ $j->id_jabatan }}">{{ $j->nama_jabatan }}</label>
                                </div>
                            @endforeach
                        </div>

                        <div class="mb-3 d-none" id="divProdiKaprodiAdd">
                            <label class="fw-bold small text-primary">Kaprodi di Program Studi Mana?</label>
                            <select name="id_prodi_kaprodi" class="form-select border-primary">
                                <option value="">-- Pilih Prodi Yang Dipimpin --</option>
                                @foreach($prodis as $p)
                                    <option value="{{ $p->id_prodi }}">{{ $p->id_prodi }} - {{ $p->nama_prodi }}</option>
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

    <div class="modal fade" id="modalImport" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-content modal-dialog">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold">Import / Update Massal via Excel</h5>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('dosen.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="fw-bold small mb-2">Pilih File Excel (.xlsx, .xls, .csv)</label>
                        <input type="file" name="file_excel" class="form-control" required>
                    </div>
                    <div class="alert alert-info py-2 mb-0">
                        <small class="fw-bold d-block mb-1">Aturan Format Header Excel:</small>
                        <code class="small text-dark">nidn | nama | kode_prodi | kode_jabatan | status</code>
                        <small class="text-muted d-block mt-1">*Pilihan kode_jabatan wajib diisi kode seeder: <b>DSN</b>, <b>KPD</b>, atau <b>BPM</b></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Proses Upload Excel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Fungsi pemicu untuk Modal Tambah Dosen Manual
        function toggleAddProdiDropdown() {
            var checkbox = document.getElementById('add_jab_KAPRODI');
            var divProdi = document.getElementById('divProdiKaprodiAdd');
            
            if (checkbox && checkbox.checked) {
                divProdi.classList.remove('d-none');
            } else if (divProdi) {
                divProdi.classList.add('d-none');
                divProdi.querySelector('select').value = "";
            }
        }

        // Fungsi pemicu dinamis untuk setiap baris Modal Edit Dosen
        function toggleEditProdiDropdown(dosenId) {
            var checkbox = document.getElementById('edit_jab_' + dosenId + '_KAPRODI');
            var divProdi = document.getElementById('divProdiKaprodiEdit' + dosenId);
            
            if (checkbox && checkbox.checked) {
                divProdi.classList.remove('d-none');
            } else if (divProdi) {
                divProdi.classList.add('d-none');
                divProdi.querySelector('select').value = "";
            }
        }
    </script>
@endsection