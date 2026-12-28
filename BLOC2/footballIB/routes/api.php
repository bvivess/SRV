<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

// Binding de 'user' (ha d'estar abans de les rutes que l'utilitzen)
Route::bind('user', function ($value) {
    return is_numeric($value)
        ? User::where('id', $value)->firstOrFail()
        : User::where('email', $value)->firstOrFail();
});


Route::middleware('MULTI-AUTH')->group(function () {
    // Rutes accessibles a qualsevol usuari autenticat
    Route::apiResource('/user', UserController::class)->only(['show', 'update']);

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);

    // Consulta d'esdeveniments i classificació
    Route::get('/event/{name}', [EventController::class, 'index']);
    Route::post('/event', [EventController::class, 'store']);
    Route::get('/standing', [EventController::class, 'standings']);


    // Rutes exclusives d'administració
    Route::middleware('CHECK-ROLEADMIN')->group(function () {
        Route::apiResource('/user', UserController::class)->only(['index', 'destroy']);
    });
});