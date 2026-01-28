<?php

use App\Http\Controllers\KehadiranController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::resource('kehadiran', KehadiranController::class);
