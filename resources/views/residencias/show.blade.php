@extends('layouts.app')

@section('title', 'Detalle de Residencia')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Detalle de Residencia</h4>
                    <div>
                        <a href="{{ route('residencias.edit', $residencia->id) }}"
                           class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <a href="{{ route('residencias.index') }}" 
                           class="btn btn-sm btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th class="bg-light" width="40%">Asesor Externo</th>
                                        <td>
                                            <span class="badge bg-primary fs-6">{{ $residencia->asesor_externo }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Asesor Interno</th>
                                        <td>
                                            <span class="badge bg-success fs-6">{{ $residencia->asesor_interno }}</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th class="bg-light" width="40%">Creado</th>
                                        <td>{{ $residencia->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Actualizado</th>
                                        <td>{{ $residencia->updated_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-3">
                        <h5 class="border-bottom pb-2">Nombre de la Residencia</h5>
                        <p class="lead">{{ $residencia->asesor_externo }}</p>
                    </div>

                    <div class="mt-3">
                        <h5 class="border-bottom pb-2">Objetivo de Residencia</h5>
                        <p class="text-justify">{{ $residencia->asesor_interno }}</p>
                    </div>

                    <div class="mt-4 border-top pt-3">
                        <form action="{{ route('residencias.destroy', $residencia->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('¿Está seguro de eliminar esta residencia?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Eliminar Residencia
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
