<?php

namespace App\Http\Controllers;

use App\Models\GtvResidencias;
use Illuminate\Http\Request;

class GtvResidenciasController extends Controller
{
    /**
     * Mostrar listado.
     */
    public function index()
    {
        $gtvresidencias = GtvResidencias::all();
        return view('residencias.index', compact('gtvresidencias'));
    }

    /**
     * Mostrar formulario de creación.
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
        $data = $request->validate([
            'asesor_externo'        => 'nullable|string|max:100',
            'puesto_asesor_externo' => 'nullable|string|max:100',
            'asesor_interno'        => 'nullable|string|max:100',
            'puesto_asesor_interno' => 'nullable|string|max:100',
            'correo'                => 'nullable|email|max:150',
            'seguro'                => 'required|boolean',
            'no_seguro'             => 'nullable|string|max:100',
            'coordinador'           => 'nullable|string|max:100',
            'aceptado'              => 'nullable|boolean',
            'impreso'               => 'nullable|boolean',
            'acreditado'            => 'nullable|boolean',
            'autoriza_asesor'       => 'nullable|boolean',
            'revisor_1'             => 'nullable|string|max:100',
            'revisor_2'             => 'nullable|string|max:100',
            'intermediario'         => 'nullable|string|max:100',
            'puesto_intermediario'  => 'nullable|string|max:100',
        ]);

        // Normalizar booleanos
        $data['aceptado'] = $request->boolean('aceptado');
        $data['impreso'] = $request->boolean('impreso');
        $data['acreditado'] = $request->boolean('acreditado');
        $data['autoriza_asesor'] = $request->boolean('autoriza_asesor');
        $data['seguro'] = $request->boolean('seguro');

        // Si no tiene seguro → borrar número
        if (!$data['seguro']) {
            $data['no_seguro'] = null;
        }

        GtvResidencias::create($data);

        return redirect()
            ->route('residencias.index')  // ← CORREGIDO
            ->with('success', 'Residencia creada correctamente.');
    }

    /**
     * Mostrar un registro.
     */
    public function show(GtvResidencias $residencia)
    {
        return view('residencias.show', compact('residencia'));
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(GtvResidencias $residencia)
    {
        return view('residencias.edit', compact('residencia'));
    }

    /**
     * Actualizar registro.
     */
    public function update(Request $request, GtvResidencias $residencia)
    {
        $data = $request->validate([
            'asesor_externo'        => 'nullable|string|max:100',
            'puesto_asesor_externo' => 'nullable|string|max:100',
            'asesor_interno'        => 'nullable|string|max:100',
            'puesto_asesor_interno' => 'nullable|string|max:100',
            'correo'                => 'nullable|email|max:150',
            'seguro'                => 'nullable|boolean',
            'no_seguro'             => 'nullable|string|max:100',
            'coordinador'           => 'nullable|string|max:100',
            'aceptado'              => 'nullable|boolean',
            'impreso'               => 'nullable|boolean',
            'acreditado'            => 'nullable|boolean',
            'autoriza_asesor'       => 'nullable|boolean',
            'revisor_1'             => 'nullable|string|max:100',
            'revisor_2'             => 'nullable|string|max:100',
            'intermediario'         => 'nullable|string|max:100',
            'puesto_intermediario'  => 'nullable|string|max:100',
        ]);

        $data['seguro'] = $request->boolean('seguro');
        $data['aceptado'] = $request->boolean('aceptado');
        $data['impreso'] = $request->boolean('impreso');
        $data['acreditado'] = $request->boolean('acreditado');
        $data['autoriza_asesor'] = $request->boolean('autoriza_asesor');

        if (!$data['seguro']) {
            $data['no_seguro'] = null;
        }

        $residencia->update($data);

        return redirect()
            ->route('residencias.index')  // ← CORREGIDO
            ->with('success', 'Residencia actualizada correctamente.');
    }

    /**
     * Eliminar registro.
     */
    public function destroy(GtvResidencias $residencia)
    {
        $residencia->delete();

        return redirect()
            ->route('residencias.index')  // ← CORREGIDO
            ->with('success', 'Residencia eliminada correctamente.');
    }
}
