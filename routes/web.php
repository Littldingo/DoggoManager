<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DogController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\FeedingPlan;


Route::get('/', [DogController::class, 'load']);
Route::get('/create', [DogController::class, 'load']);
Route::get('/feed/{id}', [FeedController::class, 'loadFeeding']);
Route::post('/dogs', [DogController::class, 'store']);
Route::post('/dogs/update', [DogController::class, 'edit']);
Route::post('/dogs/delete', [DogController::class, 'delete']);
Route::get('/dogs/feedingPlan', [FeedingPlan::class, 'load']);
Route::post('/feeding', [FeedingPlan::class, 'store'])
->name('feeding.store');

return view('/create');
