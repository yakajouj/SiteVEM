<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('index');

Route::get('/decouverte', function () {
    return view('base/decouverte');
})->name('decouverte');

Route::get('/actualite', function () {
    return view('base/actualite');
})->name('actualite');
