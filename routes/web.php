<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/terbaru', function () {
    return view('terbaru');
})->name('terbaru');

Route::get('/teknologi', function () {
    return view('teknologi');
})->name('teknologi');
