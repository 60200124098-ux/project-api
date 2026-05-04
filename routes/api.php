<?php

use Illuminate\Support\Facades\Route;

Route::get('/biodata', function () {
    return response()->json([
        'nama' => 'Muh Agung Maulana',
        'nim' => '60200124098',
        'kelas' => 'B'
    ]);
});
