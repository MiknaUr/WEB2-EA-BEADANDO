<?php

use App\Http\Controllers\AdatbazisController;
use App\Http\Controllers\DiagramController;
use App\Http\Controllers\FooldalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FooldalController::class, 'index'])->name('home');
Route::get('/adatbazis', [AdatbazisController::class, 'index']);
Route::get('/diagram', [DiagramController::class, 'index']);
