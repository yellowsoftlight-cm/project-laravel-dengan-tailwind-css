<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/bebas', function () {
    return view('bebas');
})->name('bebas');

Route::get('/reports', function () {
    return view('reports');
})->name('reports');
