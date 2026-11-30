<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CapitalController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RawMaterialOrderController;
use App\Http\Controllers\ReceivableController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Authentication (Use Case: Login, Reset Password & Logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/lupa-password', [AuthController::class, 'showResetPassword'])->name('password.reset.form');
Route::post('/lupa-password', [AuthController::class, 'resetPassword'])->name('password.reset.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected POS & Accounting Modules (Aktor: Pemilik)
Route::middleware('auth')->group(function () {
    // Akun: Ganti Password
    Route::get('/akun/password', [AuthController::class, 'showChangePassword'])->name('account.password.form');
    Route::put('/akun/password', [AuthController::class, 'updatePassword'])->name('account.password.update');
    // Use Case: Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.alias');

    // Use Case: Kelola Modal
    Route::get('/modal', [CapitalController::class, 'index'])->name('modal.index');
    Route::post('/modal', [CapitalController::class, 'store'])->name('modal.store');
    Route::put('/modal/{id}', [CapitalController::class, 'update'])->name('modal.update');
    Route::delete('/modal/{id}', [CapitalController::class, 'destroy'])->name('modal.destroy');

    // Use Case: Kelola Penjualan (POS Kasir)
    Route::get('/kasir', [PosController::class, 'index'])->name('kasir.index');
    Route::post('/kasir/checkout', [PosController::class, 'checkout'])->name('kasir.checkout');
    Route::get('/kasir/nota/{id}', [PosController::class, 'showReceipt'])->name('kasir.nota');

    // Use Case: Kelola Produk
    Route::get('/produk', [ProductController::class, 'index'])->name('produk.index');
    Route::post('/produk', [ProductController::class, 'store'])->name('produk.store');
    Route::put('/produk/{id}', [ProductController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{id}', [ProductController::class, 'destroy'])->name('produk.destroy');

    // Use Case: Kelola Pelanggan
    Route::get('/pelanggan', [CustomerController::class, 'index'])->name('pelanggan.index');
    Route::post('/pelanggan', [CustomerController::class, 'store'])->name('pelanggan.store');
    Route::put('/pelanggan/{id}', [CustomerController::class, 'update'])->name('pelanggan.update');
    Route::delete('/pelanggan/{id}', [CustomerController::class, 'destroy'])->name('pelanggan.destroy');

    // Use Case: Kelola Pengeluaran
    Route::get('/pengeluaran', [ExpenseController::class, 'index'])->name('pengeluaran.index');
    Route::post('/pengeluaran', [ExpenseController::class, 'store'])->name('pengeluaran.store');
    Route::put('/pengeluaran/{id}', [ExpenseController::class, 'update'])->name('pengeluaran.update');
    Route::delete('/pengeluaran/{id}', [ExpenseController::class, 'destroy'])->name('pengeluaran.destroy');

    // Use Case: Kelola Piutang
    Route::get('/piutang', [ReceivableController::class, 'index'])->name('piutang.index');
    Route::post('/piutang/create', [ReceivableController::class, 'storeDebt'])->name('piutang.store');
    Route::post('/piutang/pay', [ReceivableController::class, 'storePayment'])->name('piutang.pay');

    // Use Case: Pesan Bahan Baku (+ Supplier & Stok Bahan Baku)
    Route::get('/bahan-baku', [RawMaterialOrderController::class, 'index'])->name('bahan-baku.index');
    Route::post('/bahan-baku/orders', [RawMaterialOrderController::class, 'storeOrder'])->name('bahan-baku.orders.store');
    Route::patch('/bahan-baku/orders/{id}/status', [RawMaterialOrderController::class, 'updateOrderStatus'])->name('bahan-baku.orders.status');
    Route::post('/bahan-baku/suppliers', [RawMaterialOrderController::class, 'storeSupplier'])->name('bahan-baku.suppliers.store');
    Route::put('/bahan-baku/suppliers/{id}', [RawMaterialOrderController::class, 'updateSupplier'])->name('bahan-baku.suppliers.update');
    Route::delete('/bahan-baku/suppliers/{id}', [RawMaterialOrderController::class, 'destroySupplier'])->name('bahan-baku.suppliers.destroy');
    Route::patch('/bahan-baku/materials/{id}', [RawMaterialOrderController::class, 'updateMaterialStock'])->name('bahan-baku.materials.update');

    // Backward-compatible redirect from /stok
    Route::redirect('/stok', '/bahan-baku')->name('stok.index');

    // Use Case: Laporan (Penjualan, Pengeluaran, Piutang) & Cetak Laporan
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/print', [ReportController::class, 'print'])->name('laporan.print');
});
