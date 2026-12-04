<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard1');
});

Route::get('/dashboard2', function () {
    return view('dashboard1');
});

Route::get('/dashboard3', function () {
    return view('dashboard2
    ');
});

