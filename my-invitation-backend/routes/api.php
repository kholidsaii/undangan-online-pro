<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\SettingsController;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/comments', [CommentController::class, 'index']);
Route::post('/comments', [CommentController::class, 'store']);
Route::post('/upload-music', [SettingsController::class, 'uploadMusic']);
Route::post('/upload-image', [SettingsController::class, 'uploadImage']);
// Route untuk simpan & ambil data undangan dinamis
Route::post('/settings', [SettingsController::class, 'saveSettings']); 
Route::get('/settings', [SettingsController::class, 'getSettings']);