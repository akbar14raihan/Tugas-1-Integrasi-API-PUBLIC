<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FootballController;

Route::get('/', [FootballController::class, 'index']);
Route::post('/search', [FootballController::class, 'search']);
Route::get('/team/{id}', [FootballController::class, 'showTeam']);
Route::get('/autocomplete', [FootballController::class, 'autocomplete']);