<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OcenaController;

// Glavna stranica - prikaz svih ocena
Route::get('/', [OcenaController::class, 'index'])->name('home');

// Lista ocena
Route::get('/ocene', [OcenaController::class, 'index'])->name('ocene.index');

// Forma za unos nove ocene
Route::get('/ocene/create', [OcenaController::class, 'create'])->name('ocene.create');

// Čuvanje ocene
Route::post('/ocene', [OcenaController::class, 'store'])->name('ocene.store');
