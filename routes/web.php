<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', [UserController::class, 'test']);
Route::post('/create/admin', [UserController::class, 'create_admin']);
Route::delete('/delete/admin', [UserController::class, 'delete_admin']);