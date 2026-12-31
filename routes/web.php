<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('flipplay');
});

Route::get('/discover', function () {
    return view('vibe-grid');
});
