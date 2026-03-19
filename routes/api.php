<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\CarroBebeController;

Route::get('/carros-bebe', [CarroBebeController::class, 'index']);

Route::get('/carros-bebe/{id}', [CarroBebeController::class, 'show']);

Route::post('/carros-bebe', [CarroBebeController::class, 'store']);

Route::put('/carros-bebe/{id}', [CarroBebeController::class, 'update']);

Route::patch('/carros-bebe/{id}', [CarroBebeController::class, 'updatePartial']);

Route::delete('/carros-bebe/{id}', [CarroBebeController::class, 'destroy']);
