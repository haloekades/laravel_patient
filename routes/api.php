<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PatientController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/patient_list', [PatientController::class, 'index']);
Route::post('/patient_create', [PatientController::class, 'store']);
Route::get('/patient_detail/{id}', [PatientController::class, 'show']);
Route::put('/patient_update/{id}', [PatientController::class, 'update']);
Route::delete('/patient_delete/{id}', [PatientController::class, 'delete']);