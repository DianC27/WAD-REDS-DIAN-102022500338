<?php

use App\Http\Controllers\PelatihController;

Route::get('/', [PelatihController::class, 'index']);
Route::post('/store', [PelatihController::class, 'store']);
Route::post('/update', [PelatihController::class, 'update']);
Route::get('/delete/{id}', [PelatihController::class, 'destroy']);