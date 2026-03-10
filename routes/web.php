<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CipherController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', function () {
    return view('cipher');
});
Route::get('/cipher', [CipherController::class, 'index']);
Route::post('/encrypt', [CipherController::class, 'encrypt']);
Route::post('/decrypt', [CipherController::class, 'decrypt']);