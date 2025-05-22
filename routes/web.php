<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiExportController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
Route::resource('/pemasukan', PemasukanController::class);
Route::resource('/pengeluaran', PengeluaranController::class);
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');
Route::get('/transaksi/export/pdf', [TransaksiController::class, 'exportPdfGabungan'])->name('transaksi.exportPdfGabungan');
Route::get('/transaksi/export/excel', [TransaksiController::class, 'exportExcelGabungan'])->name('transaksi.exportExcelGabungan');
