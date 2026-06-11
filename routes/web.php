<?php

declare(strict_types=1);

use App\Http\Controllers\ReadyController;
use Illuminate\Support\Facades\Route;

Route::get('/ready', ReadyController::class);

Route::get('/', function () {
    return view('welcome');
});
