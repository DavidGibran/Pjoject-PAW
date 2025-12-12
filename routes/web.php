<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DavidGibranController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\WisataController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/dashboard');

// Admin pages
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
Route::get('/wisata', [WisataController::class, 'index'])->name('wisata.index');
Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
Route::get('/transaksi/{id}/edit', [TransaksiController::class, 'edit'])->name('transaksi.edit');
Route::post('/transaksi/{id}/update', [TransaksiController::class, 'update'])->name('transaksi.update');
Route::get('/transaksi/{id}/delete', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');
Route::view('/summary', 'summary')->name('summary');

// CRUD lama (tetap menggunakan DavidGibranController)
Route::get('/adminIndex', [DavidGibranController::class,'adminIndex']); 
Route::get('/adminAdd', [DavidGibranController::class,'adminAdd']); 
Route::get('/adminEdit/{id}', [DavidGibranController::class,'adminEdit']); 
Route::get('/add', [DavidGibranController::class,'AddAdmin']); 
Route::get('/edit', [DavidGibranController::class,'EditAdmin']); 
Route::get('/delete/{id}', [DavidGibranController::class,'DeleteAdmin']); 
