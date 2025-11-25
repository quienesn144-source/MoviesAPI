@extends('layouts.app')

@section('title', 'Residencias')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2>Residencias</h2>
        </div>
        <div class="col text-end">
            <a href="{{ route('residencias.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nueva Residencia
            </a>
        </div>
    </div>

    <!-- Mensajes -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tabla -->
    <div class="card">
        <div class="card-body">
            @if($gtvresidencias->count())
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Asesor externo</th>
                                <th>Puesto asesor externo</th>
                                <th>Asesor interno</th>
                                <th>Puesto asesor interno</th>
                                <th>Correo</th>
                                <th>Seguro</th>
                                <th>No. seguro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($gtvresidencias as $residencias)
                                <tr>
                                    <td>{{ $residencias->id }}</td>
                                    <td>{{ $residencias->asesor_externo }}</td>
                                    <td>{{ $residencias->puesto_asesor_externo }}</td>
                                    <td>{{ $residencias->asesor_interno }}</td>
                                    <td>{{ $residencias->puesto_asesor_interno }}</td>
                                    <td>{{ $residencias->correo }}</td>
                                    <td>{{ $residencias->seguro }}</td>
                                    <td>{{ $residencias->no_seguro }}</td>

                                    <!-- ACCIONES -->
                                    <td>
                                        <div class="btn-group" role="group">

                                            <!-- Ver -->
                                            <a href="{{ route('residencias.show', $residencias->id) }}" 
                                               class="btn btn-sm btn-info"
                                               title="Ver detalle">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <!-- Editar -->
                                            <a href="{{ route('residencias.edit', $residencias->id) }}" 
                                               class="btn btn-sm btn-warning"
                                               title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <!-- Eliminar -->
                                            <form action="{{ route('residencias.destroy', $residencias->id) }}" 
                                                  method="POST" 
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-danger" 
                                                        title="Eliminar"
                                                        onclick="return confirm('¿Está seguro de eliminar esta residencia?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> No hay residencias registradas.
                    <a href="{{ route('residencias.create') }}">Crear la primera</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
