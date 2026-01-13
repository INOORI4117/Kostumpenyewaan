<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KostumController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;

// Halaman publik (Landing Page)
Route::get('/', function () {
    $kostums = \App\Models\Kostum::latest()->take(8)->get();
    $totalPelanggan = \App\Models\Pelanggan::count();
    return view('landing', compact('kostums', 'totalPelanggan'));
})->name('landing');

// Semua route yang butuh login
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard utama (untuk semua user login)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profile (Breeze default)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Resource CRUD
    Route::resource('kostums', KostumController::class);
    Route::resource('pelanggans', PelangganController::class);
    Route::resource('transaksis', TransaksiController::class);
    Route::resource('laporans', LaporanController::class);

    // Pengembalian (khusus pakai {transaksi})
    Route::get('/pengembalian/{transaksi}', [PengembalianController::class, 'create'])
         ->name('pengembalians.create');
    Route::post('/pengembalian/{transaksi}', [PengembalianController::class, 'store'])
         ->name('pengembalians.store');

    // Hapus riwayat transaksi (hanya yang sudah dikembalikan)
    Route::delete('/transaksis/{transaksi}/hapus-riwayat', [TransaksiController::class, 'hapusRiwayat'])
         ->name('transaksis.hapus-riwayat');

    // Laporan pendapatan (detail + cetak PDF)
    Route::get('/laporans', [LaporanController::class, 'index'])->name('laporans.index');
    Route::get('/laporans/pendapatan', [LaporanController::class, 'pendapatan'])->name('laporans.pendapatan');
    Route::get('/laporans/pendapatan/cetak/{bulan}', [LaporanController::class, 'cetakPendapatan'])
         ->name('laporans.cetak-pendapatan');
});

// Logout (wajib ada nama 'logout' biar sidebar Breeze tidak error)
Route::post('/logout', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

// Route login/register Breeze (jangan dihapus!)
require __DIR__.'/auth.php';