<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookingController;

Route::get('/', function () {
    return view('users.index');
});

Route::resource('booking', BookingController::class);

Route::resource('users', UserController::class);
Route::get('details/{id}', [UserController::class, 'show'])->name('users.show');
