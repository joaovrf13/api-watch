<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {});

Route::get('monitors', function () {
    return view('monitors');
});
