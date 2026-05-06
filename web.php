<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index']);

Route::get('/helloahmad', [App\Http\Controllers\HelloAhmadController::class,'HelloAhmad']);

use App\Http\Controllers\MemberController;
use App\Http\Controllers\AspirationController;

Route::get('/daftar', [MemberController::class, 'create']);
Route::post('/daftar', [MemberController::class, 'store']);

Route::get('/aspirasi', [AspirationController::class, 'create']);
Route::post('/aspirasi', [AspirationController::class, 'store']);

Route::get('/', function () {
    return view('home');
});