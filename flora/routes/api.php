<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/test', function (Request $request) {
    return 'Hello world';
});

require __DIR__.'/fields/api-fields.php';