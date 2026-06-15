<?php

use App\Http\Controllers\ChemicalOrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeightController;

// API นํ้าหนักเครื่องชั่ง->เว็บ
Route::post('/weights', [WeightController::class, 'store']);
Route::get('/weights/latest', [WeightController::class, 'latest']);

// API min-max
Route::get('/chemical-limits/{id}', [ChemicalOrderController::class, 'getChemicalLimits']);
