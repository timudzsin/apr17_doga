<?php

use App\Http\Controllers\ThemeController;
use App\Http\Controllers\WordController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::get('/words', [WordController::class, 'index']);
Route::get('/words-of/{theme}', [WordController::class, 'wordsOfTheme']);
Route::get('/themes', [ThemeController::class, 'index']);

