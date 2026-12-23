<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Models\User;
use App\Models\Category;

Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);


// RUTES PROTEGIDES PER SANCTUM
Route::middleware('auth:sanctum')->group(function () {  // Protegit per 'auth:sanctum'
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);

    // RUTES 'category'
    // - filtrat per 'id' o 'nom'
    Route::bind('category', function ($value) {
        return is_numeric($value)
        ? Category::findOrFail($value) // Cerca per 'id'
        : Category::where('name', 'like', '%'.$value.'%')->firstOrFail(); // Cerca per 'nom'
    });
    // - ruta genèrica 'category'
    Route::apiResource('category', CategoryController::class);

    // RUTES 'user'
    // - filtrat per 'id' o 'email'
    Route::bind('user', function ($value) {
        return is_numeric($value)
        ? User::findOrFail($value) // Cerca per 'id'
        : User::where('email', $value)->firstOrFail(); // Cerca per 'email'
    });
    // - ruta 'user.show'
    Route::apiResource('user', UserController::class)->only('show');
    
    // RUTES PROTEGIDES NOMÉS PER 'ADMIN'
    Route::middleware('CHECK-ROLEADMIN')->group(function () {
        // - ruta genèrica 'user' (excepte 'show')
        Route::apiResource('user', UserController::class)->except('show');
    });

});