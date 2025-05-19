<?php

use Illuminate\Support\Facades\Route;

Route::get('/{any}', function () {
    return view('app'); // blade file yang akan me-load Vue
})->where('any', '.*');
