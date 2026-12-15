<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RecipeController;

Route::get('/resep', [RecipeController::class, 'index']);
Route::get('/resep/cari', [RecipeController::class, 'search']);
Route::get('/resep/{id}', [RecipeController::class, 'show']);
Route::post('/resep', [RecipeController::class, 'store']);
Route::put('/resep/{id}', [RecipeController::class, 'update']);
Route::patch('/resep/{id}', [RecipeController::class, 'update']);
Route::delete('/resep/{id}', [RecipeController::class, 'destroy']);
