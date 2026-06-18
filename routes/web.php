<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SessionController;

Route::get('/', function () {
    return view('welcome');
});

// Tambahkan rute untuk pengelolaan session di bawah ini
Route::get('/session/store', [SessionController::class, 'storeSession']);
Route::get('/session/get', [SessionController::class, 'getSession']);
Route::get('/session/delete', [SessionController::class, 'deleteSession']);