<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserControllerDBN;
use App\Http\Controllers\PostControllerDBN;

Route::get('/', function () {
    return redirect('/users');
});

Route::get('/users', [UserControllerDBN::class, 'index']);
Route::get('/posts', [PostControllerDBN::class, 'index']);
