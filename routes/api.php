<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

use App\Models\User;
use App\Http\Controllers\ComposerController;
use App\Http\Controllers\OeuvreController;
use App\Http\Controllers\RecordingController;

// Rutas de login para móviles
Route::post('/login', function (Request $request) {
    $request->validate([
        'email'       => 'required|email',
        'password'    => 'required',
        'device_name' => 'required|string',
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    return response()->json([
        'token' => $user->createToken($request->device_name)->plainTextToken,
    ]);
});

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', fn (Request $request) => $request->user());

    // Revoke the current token
    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    });

    // Composers
    Route::get('/composers', [ComposerController::class, 'index']);
    Route::get('/composers/{composer}', [ComposerController::class, 'show']);
    Route::post('/composers', [ComposerController::class, 'store']);
    Route::put('/composers/{composer}', [ComposerController::class, 'update']);
    Route::delete('/composers/{composer}', [ComposerController::class, 'destroy']);

    // Works
    Route::get('/works', [OeuvreController::class, 'index']);
    Route::get('/works/{oeuvre}', [OeuvreController::class, 'show']);
    Route::post('/works', [OeuvreController::class, 'store']);
    Route::put('/works/{oeuvre}', [OeuvreController::class, 'update']);
    Route::delete('/works/{oeuvre}', [OeuvreController::class, 'destroy']);

    // Recordings
    Route::get('/recordings', [RecordingController::class, 'index']);
    Route::get('/recordings/{recording}', [RecordingController::class, 'show']);
    Route::post('/recordings', [RecordingController::class, 'store']);
    Route::put('/recordings/{recording}', [RecordingController::class, 'update']);
    Route::delete('/recordings/{recording}', [RecordingController::class, 'destroy']);
});