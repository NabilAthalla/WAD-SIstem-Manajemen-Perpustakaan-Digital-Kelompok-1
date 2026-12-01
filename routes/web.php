<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MembershipTypeController;
use App\Http\Controllers\PublisherController;
use Illuminate\Support\Facades\Route;

// ===== NABIL (MODUL A) =====
Route::get('/', fn () => redirect()->route('buku.index'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('buku', BukuController::class)->except(['index', 'show']);
});

Route::middleware('auth')->group(function () {
    Route::resource('buku', BukuController::class)->only(['index', 'show']);
});

// ===== FAJAR (MODUL PENERBIT) =====
Route::middleware('auth')->group(function () {
    Route::get('publishers', [PublisherController::class, 'index'])->name('publishers.index');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('publishers', PublisherController::class)->except(['index', 'show']);
});

// ===== LUTHFI (MODUL ANGGOTA & KARTU) =====
// Urutan penting: grup admin (members/create) harus SEBELUM members/{member} (show).
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('members', MemberController::class)->except(['index', 'show']);
    Route::resource('membership-types', MembershipTypeController::class)->except(['index', 'show']);
});

Route::middleware('auth')->group(function () {
    Route::get('members/{member}/card', [MemberController::class, 'card'])->name('members.card');
    Route::resource('members', MemberController::class)->only(['index', 'show']);
    Route::get('membership-types', [MembershipTypeController::class, 'index'])->name('membership-types.index');
});
