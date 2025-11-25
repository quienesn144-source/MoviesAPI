<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GtvResidenciasController;

/*
|--------------------------------------------------------------------------
| Página principal
|--------------------------------------------------------------------------
| Redirige a la lista de residencias al entrar a movies.test/
*/

Route::get('/', function () {
    return redirect()->route('residencias.index');
});

/*
|--------------------------------------------------------------------------
| RUTAS CRUD DE RESIDENCIAS
|--------------------------------------------------------------------------
*/

Route::prefix('residencias')->name('residencias.')->group(function () {

    // LISTAR
    Route::get('/', [GtvResidenciasController::class, 'index'])
        ->name('index');

    // CREAR
    Route::get('/create', [GtvResidenciasController::class, 'create'])
        ->name('create');

    // GUARDAR
    Route::post('/', [GtvResidenciasController::class, 'store'])
        ->name('store');

    // MOSTRAR UNA RESIDENCIA (OPCIÓN 1: Model Binding)
    Route::get('/{gtvresidencia}', [GtvResidenciasController::class, 'show'])
        ->name('show');

    // EDITAR
    Route::get('/{gtvresidencia}/edit', [GtvResidenciasController::class, 'edit'])
        ->name('edit');

    // ACTUALIZAR
    Route::put('/{gtvresidencia}', [GtvResidenciasController::class, 'update'])
        ->name('update');

    // ELIMINAR
    Route::delete('/{gtvresidencia}', [GtvResidenciasController::class, 'destroy'])
        ->name('destroy');
});

