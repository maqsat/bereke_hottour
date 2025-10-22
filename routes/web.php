<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;


Route::get('/', function () {
    return view('welcome');
});



Route::get('/register-order', [HomeController::class, 'registerOrder']);
Route::get('/return-order', [HomeController::class, 'returnOrder']);
