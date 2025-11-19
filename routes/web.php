<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    DashboardController,
    GuruController,
    KelasController,
    SiswaController,
    MapelController,
    NilaiController,
    RaportController,
    TahunAjaranController,
    SettingController
};

// REGISTER
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

// AUTH
Route::get('/', fn() => redirect('/login'));
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// PROTECTED ROUTES
Route::middleware(['auth.session'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // DATA MASTER
    Route::resource('guru', GuruController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('mapel', MapelController::class);

    // SISWA & NILAI
    Route::resource('siswa', SiswaController::class);
    Route::resource('nilai', NilaiController::class);

    // RAPORT
    Route::resource('raport', RaportController::class);
    
    // Cetak PDF raport
    Route::get('/raport/{id}/cetak', [RaportController::class, 'cetakPdf'])
        ->name('raport.cetakPdf');

    // AJAX: ambil rata-rata nilai per siswa
    Route::get('/raport/average', [RaportController::class, 'average'])
        ->name('raport.average');

    // TAHUN AJARAN
    Route::prefix('tahun-ajaran')->name('tahun-ajaran.')->group(function () {
        Route::get('/', [TahunAjaranController::class, 'index'])->name('index');
        Route::get('/create', [TahunAjaranController::class, 'create'])->name('create');
        Route::post('/', [TahunAjaranController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [TahunAjaranController::class, 'edit'])->name('edit');
        Route::put('/{id}', [TahunAjaranController::class, 'update'])->name('update');
        Route::delete('/{id}', [TahunAjaranController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/aktif', [TahunAjaranController::class, 'setActive'])->name('aktif');
    });

    // PENGATURAN
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('pengaturan.index');
});
