<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ResidenciasController;

Route::apiResource('residencias', ResidenciasController::class);
