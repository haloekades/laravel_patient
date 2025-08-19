<?php

use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\RegistrasiController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/api/registrasi', [RegistrasiController::class, 'index']);
// Route::post('/api/registrasi', [RegistrasiController::class, 'store']);

