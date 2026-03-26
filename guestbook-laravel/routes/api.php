<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestbookController;

// получаем список GET
Route::get('/user/{name}/posts', [GuestbookController::class, 'getJsonPosts']);

// создаем POST
Route::post('/posts', [GuestbookController::class, 'storeJson']);

Route::delete('/guestbook/{id}', [GuestbookController::class, 'destroyJson']);