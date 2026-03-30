<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TiketController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingAdminController;
use App\Http\Controllers\CetakLaporanController;
use App\Http\Controllers\PrintLaporanController;
use App\Models\Ticket;  

Route::get('/', function () {
    return view('landing');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Laporan dan Verifikasi
Route::post('/verifikasi-nik', [UserController::class, 'verifikasiNIK'])->name('verifikasi.nik');
Route::get('/buatlaporan', [UserController::class, 'buatLaporan'])->name('buatlaporan');
Route::post('/buatlaporan', [TiketController::class, 'store'])->name('buatlaporan.store');
Route::post('/cek-status', [TiketController::class, 'cekStatus'])->name('cek.status');
Route::get('/daftarlaporan/{nomor}', [TiketController::class, 'daftarLaporan'])->name('daftarlaporan');
Route::get('/detaillaporan/{id}', [TiketController::class, 'show'])->name('detaillaporan.show');
Route::put('/detaillaporan/{id}', [TiketController::class, 'updateStatus'])->name('update.status');

// Tampilan tambahan
Route::get('/detaillaporan', function () {
    return view('detaillaporan');
});

Route::get('/landingadmin', [LandingAdminController::class, 'index'])->name('landingadmin');
Route::get('/coba', function () {
    return view('coba');
});

// Manajemen user
Route::get('/manageuser', [UserController::class, 'manageUser'])->name('manageuser');
Route::get('/tambahuser', [UserController::class, 'create'])->name('user.create');
Route::post('/tambahuser', [UserController::class, 'store'])->name('user.store');
Route::delete('/users/{nik}', [UserController::class, 'destroy'])->name('user.destroy');


//Manajemen admin
Route::get('/manageadmin', [UserController::class, 'manageAdmin'])->name('manageadmin');
Route::get('/admin/tambah', [UserController::class, 'createAdmin'])->name('admin.create');
Route::post('/admin/tambah', [UserController::class, 'storeAdmin'])->name('admin.store');
Route::delete('/admin/{nik}', [UserController::class, 'destroyAdmin'])->name('admin.destroy');


// Dashboard untuk admin (dengan middleware)
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/dashboard', [TiketController::class, 'index'])->name('dashboard');
});
Route::get('/dashboard/tickets/json', [TiketController::class, 'fetchTickets']);
Route::get('/dashboard/statistik/full', [LandingAdminController::class, 'fetchFullStatistik']);

// Route Cetak Laporan
Route::get('/cetak-laporan', [CetakLaporanController::class, 'index'])->name('cetak-laporan.index');
Route::get('/cetak-laporan/preview', [CetakLaporanController::class, 'preview'])->name('cetak.laporan.preview');
Route::get('/cetak-laporan/download', [CetakLaporanController::class, 'download'])->name('cetak.laporan.download');

Route::get('/tiket/count', function () {
    return Ticket::count();
});

// Halaman form input tambahan (analisis, tindakan, rekomendasi)
Route::get('/print-laporan/{id}/form', [PrintLaporanController::class, 'showForm'])->name('print.form');

// Preview PDF (tanpa simpan ke storage)
Route::post('/print-laporan/preview', [PrintLaporanController::class, 'preview'])->name('print.preview');

// Download PDF
Route::post('/print-laporan/download', [PrintLaporanController::class, 'download'])->name('print.download');

// Import user dari file CSV
Route::get('/importuser', [UserController::class, 'showImportForm'])->name('user.import.form');
Route::post('/importuser', [UserController::class, 'importFromCSV'])->name('user.import');
