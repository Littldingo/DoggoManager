<?php
use App\Http\Controllers\DogController;
use App\Http\Controllers\FeedingPlan;
use App\Http\Controllers\FilesController;
use Illuminate\Support\Facades\Route;


Route::get('/dogs', [DogController::class, 'index']);
Route::post('/dogs', [DogController::class, 'store']);
Route::get('/feed', [FeedingPlan::class, 'load']);
Route::get('/pic', [FilesController::class, 'load']);
