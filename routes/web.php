<?php

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\ObatController;
// use App\Http\Controllers\TransaksiController;
// use App\Http\Controllers\DashboardController;

// Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Route::resource('obat', ObatController::class);

// Route::resource('transaksi', TransaksiController::class);
// Route::get('transaksi/{id}/struk', [TransaksiController::class, 'struk'])->name('transaksi.struk');

//Bawah adalah bioskop

// Fungsi: File ini mendefinisikan semua URL (route) yang bisa diakses
//         user di browser. Setiap route memetakan URL ke Controller
//         dan method tertentu. Ini seperti "peta" aplikasi web kita.

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;

// ============================================
// ROUTE: Halaman Utama & Film
// ============================================
Route::get('/', [MovieController::class, 'index'])->name('home');
Route::get('/movies', [MovieController::class, 'index'])->name('movies.index');
Route::get('/movies/{id}', [MovieController::class, 'show'])->name('movies.show');
Route::post('/movies/search', [MovieController::class, 'search'])->name('movies.search');

// ============================================
// ROUTE: Autentikasi (Login & Register)
// ============================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ============================================
// ROUTE: Booking (tanpa auth dulu untuk testing)
// ============================================
Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
Route::get('/bookings/create/{screening_id}', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/bookings/{id}', [BookingController::class, 'show'])->name('bookings.show');
Route::post('/bookings/{id}/pay', [BookingController::class, 'pay'])->name('bookings.pay');
Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');