<?php

namespace App\Http\Controllers;

use App\Models\GtvResidencias;
use Illuminate\Http\Request;

class GtvResidenciasController extends Controller
{

    public function show(GtvResidencias $gtvresidencia)
{
    return view('residencias.show', [
        'residencia' => $gtvresidencia
    ]);
}
    /**
     * Mostrar lista.
     */
    public function index()
    {
        $gtvresidencias = GtvResidencias::all();
        return view('residencias.index', compact('gtvresidencias'));
    }

    /**
     * Mostrar formulario crear.
     */
    public function create()
    {
        return view('residencias.create');
    }

    /**
     * Guardar nueva residencia.
     */
  public function store(Request $request)
{
    // Validaciones OPCIONALES (nada es requerido)
    $validated = $request->validate([
        'asesor_externo'         => 'nullable|string|max:50',
        'puesto_asesor_externo'  => 'nullable|string|max:50',
        'asesor_interno'         => 'nullable|string|max:50',
        'puesto_asesor_interno'  => 'nullable|string|max:50',
        'correo'                 => 'nullable|string|max:100',
        'seguro'                 => 'nullable|integer',
        'no_seguro'              => 'nullable|string|max:50',
        'coordinador'            => 'nullable|string|max:50',
        'aceptado'               => 'nullable',
        'impreso'                => 'nullable',
        'revisor_1'              => 'nullable|string|max:50',
        'revisor_2'              => 'nullable|string|max:50',
        'acreditado'             => 'nullable',
        'autoriza_asesor'        => 'nullable',
        'intermediario'          => 'nullable|string|max:50',
        'puesto_intermediario'   => 'nullable|string|max:50',
    ]);

    // Crear el registro
    GtvResidencias::create($validated);

    return redirect()->route('residencias.index')
    ->with('success', 'Residencia creada correctamente');
}

    /**
     * Mostrar formulario editar.
     */
    public function edit(GtvResidencias $gtvresidencia)
{
    return view('residencias.edit', compact('gtvresidencia'));
}
    

    /**
     * Actualizar registro.
     */
    public function update(Request $request, GtvResidencias $gtvresidencia)
{
    $validated = $request->validate([
        'asesor_externo'         => 'nullable|string|max:50',
        'puesto_asesor_externo'  => 'nullable|string|max:50',
        'asesor_interno'         => 'nullable|string|max:50',
        'puesto_asesor_interno'  => 'nullable|string|max:50',
        'correo'                 => 'nullable|string|max:100',
        'seguro'                 => 'nullable|integer',
        'no_seguro'              => 'nullable|string|max:50',
        'coordinador'            => 'nullable|string|max:50',
        'aceptado'               => 'nullable',
        'impreso'                => 'nullable',
        'revisor_1'              => 'nullable|string|max:50',
        'revisor_2'              => 'nullable|string|max:50',
        'acreditado'             => 'nullable',
        'autoriza_asesor'        => 'nullable',
        'intermediario'          => 'nullable|string|max:50',
        'puesto_intermediario'   => 'nullable|string|max:50',
    ]);

    $gtvresidencia->update($validated);

    return redirect()->route('residencias.index')
        ->with('success', 'Registro actualizado correctamente.');
}


    /**
     * Eliminar registro.
     */
    public function destroy(GtvResidencias $gtvresidencia)
    {
        $gtvresidencia->delete();
        return redirect()->route('residencias.index')
            ->with('success', 'Registro eliminado.');
    }
}
