<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminPetugasController;
use App\Http\Controllers\AdminWargaController;
use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\PetugasTugasController;
use App\Http\Controllers\LoginController;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| Web Routes - Urutan Sangat Berpengaruh
|--------------------------------------------------------------------------
*/

// 1. RUTE AUTENTIKASI
Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
// 2. RUTE DASHBOARD UTAMA WARGA
Route::get('/', [LaporanController::class, 'index'])->name('warga.dashboard');

// 3. RUTE MANAJEMEN LAPORAN
Route::middleware(['auth'])->group(function () {
Route::post('/laporan/kirim', [LaporanController::class, 'store'])->name('laporan.kirim');
Route::put('/laporan/update/{id}', [LaporanController::class, 'update'])->name('laporan.update');
Route::delete('/laporan/hapus/{id}', [App\Http\Controllers\LaporanController::class, 'destroy'])->name('laporan.destroy');
Route::post('/laporan/upvote/{id}', [LaporanController::class, 'upvote'])->name('laporan.upvote');
});

// Rute Fitur Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');


// 4. RUTE KHUSUS PETUGAS
Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/petugas/dashboard', function () {
        // Mengambil seluruh data laporan untuk dikirim ke view petugas
        $laporans = Laporan::latest()->get();

        return view('petugas.dashboard', compact('laporans'));
    })->name('petugas.dashboard');
});
Route::get('/petugas/tugas', function () {
    $dataSakti = Laporan::latest()->get();

    return view('petugas.tugas', [
        'tugasHariIni' => $dataSakti,
        'tugasHarilni' => $dataSakti
    ]);
})->name('petugas.tugas');


// RUTE MANAJEMEN LAPORAN BY PETUGAS
Route::patch('/laporan/status/{id}', [App\Http\Controllers\LaporanController::class, 'updateStatus'])->name('laporan.status');
Route::get('/petugas/detail/{id}', [LaporanController::class, 'show'])->name('petugas.detail');

// Tambahkan rute baru ini di bawahnya:
Route::get('/petugas/tugas', [LaporanController::class, 'petugasTugas'])->name('petugas.tugas');
Route::get('/petugas/peta', [LaporanController::class, 'petugasPeta'])->name('petugas.peta');
Route::get('/petugas/profil', [LaporanController::class, 'petugasProfil'])->name('petugas.profil');

Route::get('/admin/laporan', [AdminLaporanController::class, 'index'])->name('admin.laporan');

// Pastikan halaman dashboard utama dan menu kelola ada di dalam satu kelompok middleware yang sama
Route::middleware(['auth', 'role:admin'])->group(function () {

    // 1. Rute Halaman Utama Dashboard Admin (Yang tadi hilang/404)
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // 2. Rute Kelola Petugas
    Route::get('/admin/petugas', [AdminPetugasController::class, 'index'])->name('admin.petugas');
    Route::get('/admin/petugas/create', [AdminPetugasController::class, 'create'])->name('admin.petugas.create');
    Route::post('/admin/petugas/store', [AdminPetugasController::class, 'store'])->name('admin.petugas.store');
    // Rute untuk menampilkan halaman edit petugas
    Route::get('/admin/petugas/edit/{id}', [App\Http\Controllers\AdminController::class, 'editPetugas'])->name('admin.petugas.edit');

    // Rute untuk menyimpan perubahan data petugas
    Route::put('/admin/petugas/update/{id}', [App\Http\Controllers\AdminController::class, 'updatePetugas'])->name('admin.petugas.update');

    // Rute untuk menghapus data petugas
    Route::delete('/admin/petugas/destroy/{id}', [App\Http\Controllers\AdminController::class, 'destroyPetugas'])->name('admin.petugas.destroy');

    // 3. Rute Kelola Warga
    Route::get('/admin/warga', [AdminWargaController::class, 'index'])->name('admin.warga');
    // Rute untuk menampilkan halaman form tambah warga
    Route::get('/admin/warga/create', [App\Http\Controllers\AdminController::class, 'createWarga'])->name('admin.warga.create');

    // Rute untuk memproses simpan data warga baru
    Route::post('/admin/warga/store', [App\Http\Controllers\AdminController::class, 'storeWarga'])->name('admin.warga.store');

    // 4. Rute Kelola Laporan
    Route::get('/admin/laporan', [AdminLaporanController::class, 'index'])->name('admin.laporan');
    Route::get('/admin/laporan/detail/{id}', [App\Http\Controllers\LaporanController::class, 'showAdmin'])->name('admin.detail');
});