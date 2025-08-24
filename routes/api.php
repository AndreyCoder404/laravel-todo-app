<?php

use App\Http\Controllers\Api\TodoController;
use Illuminate\Support\Facades\Route;

// API маршруты для TODO (защищены Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('todos', TodoController::class);
});

// API аутентификация
Route::post('/login', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (\Illuminate\Support\Facades\Auth::attempt($request->only('email', 'password'))) {
        $token = $request->user()->createToken('todo-app')->plainTextToken;
        return response()->json(['token' => $token]);
    }

    return response()->json(['message' => 'Unauthorized'], 401);
});