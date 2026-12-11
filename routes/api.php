<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ComposerController;
use App\Http\Controllers\OeuvreController;
use App\Http\Controllers\RecordingController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::prefix('api')->group(function() {
Route::get('/composers', [ComposerController::class, 'index']);
Route::get('/composers/{composer}', [ComposerController::class, 'show']);
Route::post('/composers', [ComposerController::class, 'store']);
Route::put('/composers/{composer}', [ComposerController::class, 'update']);
Route::delete('/composers/{composer}', [ComposerController::class, 'destroy']);

Route::get('/works', [OeuvreController::class, 'index']);
Route::get('/works/{oeuvre}', [OeuvreController::class, 'show']);
Route::post('/works', [OeuvreController::class, 'store']);
Route::put('/works/{oeuvre}', [OeuvreController::class, 'update']);
Route::delete('/works/{oeuvre}', [OeuvreController::class, 'destroy']);

Route::get('/recordings', [RecordingController::class, 'index']);
Route::get('/recordings/{recording}', [RecordingController::class, 'show']);
Route::post('/recordings', [RecordingController::class, 'store']);
Route::put('/recordings/{recording}', [RecordingController::class, 'update']);
Route::delete('/recordings/{recording}', [RecordingController::class, 'destroy']);
// });
