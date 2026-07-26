<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

Route::get('/bank-sampah', function () {
    return view('bank-sampah');
})->name('bank-sampah');