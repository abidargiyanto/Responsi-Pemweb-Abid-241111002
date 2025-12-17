<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController; 
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sinilah Anda dapat mendaftarkan route web untuk aplikasi Anda. Route
| ini dimuat oleh RouteServiceProvider dalam sebuah grup yang
| berisi middleware "web". Sekarang buatlah sesuatu yang hebat!
|
*/

// 1. Rute Halaman Depan (Public/Welcome Page)
Route::get('/', function () {
    return view('welcome');
});

// 2. Rute Resource Tasks (Public Access)
// Route::resource('tasks', TaskController::class);
// Secara default, route resource ini bisa diakses publik (index dan show) 
// Namun, jika Anda ingin membatasi akses edit, update, create, store, dan destroy, 
// Anda bisa menambahkannya ke dalam middleware 'auth' (Lihat Catatan di bawah).
Route::resource('tasks', TaskController::class);

// 3. Rute Dashboard (Memerlukan Autentikasi dan Verifikasi)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 4. Rute yang Membutuhkan Autentikasi (Contoh: Profile)
Route::middleware('auth')->group(function () {
    // Rute Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // **OPSIONAL:** Jika Anda ingin Task hanya bisa dibuat/diubah/dihapus oleh user terautentikasi
    // Anda harus memindahkan/menambahkan route task di sini dan menyesuaikan TaskController.
    // Route::resource('tasks', TaskController::class)->except(['index', 'show']);
});


// 5. Rute Autentikasi (Login, Register, Reset Password, dll.)
require __DIR__.'/auth.php';