<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestbookController;

Route::get('/', [GuestbookController::class, 'index'])->name('home');
Route::get('/user/{name}', [GuestbookController::class, 'index'])->name('user.profile');


