<?php

use App\Http\Controllers\ImageController;
use App\Http\Controllers\HistoryController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Klasifikasi — publik
Route::get('/klasifikasi', [ImageController::class, 'create'])->name('klasifikasi');
Route::post('/klasifikasi', [ImageController::class, 'store'])->name('klasifikasi.store');

// Riwayat — harus login
Route::middleware('auth')->group(function () {
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
});

// Auth routes (login, register, logout)
require __DIR__.'/auth.php';