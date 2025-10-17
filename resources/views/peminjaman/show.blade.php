<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Serah Terima - {{ $peminjaman->no_dokumen }}</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header h2 { margin: 0; font-size: 20px; font-weight: normal; }
        .doc-info { border: 1px solid #000; padding: 5px; text-align: center; margin-bottom: 20px; font-size: 14px; }
        .details-table { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .details-table td { padding: 5px; }
        .assets-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .assets-table th, .assets-table td { border: 1px solid #000; padding: 8px; text-align: left; }
        .terms { margin-bottom: 40px; }
        .signatures { width: 100%; text-align: center; }
        .signatures td { width: 25%; padding-top: 60px; }

        /* --- TAMBAHKAN STYLE DI BAWAH INI --- */
        @media print {
            .no-print {
                display: none;
            }
        }
        .download-button {
            display: block;
            width: 150px;
            margin: 20px auto;
            padding: 10px;
            background-color: #1f2920ff;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <a href="{{ route('peminjaman.pdf', $peminjaman->id) }}" class="download-button no-print">
        Download PDF
    </a>

    <div class="header">
        <h1>BERITA ACARA SERAH TERIMA</h1>
        <h2>ALAT/ASET</h2>
    </div>

    <div class="doc-info">
        No. BAST: {{ substr($peminjaman->no_dokumen, 0, 3) }}
    </div>

    <table class="details-table">
        <tr>
            <td><strong>Nama Penerima</strong></td>
            <td>: {{ $peminjaman->karyawan->nama_penerima }}</td>
            <td><strong>Tanggal</strong></td>
            <td>: {{ \Carbon\Carbon::parse($peminjaman->tanggal)->format('d F Y') }}</td>
        </tr>
        <tr>
            <td><strong>No. telp/HP</strong></td>
            <td>: {{ $peminjaman->karyawan->no_telp }}</td>
            <td><strong>Hal</strong></td>
            <td>: {{ $peminjaman->hal }}</td>
        </tr>
        <tr>
            <td><strong>e-mail</strong></td>
            <td>: {{ $peminjaman->karyawan->email }}</td>
            <td><strong>Dept/Bagian</strong></td>
            <td>: {{ $peminjaman->karyawan->departemen }}</td>
        </tr>
    </table>

    <table class="assets-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Alat/ Aset</th>
                <th>Jumlah</th>
                <th>Berita acara</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman->assets as $index => $asset)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $asset->nama_alat }}</td>
                <td>{{ $asset->jumlah }}</td>
                <td>{{ $asset->berita_acara }}</td>
                <td>{{ $asset->keterangan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="terms">
        <strong>Term & kondisi</strong>
        <ol>
            <li>Periksa kondisi alat sebelum dan sesudah</li>
            <li>Pastikan kondisi alat sudah sesuai fungsinya</li>
            <li>Untuk hal yang menyangkut aset-aset penting perusahaan, harus disetujui oleh wakil manajemen</li>
            <li>Kerusakan alat/aset akibat peminjaman, akan dikenakan sanksi sesuai ketentuan perusahaan.</li>
        </ol>
    </div>

    <table class="signatures">
        <tr>
            <td>Penerima</td>
            <td>Mengetahui</td>
            <td>Yang menyerahkan</td>
            <td>Menyetujui</td>
        </tr>
        <tr>
            <td>{{ $peminjaman->karyawan->nama_penerima }}</td>
            <td>Yayuk Tri W. R</td>
            <td>Grace</td>
            <td>Mulyadi</td>
        </tr>
    </table>

</body>
</html>