<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

// Rotte pubbliche: registrazione e login (restituiscono un token).
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rotte protette: serve un token valido nell'header
//   Authorization: Bearer <token>
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // CRUD completo dei task: index, store, show, update, destroy.
    Route::apiResource('tasks', TaskController::class);

    // Liste di appoggio per le tendine dell'app.
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/tags', [TagController::class, 'index']);
});
