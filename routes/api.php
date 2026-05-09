<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;

Route::apiResource('categories', CategoryController::class);
Route::apiResource('items', ItemController::class);

Route::get('/biodata', function () {
    return response()->json([
        'nama' => 'Muh Agung Maulana',
        'nim' => '60200124098',
        'kelas' => 'B'
    ]);
});