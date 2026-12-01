<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\BukuApiController;
use App\Http\Controllers\Api\MemberController as MemberApiController;
use App\Http\Controllers\Api\MembershipTypeController as MembershipTypeApiController;
use App\Http\Controllers\Api\PublisherApiController;
use Illuminate\Support\Facades\Route;

// ===== NABIL (MODUL A) =====
Route::post('/login', [AuthApiController::class, 'login']);
Route::get('/buku', [BukuApiController::class, 'index']);
Route::get('/buku/{buku}', [BukuApiController::class, 'show']);
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::post('/buku', [BukuApiController::class, 'store']);
    Route::put('/buku/{buku}', [BukuApiController::class, 'update']);
    Route::delete('/buku/{buku}', [BukuApiController::class, 'destroy']);
    Route::post('/logout', [AuthApiController::class, 'logout']);
});

// ===== FAJAR (MODUL PENERBIT) =====
// Otomatis berawalan /api, jadi alamat lengkapnya:
//   GET /api/publishers        -> semua penerbit (bisa difilter ?wilayah=Jawa Barat)
//   GET /api/publishers/{id}   -> satu penerbit
Route::get('/publishers', [PublisherApiController::class, 'index']);
Route::get('/publishers/{id}', [PublisherApiController::class, 'show']);

// ===== LUTHFI (MODUL ANGGOTA & KARTU) =====
//   GET    /api/members, /api/members/{id}                (publik)
//   POST   /api/members | PUT/DELETE /api/members/{id}    (token Sanctum + admin)
//   GET    /api/membership-types, /api/membership-types/{id}
Route::apiResource('members', MemberApiController::class)->only(['index', 'show'])->names('api.members');
Route::apiResource('membership-types', MembershipTypeApiController::class)->only(['index', 'show'])->names('api.membership-types');

Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::apiResource('members', MemberApiController::class)->only(['store', 'update', 'destroy'])->names('api.members');
});
