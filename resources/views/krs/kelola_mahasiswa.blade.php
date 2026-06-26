@extends('layouts.app')

@section('title', 'Kelola Peserta Kelas Kuliah')

@section('content')
    <div class="mb-3">
        <a href="{{ route('krs.index') }}" class="btn btn-secondary btn-sm"><- Kembali ke Pusat Kelas</a>
    </div>

    @if(session('success')) <div class="alert alert-success fw-bold py-2">{{ session('success') }}</div> @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white fw-bold">
                    👥 Anggota Resmi Kelas: {{ $kelas->matakuliah->nama_matakuliah }} (Kelas {{ $kelas->kelas }})
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-light text-center small fw-bold">
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th style="width: 150px;">NIM</th>
                                <th>Nama Lengkap Mahasiswa</th>
                                <th style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kelas->details as $idx => $d)
                            <tr>
                                <td class="text-center">{{ $idx + 1 }}</td>
                                <td class="fw-bold text-primary text-center">{{ $d->nim }}</td>
                                <td class="fw-semibold text-secondary">{{ $d->mahasiswa->nama_mahasiswa ?? 'N/A' }}</td>
                                <td class="text-center">
                                    <form action="{{ route('krs.hapus_mhs', $d->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm py-0 px-2" onclick="return confirm('Keluarkan mahasiswa dari kelas?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada mahasiswa yang dimasukkan ke kelas rombel ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-header bg-primary text-white fw-bold">📌 Tambah Peserta Manual</div>
                <div class="card-body">
                    <form action="{{ route('krs.tambah_mhs', $kelas->id_krs) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="fw-bold small mb-1">Pilih Mahasiswa Prodi {{ $kelas->id_prodi }}</label>
                            <select name="nim" class="form-select" required>
                                <option value="">-- Pilih Mahasiswa --</option>
                                @foreach($mahasiswaPilihan as $m)
                                    <option value="{{ $m->nim }}">{{ $m->nim }} - {{ $m->nama_mahasiswa }} (Akt {{ $m->angkatan }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success fw-bold">[+] Masukkan ke Kelas</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection