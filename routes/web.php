<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GtvResidenciasController;




Route::get('/', fn () => redirect()->route('residencias.index'));

Route::resource('residencias', GtvResidenciasController::class);