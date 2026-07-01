<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GeminiController;

Route::get('/', function () {
    return view('chat');
});

Route::post('/preguntar', [GeminiController::class,'preguntar']);