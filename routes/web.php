<?php

// routes/web.php
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return redirect()->route('peminjaman.create');
});

Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
Route::get('/peminjaman/{id}', [PeminjamanController::class, 'show'])->name('peminjaman.show');

// --- TAMBAHKAN ROUTE DI BAWAH INI ---
Route::get('/peminjaman/{id}/pdf', [PeminjamanController::class, 'downloadPDF'])->name('peminjaman.pdf');