<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Prodi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5" style="max-width: 500px;">
    <h2>Tambah Prodi Baru</h2>
    <form action="{{ route('master-prodi.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Kode Prodi (Contoh: 'TI')</label>
            <input type="text" name="id_prodi" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Nama Program Studi</label>
            <input type="text" name="nama_prodi" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Jenjang</label>
            <select name="jenjang" class="form-control" required>
                <option value="">Pilih Jenjang</option>
                <option value="S1-Vokasi">S1-Vokasi</option>
                <option value="D3">D3</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Simpan Data</button>
        <a href="{{ route('master-prodi.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</body>
</html>