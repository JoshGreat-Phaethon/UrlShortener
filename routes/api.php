<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/shorten', [\App\Http\Controllers\UrlController::class, 'shorten']);
Route::get('/{shortCode}', [\App\Http\Controllers\UrlController::class, 'goto']);