<?php

use App\Http\Controllers\AdatbazisController;
use App\Http\Controllers\DiagramController;
use App\Http\Controllers\FooldalController;
use App\Http\Controllers\PilotaApiController;
use App\Http\Controllers\PilotaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FooldalController::class, 'index'])->name('home');
Route::get('/adatbazis', [AdatbazisController::class, 'index']);
Route::get('/diagram', [DiagramController::class, 'index']);
Route::resource('crud', PilotaController::class)->parameters(['crud' => 'pilota'])->except(['show'])->middleware('admin');

Route::view('/react', 'react');

Route::get('/api/pilotak', [PilotaApiController::class, 'index']);
Route::get('/api/pilotak/{pilota}', [PilotaApiController::class, 'show']);
Route::middleware('auth')->group(function () {
    Route::post('/api/pilotak', [PilotaApiController::class, 'store']);
    Route::put('/api/pilotak/{pilota}', [PilotaApiController::class, 'update']);
    Route::delete('/api/pilotak/{pilota}', [PilotaApiController::class, 'destroy']);
});
