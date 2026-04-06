<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TiketController;

// Route untuk menampilkan form input
Route::get('/', [TiketController::class, 'index'])->name('tiket.input');

// Route untuk memproses data form
Route::post('/proses', [TiketController::class, 'proses'])->name('tiket.proses');