<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WisataController;

Route::get('/', [WisataController::class, 'index'])->name('wisata.index');
Route::get('/wisata/{id}', [WisataController::class, 'show'])->name('wisata.show');
Route::get('/wisata/{id}/pesan', [WisataController::class, 'pesan'])->name('wisata.pesan');
Route::post('/pemesanan', [WisataController::class, 'storePemesanan'])->name('pemesanan.store');
