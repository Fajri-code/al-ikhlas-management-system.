<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfaqConfirmationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ZakatFitrahController;
use Illuminate\Support\Facades\Route;

// Halaman utama publik (Transparansi Kas Masjid)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/konfirmasi-infaq', [InfaqConfirmationController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('infaq.store');

// Route untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Route khusus pengurus (wajib sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('dashboard')->group(function () {
        // Kategori
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Transaksi Kas
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
        Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
        Route::get('/transactions/{transaction}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
        Route::put('/transactions/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
        Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
        Route::get('/transactions/{transaction}/receipt', [TransactionController::class, 'receipt'])->name('transactions.receipt');

        // Laporan Cetak & Export CSV
        Route::get('/reports', [TransactionController::class, 'report'])->name('reports.index');
        Route::get('/reports/export-csv', [TransactionController::class, 'exportCsv'])->name('reports.export-csv');

        // Zakat Fitrah
        Route::get('/zakat-fitrah', [ZakatFitrahController::class, 'index'])->name('zakat-fitrah.index');
        Route::get('/zakat-fitrah/create', [ZakatFitrahController::class, 'create'])->name('zakat-fitrah.create');
        Route::post('/zakat-fitrah', [ZakatFitrahController::class, 'store'])->name('zakat-fitrah.store');
        Route::get('/zakat-fitrah/{zakatFitrah}/edit', [ZakatFitrahController::class, 'edit'])->name('zakat-fitrah.edit');
        Route::put('/zakat-fitrah/{zakatFitrah}', [ZakatFitrahController::class, 'update'])->name('zakat-fitrah.update');
        Route::delete('/zakat-fitrah/{zakatFitrah}', [ZakatFitrahController::class, 'destroy'])->name('zakat-fitrah.destroy');
        Route::patch('/zakat-fitrah/{zakatFitrah}/status', [ZakatFitrahController::class, 'toggleStatus'])->name('zakat-fitrah.toggle-status');
        Route::get('/zakat-fitrah/{zakatFitrah}/receipt', [ZakatFitrahController::class, 'receipt'])->name('zakat-fitrah.receipt');

        // Kelola Pengurus
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Profil & Ganti Password
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

        // Verifikasi Konfirmasi Infaq Publik
        Route::get('/infaq', [InfaqConfirmationController::class, 'index'])->name('infaq.index');
        Route::get('/infaq/{infaqConfirmation}/proof', [InfaqConfirmationController::class, 'proof'])->name('infaq.proof');
        Route::post('/infaq/{infaqConfirmation}/approve', [InfaqConfirmationController::class, 'approve'])->name('infaq.approve');
        Route::post('/infaq/{infaqConfirmation}/reject', [InfaqConfirmationController::class, 'reject'])->name('infaq.reject');
        Route::delete('/infaq/{infaqConfirmation}', [InfaqConfirmationController::class, 'destroy'])->name('infaq.destroy');

        // Pengaturan Masjid
        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
