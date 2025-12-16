<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GtvResidencias;

class ResidenciasController extends Controller
{
    /**
     * Listar todas las residencias
     */
    public function index()
    {
        return response()->json(GtvResidencias::all(), 200);
    }

    /**
     * Crear una nueva residencia
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'asesor_externo'            => 'nullable|string|max:255',
            'puesto_asesor_externo'     => 'nullable|string|max:255',
            'asesor_interno'            => 'nullable|string|max:255',
            'puesto_asesor_interno'     => 'nullable|string|max:255',
            'correo'                    => 'nullable|email|max:255',
            'seguro'                    => 'nullable|string|max:255',
            'no_seguro'                 => 'nullable|string|max:255',
            'coordinador'               => 'nullable|string|max:255',
            'aceptado'                  => 'nullable|boolean',
            'impreso'                   => 'nullable|boolean',
            'revisor_1'                 => 'nullable|string|max:255',
            'revisor_2'                 => 'nullable|string|max:255',
            'acreditado'                => 'nullable|boolean',
            'autoriza_asesor'           => 'nullable|boolean',
            'intermediario'             => 'nullable|string|max:255',
            'puesto_intermediario'      => 'nullable|string|max:255',
        ]);

        $residencia = GtvResidencias::create($data);

        return response()->json([
            'message' => 'Residencia creada correctamente',
            'data'    => $residencia
        ], 201);
    }

    /**
     * Mostrar una residencia por ID
     */
    public function show($id)
    {
        $residencia = GtvResidencias::find($id);

        if (!$residencia) {
            return response()->json([
                'message' => 'Residencia no encontrada'
            ], 404);
        }

        return response()->json($residencia, 200);
    }

    /**
     * Actualizar una residencia
     */
    public function update(Request $request, $id)
    {
        $residencia = GtvResidencias::find($id);

        if (!$residencia) {
            return response()->json([
                'message' => 'Residencia no encontrada'
            ], 404);
        }

        $data = $request->validate([
            'asesor_externo'            => 'nullable|string|max:255',
            'puesto_asesor_externo'     => 'nullable|string|max:255',
            'asesor_interno'            => 'nullable|string|max:255',
            'puesto_asesor_interno'     => 'nullable|string|max:255',
            'correo'                    => 'nullable|email|max:255',
            'seguro'                    => 'nullable|string|max:255',
            'no_seguro'                 => 'nullable|string|max:255',
            'coordinador'               => 'nullable|string|max:255',
            'aceptado'                  => 'nullable|boolean',
            'impreso'                   => 'nullable|boolean',
            'revisor_1'                 => 'nullable|string|max:255',
            'revisor_2'                 => 'nullable|string|max:255',
            'acreditado'                => 'nullable|boolean',
            'autoriza_asesor'           => 'nullable|boolean',
            'intermediario'             => 'nullable|string|max:255',
            'puesto_intermediario'      => 'nullable|string|max:255',
        ]);

        $residencia->update($data);

        return response()->json([
            'message' => 'Residencia actualizada correctamente',
            'data'    => $residencia
        ], 200);
    }

    /**
     * Eliminar una residencia
     */
    public function destroy($id)
    {
        $residencia = GtvResidencias::find($id);

        if (!$residencia) {
            return response()->json([
                'message' => 'Residencia no encontrada'
            ], 404);
        }

        $residencia->delete();

        return response()->json([
            'message' => 'Residencia eliminada correctamente'
        ], 200);
    }
}
