<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/load', function () {
    return view('pages.load');
});

Route::get('/record', function () {
    return view('pages.record');
});