<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExpenseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Authentication Routes
Route::post('register', [AuthController::class, 'register']);
 Route::post('login', [AuthController::class, 'login']);


// --- Protected Routes (Expense Tracker) ---
Route::middleware('auth:sanctum')->group(function(){
    // LOGOUT Route: Access only possible with a valid token
    Route::post('logout', [AuthController::class, 'logout']); // <-- NEW LINE
    Route::apiResource('expenses',ExpenseController::class);
});
