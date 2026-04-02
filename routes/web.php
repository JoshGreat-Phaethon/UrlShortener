<?php
use App\Http\Controllers\UrlController;


Route::get('/', function () {
    return view('welcome');
});


Route::post('/shorten', [UrlController::class, 'shorten']);
Route::get('/{shortCode}', [UrlController::class, 'goto']);