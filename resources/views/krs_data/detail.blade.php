@extends('layouts.app')

@section('title', 'Lembar KRS Mahasiswa')

@section('content')
    <div class="mb-3">
        <a href="{{ route('krs_data.index') }}" class="btn btn-secondary btn-sm"><- Kembali</a>
    </div>

    <div class="card shadow-sm border-0 p-4 bg-white">
        <div class="text-center border-bottom pb-3 mb-4">
            <h4 class="fw-bold mb-1">POLITEKNIK SAWUNGGALIH AJI KUTOARJO</h4>
            <h5 class="fw-semibold text-secondary mb-0">KARTU RENCANA STUDI (KRS) MAHASISWA</h5>
            <small class="text-muted">Periode Akademik: <strong>{{ $taAktif->nama_tahun_ajaran }}</strong></small>
        </div>

        <div class="row mb-4 small">
            <div class="col-md-6">
                <table class="table table-borderless table-sm mb-0">
                    <tr><td style="width: 120px;" class="fw-bold">NIM</td><td>: {{ $mahasiswa->nim }}</td></tr>
                    <tr><td class="fw-bold">Nama Mahasiswa</td><td>: {{ $mahasiswa->nama_mahasiswa }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless table-sm mb-0">
                    <tr><td style="width: 120px;" class="fw-bold">Program Studi</td><td>: {{ $mahasiswa->id_prodi }} - {{ $mahasiswa->prodi->nama_prodi ?? '' }}</td></tr>
                    <tr><td class="fw-bold">Semester Paket</td><td>: Semester {{ $mahasiswa->semester_sekarang }}</td></tr>
                </table>
            </div>
        </div>

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-light text-center small fw-bold">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 150px;">Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th style="width: 100px;">SKS</th>
                    <th>Dosen Pengampu / Mengajar</th>
                </tr>
            </thead>
            <tbody>
                @php $totalSks = 0; @endphp
                @foreach($krsDetails as $index => $detail)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center"><span class="badge bg-dark">{{ $detail->id_matakuliah }}</span></td>
                    <td class="fw-semibold">{{ $detail->matakuliah->nama_matakuliah ?? '' }}</td>
                    <td class="text-center fw-bold">{{ $detail->matakuliah->sks ?? 0 }} SKS</td>
                    <td>👤 {{ $detail->matakuliah->dosen->nama_dosen ?? 'Belum Diatur' }}</td>
                </tr>
                @php $totalSks += $detail->matakuliah->sks ?? 0; @endphp
                @endforeach
                <tr class="table-success fw-bold">
                    <td colspan="3" class="text-end">TOTAL KREDIT YANG DIAMBIL :</td>
                    <td class="text-center">{{ $totalSks }} SKS</td>
                    <td>*Beban Sistem Paket Selesai</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection