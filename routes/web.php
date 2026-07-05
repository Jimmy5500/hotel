<?php

use App\Http\Controllers\HotelController;
use Illuminate\Support\Facades\Route;

Route::put('/hotels/{id}/complete', [HotelController::class, 'complete'])->name('hotels.complete');

Route::get('/', [HotelController::class, 'index']);
Route::resource('hotels', HotelController::class);
