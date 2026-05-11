<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SpecialistController;
use App\Http\Controllers\DoctorController;

Route::apiResource('specialists', SpecialistController::class);
Route::apiResource('doctors', DoctorController::class);

Route::get('/biodata', function () {
    return response()->json([
        'nama' => 'Muh Agung Maulana',
        'nim' => '60200124098',
        'kelas' => 'B'
    ]);
});