<?php

// app/Http/Controllers/PeminjamanController.php
namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // Menampilkan form untuk membuat data peminjaman baru
    public function create()
    {
        return view('peminjaman.create');
    }

    // Menyimpan data peminjaman baru ke database
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_penerima' => 'required|string|max:255',
            'no_telp' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'departemen' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'hal' => 'required|string',
            'assets' => 'required|array|min:1',
            'assets.*.nama_alat' => 'required|string|max:255',
            'assets.*.jumlah' => 'required|integer|min:1',
            'assets.*.berita_acara' => 'required|string',
            'assets.*.keterangan' => 'required|string',
        ]);

        // Simpan data karyawan
        $karyawan = Karyawan::create([
            'nama_penerima' => $request->nama_penerima,
            'no_telp' => $request->no_telp,
            'email' => $request->email,
            'departemen' => $request->departemen,
        ]);

        // Simpan data peminjaman
        $peminjaman = Peminjaman::create([
            'no_dokumen' => '019/QTI/GA-BAST/IX/25', // Contoh statis, bisa digenerate otomatis
            'karyawan_id' => $karyawan->id,
            'tanggal' => $request->tanggal,
            'hal' => $request->hal,
        ]);

        // Simpan data assets
        foreach ($request->assets as $assetData) {
            $peminjaman->assets()->create($assetData);
        }

        return redirect()->route('peminjaman.show', $peminjaman->id);
    }

    // Menampilkan halaman BAST berdasarkan ID
    public function show($id)
    {
        $peminjaman = Peminjaman::with('karyawan', 'assets')->findOrFail($id);
        return view('peminjaman.show', compact('peminjaman'));
    }

    // --- TAMBAHKAN METHOD BARU DI BAWAH INI ---
    public function downloadPDF($id)
    {
        // 1. Ambil data peminjaman sama seperti di method show()
        $peminjaman = Peminjaman::with('karyawan', 'assets')->findOrFail($id);
        
        // 2. Muat view yang sama dengan data yang sudah diambil
        $pdf = PDF::loadView('peminjaman.show', compact('peminjaman'));
        
        // 3. Buat nama file yang dinamis
        $fileName = 'BAST_' . $peminjaman->karyawan->nama_penerima . '_' . $peminjaman->tanggal . '.pdf';
        
        // 4. Download file PDF
        return $pdf->download($fileName);
    }
}