<?php

use App\Http\Controllers\FooldalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FooldalController::class, 'index'])->name('home');
