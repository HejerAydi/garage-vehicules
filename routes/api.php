<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\VehiculeController;

Route::apiResource('vehicules', VehiculeController::class);