<<<<<<< HEAD
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WisataController;

Route::get('/', [WisataController::class, 'index'])->name('wisata.index');
Route::get('/wisata/{id}', [WisataController::class, 'show'])->name('wisata.show');
Route::get('/wisata/{id}/pesan', [WisataController::class, 'pesan'])->name('wisata.pesan');
Route::post('/pemesanan', [WisataController::class, 'storePemesanan'])->name('pemesanan.store');
=======

<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
// Reset Password (Lupa Password)
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

use App\Http\Controllers\EkskulPendaftarController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\EkstrakurikulerController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\LandingController;
Route::get('/', [LandingController::class, 'index'])->name('landing');

/*
|--------------------------------------------------------------------------
| Registrasi & Login Manual (Tanpa Laravel Breeze)
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Daftar Ekskul - Hanya untuk Siswa yang Login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/ekskul/daftar', fn() => view('daftar_ekskul'))->name('daftar.ekskul');
    Route::post('/ekskul-daftar', [EkskulPendaftarController::class, 'store'])->name('ekskul.store');
    Route::get('/my-registrations', [RegistrationController::class, 'index'])->name('student.registrations');
    Route::get('/daftar-saya', [EkskulPendaftarController::class, 'index'])->name('daftar.saya');
    Route::get('/profile', fn() => view('profile'))->name('profile');
});

/*
|--------------------------------------------------------------------------
| Lihat Detail Ekskul - Bisa Diakses Siapa Saja
|--------------------------------------------------------------------------
*/
Route::get('/ekskul/{slug}', fn($slug) => view('ekskul.detail', ['slug' => $slug]))->name('ekskul.detail');

/*
|--------------------------------------------------------------------------
| Panel Admin - Hanya Admin yang Bisa Akses
|--------------------------------------------------------------------------
*/
// Login Admin
Route::get('/admin/login', fn() => view('auth.login_admin'))->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login']);

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/registrasi', [RegistrationController::class, 'adminIndex'])->name('admin.registrations.index');
    Route::post('/registrasi/{registration}/status', [RegistrationController::class, 'updateStatus'])->name('admin.registrations.updateStatus');
    Route::get('/pendaftar', [EkskulPendaftarController::class, 'index'])->name('admin.pendaftar.index');
    Route::get('/pendaftar/{id}/edit', [EkskulPendaftarController::class, 'edit'])->name('pendaftar.edit');
    Route::put('/pendaftar/{id}', [EkskulPendaftarController::class, 'update'])->name('pendaftar.update');
    Route::delete('/pendaftar/{id}', [EkskulPendaftarController::class, 'destroy'])->name('pendaftar.destroy');
    Route::get('/ekskul-pendaftar', [EkskulPendaftarController::class, 'index'])->name('admin.ekskul-pendaftar.index');
    Route::post('/ekskul-pendaftar', [EkskulPendaftarController::class, 'store'])->name('admin.ekskul-pendaftar.store');
    Route::get('/users', [\App\Http\Controllers\AdminController::class, 'users'])->name('admin.users.index');
    Route::get('/admin/laporan-pendaftar/pdf', [App\Http\Controllers\AdminController::class, 'exportPendaftarPdf'])->name('admin.laporan-pendaftar.pdf');
});

/*
|--------------------------------------------------------------------------
| Ekstrakurikuler List
|--------------------------------------------------------------------------
*/
Route::get('/ekstrakurikuler', [EkstrakurikulerController::class, 'index'])->name('ekstrakurikuler.index');

/*
|--------------------------------------------------------------------------
| Login & Register Siswa/User
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
// atau jika ada admin khusus:
// Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Register Siswa/User - Manual
|--------------------------------------------------------------------------
*/
// Hapus route register yang lama agar tidak membingungkan

// Tambahkan route register hanya satu kali, GET dan POST
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
>>>>>>> e31cd34d6f0d542d08967ee8e9143ea2d9a2852a
