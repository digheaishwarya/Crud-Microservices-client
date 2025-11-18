<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserClientController;

Route::get('/client/users', [UserClientController::class, 'getUsers']);
Route::post('/client/users', [UserClientController::class, 'createUser']);
Route::get('/client/users/{id}', [UserClientController::class, 'showUser']);
Route::put('/client/users/{id}', [UserClientController::class, 'updateUser']);
Route::delete('/client/users/{id}', [UserClientController::class, 'deleteUser']);
