<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BukuController;

Route::get('/', [HomeController::class, 'home']);
Route::get('/about', [HomeController::class, 'about']);
Route::get('/contact', [HomeController::class, 'contact']);
Route::get('/buku', [BukuController::class, 'index']);
Route::get('buku/edit/{kode_buku}', [BukuController::class, 'edit'])->name('buku.edit');
Route::post('/buku', [BukuController::class, 'store']);
Route::post('/buku/update/{kode_buku}', [BukuController::class, 'update'])->name('buku.update');
Route::delete('/buku/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');
Route::get('/form', [BukuController::class, 'form']);
Route::get('/form/create', [BukuController::class, 'tampilForm']);