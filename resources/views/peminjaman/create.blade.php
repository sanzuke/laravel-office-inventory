<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Dokumen Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Formulir Peminjaman Aset</h2>
        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf
            
            <div class="card mb-3">
                <div class="card-header">Informasi Penerima</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="nama_penerima" class="form-label">Nama Penerima</label>
                        <input type="text" class="form-control" id="nama_penerima" name="nama_penerima" value="Muhamad Rijal" required>
                    </div>
                    <div class="mb-3">
                        <label for="no_telp" class="form-label">No. Telp/HP</label>
                        <input type="text" class="form-control" id="no_telp" name="no_telp" value="+62 858 6408 9403" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="mrijal@qti.co.id" required>
                    </div>
                    <div class="mb-3">
                        <label for="departemen" class="form-label">Departemen/Bagian</label>
                        <input type="text" class="form-control" id="departemen" name="departemen" value="Software Engineer" required>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">Detail Dokumen</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Hal</label>
                        <select name="hal" class="form-select">
                            <option value="Peminjaman">Peminjaman</option>
                            <option value="Pengembalian">Pengembalian</option>
                            <option value="Hibah">Hibah</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">Daftar Aset</div>
                <div class="card-body" id="asset-list">
                    </div>
                <div class="card-footer">
                    <button type="button" class="btn btn-primary" id="add-asset-btn">Tambah Aset</button>
                </div>
            </div>

            <button type="submit" class="btn btn-success mt-3">Simpan dan Buat Dokumen</button>
        </form>
    </div>

    <script>
        document.getElementById('add-asset-btn').addEventListener('click', function () {
            const assetList = document.getElementById('asset-list');
            const assetIndex = assetList.children.length;
            const newAsset = document.createElement('div');
            newAsset.classList.add('row', 'mb-3', 'asset-item');
            newAsset.innerHTML = `
                <div class="col-md-3">
                    <label class="form-label">Nama Alat/Aset</label>
                    <input type="text" class="form-control" name="assets[${assetIndex}][nama_alat]" required>
                </div>
                <div class="col-md-1">
                    <label class="form-label">Jumlah</label>
                    <input type="number" class="form-control" name="assets[${assetIndex}][jumlah]" value="1" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Berita Acara</label>
                    <input type="text" class="form-control" name="assets[${assetIndex}][berita_acara]" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Keterangan</label>
                    <input type="text" class="form-control" name="assets[${assetIndex}][keterangan]" value="Baik" required>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-danger btn-sm remove-asset-btn">Hapus</button>
                </div>
            `;
            assetList.appendChild(newAsset);
        });

        document.getElementById('asset-list').addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('remove-asset-btn')) {
                e.target.closest('.asset-item').remove();
            }
        });
    </script>
</body>
</html>