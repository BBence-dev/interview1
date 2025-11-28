<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\UrlShortenerController;

Route::get('/', [UrlShortenerController::class, 'index'])->name('shortener.index');
Route::post('/shorten', [UrlShortenerController::class, 'shorten'])->name('shortener.shorten');
Route::get('/url/{code}', [UrlShortenerController::class, 'show'])->name('shortener.show');

// valódi rövid link
Route::get('/r/{code}', [UrlShortenerController::class, 'redirect'])->name('shortener.redirect');
