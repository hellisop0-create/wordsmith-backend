<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json(['name' => 'Wordsmith Laravel API', 'status' => 'ok']);
});

Route::get('/admin-console', [\App\Http\Controllers\DatabaseConsoleController::class, 'index'])
    ->name('admin-console');
