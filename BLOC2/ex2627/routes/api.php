<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Models\User;
use App\Models\Category;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);


// RUTES PROTEGIDES PER SANCTUM
Route::middleware('auth:sanctum')->group(function () {  // Protegit per 'auth:sanctum'
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);

    // Rutes 'category'
    Route::bind('category', function ($value) {
        return is_numeric($value)
        ? Category::findOrFail($value) // Cerca per 'id'
        : Category::where('name', 'like', '%'.$value.'%')->firstOrFail(); // Cerca per 'nom'
    });
    Route::apiResource('category', CategoryController::class);

    // Rutes 'user'
    Route::bind('user', function ($value) {
        return is_numeric($value)
        ? User::findOrFail($value) // Cerca per 'id'
        : User::where('email', $value)->firstOrFail(); // Cerca per 'email'
    });
    Route::apiResource('user', UserController::class)->only('show');
    
    // RUTES PROTEGIDES NOMÉS PER 'ADMIN'
    Route::middleware('CHECK-ROLEADMIN')->group(function () {
        Route::apiResource('user', UserController::class)->except('show');
    });

});