@extends('layouts.app')

@section('title', 'Master Mahasiswa')

@section('content')
    <!-- Header & Tombol Aksi -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <h2 class="text-2xl font-bold text-black dark:text-white">Master Data Mahasiswa</h2>
        <div class="flex flex-wrap gap-3">
            <button type="button" onclick="toggleModal('modalTambah')" class="inline-flex items-center justify-center rounded-md bg-primary py-2 px-4 text-center font-medium text-white hover:bg-opacity-90 shadow-md">
                [+] Tambah Manual
            </button>
            <button type="button" onclick="toggleModal('modalImport')" class="inline-flex items-center justify-center rounded-md bg-meta-3 py-2 px-4 text-center font-medium text-white hover:bg-opacity-90 shadow-md">
                [↑] Import Excel
            </button>
        </div>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success')) 
        <div class="mb-4 flex w-full border-l-6 border-[#34D399] bg-[#34D399]/10 p-4 shadow-md rounded-r-sm">
            <div class="w-full text-base font-semibold text-[#004434] dark:text-[#34D399]">{{ session('success') }}</div>
        </div> 
    @endif
    @if(session('error')) 
        <div class="mb-4 flex w-full border-l-6 border-[#F87171] bg-[#F87171]/10 p-4 shadow-md rounded-r-sm">
            <div class="w-full text-base font-semibold text-[#6B1D1D] dark:text-[#F87171]">{{ session('error') }}</div>
        </div> 
    @endif

    <!-- Tabel Data Mahasiswa TailAdmin -->
    <div class="rounded-sm border border-stroke bg-white px-5 pt-6 pb-2.5 shadow-default dark:border-strokedark dark:bg-boxdark sm:px-7.5 xl:pb-1">
        <div class="max-w-full overflow-x-auto">
            <table class="w-full table-auto">
                <thead>
                    <tr class="bg-gray-2 text-left dark:bg-meta-4">
                        <th class="py-4 px-4 font-semibold text-black dark:text-white">NIM</th>
                        <th class="py-4 px-4 font-semibold text-black dark:text-white">Nama Mahasiswa</th>
                        <th class="py-4 px-4 font-semibold text-black dark:text-white">Prodi</th>
                        <th class="py-4 px-4 font-semibold text-black dark:text-white">Angkatan</th>
                        <th class="py-4 px-4 font-semibold text-center text-black dark:text-white">Kelas</th>
                        <th class="py-4 px-4 font-semibold text-black dark:text-white">Status</th>
                        <th class="py-4 px-4 font-semibold text-center text-black dark:text-white">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mahasiswas as $m)
                    <tr class="border-b border-stroke dark:border-strokedark hover:bg-gray-5 dark:hover:bg-meta-4/20">
                        <td class="py-4 px-4 text-black dark:text-white">{{ $m->nim }}</td>
                        <td class="py-4 px-4 font-medium text-black dark:text-white">{{ $m->nama_mahasiswa }}</td>
                        <td class="py-4 px-4">
                            <span class="inline-flex rounded-full bg-slate-100 py-1 px-3 text-sm font-medium text-slate-700 dark:bg-meta-4 dark:text-slate-300">{{ $m->id_prodi }}</span>
                        </td>
                        <td class="py-4 px-4 text-black dark:text-white">{{ $m->angkatan }}</td>
                        <td class="py-4 px-4 text-center">
                            @if($m->kelas == 'A')
                                <span class="inline-flex rounded-full bg-primary/10 py-1 px-3 text-sm font-medium text-primary">Kelas A</span>
                            @else
                                <span class="inline-flex rounded-full bg-meta-10/10 py-1 px-3 text-sm font-medium text-meta-10">Kelas B</span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <form action="{{ route('mahasiswa.update-status', ['id' => $m->nim]) }}" method="POST" class="inline-block">
                                @csrf @method('PATCH')
                                <select name="status_mahasiswa" class="relative z-20 w-full appearance-none rounded border border-stroke bg-transparent py-1 px-3 outline-none transition focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input text-sm" onchange="this.form.submit()">
                                    <option value="Aktif" {{ $m->status_mahasiswa == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="Cuti" {{ $m->status_mahasiswa == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                    <option value="Lulus" {{ $m->status_mahasiswa == 'Lulus' ? 'selected' : '' }}>Lulus</option>
                                    <option value="Non-Aktif" {{ $m->status_mahasiswa == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                                    <option value="DO" {{ $m->status_mahasiswa == 'DO' ? 'selected' : '' }}>DO</option>
                                </select>
                            </form>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <div class="flex items-center justify-center space-x-3.5">
                                <button onclick="toggleModal('modalEdit{{ $m->nim }}')" class="hover:text-warning text-meta-6 font-semibold text-sm">Edit</button>
                                <form action="{{ route('mahasiswa.destroy', ['id' => $m->nim]) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="hover:text-danger text-meta-1 text-sm font-semibold" onclick="return confirm('Yakin ingin menghapus mahasiswa ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- MODAL EDIT MAHASISWA (TAILWIND) -->
                    <div id="modalEdit{{ $m->nim }}" class="fixed inset-0 z-99999 hidden flex items-center justify-center bg-black/50 p-4">
                        <div class="w-full max-w-lg rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
                            <div class="border-b border-stroke py-4 px-6 dark:border-strokedark bg-meta-6">
                                <h3 class="font-bold text-white">Edit Data Mahasiswa</h3>
                            </div>
                            <form action="{{ route('mahasiswa.update', ['id' => $m->nim]) }}" method="POST" class="p-6 text-left">
                                @csrf @method('PUT')
                                <div class="mb-4">
                                    <label class="mb-2.5 block font-medium text-black dark:text-white text-sm">NIM (Tidak bisa diubah)</label>
                                    <input type="text" class="w-full rounded border border-stroke bg-slate-100 py-2 px-4 outline-none dark:border-form-strokedark dark:bg-meta-4 text-sm" value="{{ $m->nim }}" disabled>
                                </div>
                                <div class="mb-4">
                                    <label class="mb-2.5 block font-medium text-black dark:text-white text-sm">Nama Lengkap</label>
                                    <input type="text" name="nama_mahasiswa" class="w-full rounded border border-stroke bg-transparent py-2 px-4 outline-none focus:border-primary dark:border-form-strokedark dark:bg-form-input text-sm" value="{{ $m->nama_mahasiswa }}" required>
                                </div>
                                <div class="mb-4">
                                    <label class="mb-2.5 block font-medium text-black dark:text-white text-sm">Program Studi</label>
                                    <select name="id_prodi" class="w-full rounded border border-stroke bg-transparent py-2 px-4 outline-none focus:border-primary dark:border-form-strokedark dark:bg-form-input text-sm" required>
                                        @foreach($prodis as $p)
                                            <option value="{{ $p->id_prodi }}" {{ $m->id_prodi == $p->id_prodi ? 'selected' : '' }}>{{ $p->id_prodi }} - {{ $p->nama_prodi }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="grid grid-cols-2 gap-4 mb-6">
                                    <div>
                                        <label class="mb-2.5 block font-medium text-black dark:text-white text-sm">Angkatan</label>
                                        <input type="number" name="angkatan" class="w-full rounded border border-stroke bg-transparent py-2 px-4 outline-none focus:border-primary dark:border-form-strokedark dark:bg-form-input text-sm" value="{{ $m->angkatan }}" required>
                                    </div>
                                    <div>
                                        <label class="mb-2.5 block font-medium text-black dark:text-white text-sm">Kelas / Rombel</label>
                                        <select name="kelas" class="w-full rounded border border-stroke bg-transparent py-2 px-4 outline-none focus:border-primary dark:border-form-strokedark dark:bg-form-input text-sm" required>
                                            <option value="A" {{ $m->kelas == 'A' ? 'selected' : '' }}>Kelas A (Pagi)</option>
                                            <option value="B" {{ $m->kelas == 'B' ? 'selected' : '' }}>Kelas B (Sore)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="flex justify-end space-x-3">
                                    <button type="button" onclick="toggleModal('modalEdit{{ $m->nim }}')" class="rounded border border-stroke py-2 px-6 font-medium text-black dark:border-strokedark dark:text-white hover:shadow-1 text-sm">Batal</button>
                                    <button type="submit" class="rounded bg-meta-6 py-2 px-6 font-medium text-white hover:bg-opacity-90 text-sm">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="7" class="py-6 text-center text-slate-4xl text-muted dark:text-slate-400">Belum ada data mahasiswa. Silakan tambah manual atau import excel.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH MAHASISWA MANUAL (TAILWIND) -->
    <div id="modalTambah" class="fixed inset-0 z-99999 hidden flex items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-lg rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
            <div class="border-b border-stroke py-4 px-6 dark:border-strokedark bg-primary">
                <h3 class="font-bold text-white">Tambah Mahasiswa Manual</h3>
            </div>
            <form action="{{ route('mahasiswa.store') }}" method="POST" class="p-6 text-left">
                @csrf
                <div class="mb-4">
                    <label class="mb-2.5 block font-medium text-black dark:text-white text-sm">NIM</label>
                    <input type="text" name="nim" class="w-full rounded border border-stroke bg-transparent py-2 px-4 outline-none focus:border-primary dark:border-form-strokedark dark:bg-form-input text-sm" placeholder="Contoh: 2401001" required>
                </div>
                <div class="mb-4">
                    <label class="mb-2.5 block font-medium text-black dark:text-white text-sm">Nama Lengkap</label>
                    <input type="text" name="nama_mahasiswa" class="w-full rounded border border-stroke bg-transparent py-2 px-4 outline-none focus:border-primary dark:border-form-strokedark dark:bg-form-input text-sm" required>
                </div>
                <div class="mb-4">
                    <label class="mb-2.5 block font-medium text-black dark:text-white text-sm">Program Studi</label>
                    <select name="id_prodi" class="w-full rounded border border-stroke bg-transparent py-2 px-4 outline-none focus:border-primary dark:border-form-strokedark dark:bg-form-input text-sm" required>
                        @foreach($prodis as $p)
                            <option value="{{ $p->id_prodi }}">{{ $p->id_prodi }} - {{ $p->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="mb-2.5 block font-medium text-black dark:text-white text-sm">Angkatan</label>
                        <input type="number" name="angkatan" class="w-full rounded border border-stroke bg-transparent py-2 px-4 outline-none focus:border-primary dark:border-form-strokedark dark:bg-form-input text-sm" value="{{ date('Y') }}" required>
                    </div>
                    <div>
                        <label class="mb-2.5 block font-medium text-black dark:text-white text-sm">Kelas / Rombel</label>
                        <select name="kelas" class="w-full rounded border border-stroke bg-transparent py-2 px-4 outline-none focus:border-primary dark:border-form-strokedark dark:bg-form-input text-sm" required>
                            <option value="A">Kelas A (Pagi)</option>
                            <option value="B">Kelas B (Sore)</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="toggleModal('modalTambah')" class="rounded border border-stroke py-2 px-6 font-medium text-black dark:border-strokedark dark:text-white hover:shadow-1 text-sm">Batal</button>
                    <button type="submit" class="rounded bg-primary py-2 px-6 font-medium text-white hover:bg-opacity-90 text-sm">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL IMPORT EXCEL (TAILWIND) -->
    <div id="modalImport" class="fixed inset-0 z-99999 hidden flex items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-lg rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
            <div class="border-b border-stroke py-4 px-6 dark:border-strokedark bg-meta-3">
                <h3 class="font-bold text-white">Import / Update Massal via Excel</h3>
            </div>
            <form action="{{ route('mahasiswa.import') }}" method="POST" enctype="multipart/form-data" class="p-6 text-left">
                @csrf
                <div class="mb-4">
                    <label class="mb-2.5 block font-medium text-black dark:text-white text-sm">Pilih File Excel (.xlsx, .xls, .csv)</label>
                    <input type="file" name="file_excel" class="w-full rounded border border-stroke bg-transparent py-2 px-4 outline-none focus:border-primary dark:border-form-strokedark dark:bg-form-input text-sm" required>
                </div>
                <div class="mb-6 bg-blue-50 dark:bg-meta-4/30 border-l-4 border-primary p-4 rounded-sm">
                    <p class="text-xs font-bold text-black dark:text-white mb-1">Aturan Format Header Excel Baru:</p>
                    <code class="text-xs text-danger font-mono block mb-1">nim | nama | kode_prodi | angkatan | kelas | status</code>
                    <p class="text-xs text-slate-500 mt-1">*Isian kolom kelas wajib menggunakan huruf kapital: <b>A</b> atau <b>B</b></p>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="toggleModal('modalImport')" class="rounded border border-stroke py-2 px-6 font-medium text-black dark:border-strokedark dark:text-white hover:shadow-1 text-sm">Batal</button>
                    <button type="submit" class="rounded bg-meta-3 py-2 px-6 font-medium text-white hover:bg-opacity-90 text-sm">Proses Upload Excel</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Fungsi sakti vanilla JS untuk buka-tutup modal pengganti bootstrap
    function toggleModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        } else {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    }
</script>
@endpush