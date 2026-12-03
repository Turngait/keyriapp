<?php

use App\Http\Controllers\FieldController;
use Illuminate\Support\Facades\Route;

Route::prefix('fields')->group(function () {
    Route::post('/field', [FieldController::class, 'add']);
    Route::put('/field', [FieldController::class, 'edit']);
    Route::delete('/field', [FieldController::class, 'delete']);
});