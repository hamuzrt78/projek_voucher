<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BagianController;
use App\Http\Controllers\PosBiayaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\VoucherController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // =============================================
    // SUPER ADMIN: CRUD User, Role, Bagian
    // =============================================
    Route::middleware('role:Super Admin')->group(function () {
        Route::resource('bagians', BagianController::class);
        Route::post('/users/import', [UserController::class, 'import'])->name('users.import');
        Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class);
    });

    // =============================================
    // ADMIN: CRUD Pos Biaya + Riwayat Pengajuan
    // =============================================
    Route::middleware('role:Admin')->group(function () {
        Route::post('/pos_biayas/import', [PosBiayaController::class, 'import'])->name('pos_biayas.import');
        Route::resource('pos_biayas', PosBiayaController::class);
        Route::get('/riwayat-pengajuan', [VoucherController::class, 'riwayat'])->name('vouchers.riwayat');
        Route::delete('/vouchers/{voucher}', [VoucherController::class, 'destroy'])->name('vouchers.destroy');
    });

    // =============================================
    // USER: Buat Pengajuan Voucher
    // =============================================
    Route::middleware('role:User')->group(function () {
        Route::get('/vouchers/create', [VoucherController::class, 'create'])->name('vouchers.create');
        Route::post('/vouchers', [VoucherController::class, 'store'])->name('vouchers.store');
    });

    // =============================================
    // USER + ADMIN: Lihat & Edit Voucher
    // =============================================
    Route::middleware('role:User|Admin|Super Admin')->group(function () {
        Route::get('/vouchers', [VoucherController::class, 'index'])->name('vouchers.index');
        Route::get('/vouchers/{voucher}', [VoucherController::class, 'show'])->name('vouchers.show');
        Route::get('/vouchers/{voucher}/edit', [VoucherController::class, 'edit'])->name('vouchers.edit');
        Route::put('/vouchers/{voucher}', [VoucherController::class, 'update'])->name('vouchers.update');
        Route::get('/vouchers/{voucher}/pdf', [VoucherController::class, 'exportPdf'])->name('vouchers.pdf');
    });

    // =============================================
    // PROFILE
    // =============================================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
