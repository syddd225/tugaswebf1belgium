<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/tickets', function () {
    return view('tickets');
})->name('tickets');

Route::get('/circuit', function () {
    return view('circuit');
})->name('circuit');

Route::get('/guide', function () {
    return view('guide');
})->name('guide');