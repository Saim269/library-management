<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookController;


Route::get('/login', function () {
    return view('Login');
})->middleware('userAuth');


Route::post('/login', [UserController::class, 'login']);


Route::get('/', [BookController::class, 'index']);


Route::get('/logout', function () {
    session()->forget('user');
    return redirect('/login');
});