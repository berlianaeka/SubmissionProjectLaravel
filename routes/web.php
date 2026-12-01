<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurusanController;

// Menampilkan daftar data jurusan
Route::get('/jurusan', [JurusanController::class, 'index'])
    ->name('jurusan.index');

// Menampilkan form edit data jurusan
Route::get('/jurusan/{jurusan}/edit', [JurusanController::class, 'edit'])
    ->name('jurusan.edit');

// Memproses perubahan data jurusan
Route::put('/jurusan/{jurusan}', [JurusanController::class, 'update'])
    ->name('jurusan.update');
