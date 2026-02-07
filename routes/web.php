<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Guest routes for Pelanggan
Route::prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\PelangganAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\PelangganAuthController::class, 'login']);
    Route::get('/register', [App\Http\Controllers\Auth\PelangganAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\PelangganAuthController::class, 'register']);
});

// Guest routes for Admin/Kurir
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\AdminAuthController::class, 'login']);
});

// Pelanggan authenticated routes
Route::prefix('pelanggan')->name('pelanggan.')->middleware(['pelanggan'])->group(function () {
    Route::post('/logout', [App\Http\Controllers\Auth\PelangganAuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [App\Http\Controllers\Pelanggan\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('paket', App\Http\Controllers\Pelanggan\PaketController::class);
    Route::resource('pemesanan', App\Http\Controllers\Pelanggan\PemesananController::class);
    Route::get('/pemesanan/{id}/success', [App\Http\Controllers\Pelanggan\PemesananController::class, 'success'])->name('pemesanan.success');
});

// Admin authenticated routes
Route::prefix('admin')->name('admin.')->middleware(['admin'])->group(function () {
    Route::post('/logout', [App\Http\Controllers\Auth\AdminAuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('paket', App\Http\Controllers\Admin\PaketController::class);
    Route::resource('pemesanan', App\Http\Controllers\Admin\PemesananController::class);
    Route::resource('jenis-pembayaran', App\Http\Controllers\Admin\JenisPembayaranController::class);
    Route::resource('pengiriman', App\Http\Controllers\Admin\PengirimanController::class);
    Route::get('/laporan', [App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/pemesanan/{id}/print-invoice', [App\Http\Controllers\Admin\PemesananController::class, 'printInvoice'])->name('pemesanan.print-invoice');
    Route::post('/pemesanan/{id}/update-status', [App\Http\Controllers\Admin\PemesananController::class, 'updateStatus'])->name('pemesanan.update-status');
    Route::post('/pemesanan/{id}/assign-kurir', [App\Http\Controllers\Admin\PemesananController::class, 'assignKurir'])->name('pemesanan.assign-kurir');
});

// Kurir authenticated routes
Route::prefix('kurir')->name('kurir.')->middleware(['kurir'])->group(function () {
    Route::post('/logout', [App\Http\Controllers\Auth\AdminAuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [App\Http\Controllers\Kurir\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('pengiriman', App\Http\Controllers\Kurir\PengirimanController::class);
    Route::put('/pengiriman/{id}/update-status', [App\Http\Controllers\Kurir\PengirimanController::class, 'updateStatus'])->name('pengiriman.update-status');
});