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

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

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
                    @foreach($gtvresidencias as $residencia)
                        <tr>
                            <td>{{ $residencia->id }}</td>
                            <td>{{ $residencia->asesor_externo }}</td>
                            <td>{{ $residencia->puesto_asesor_externo }}</td>
                            <td>{{ $residencia->asesor_interno }}</td>
                            <td>{{ $residencia->puesto_asesor_interno }}</td>
                            <td>{{ $residencia->correo }}</td>
                            <td>{{ $residencia->seguro ? 'Sí' : 'No' }}</td>
                            <td>{{ $residencia->no_seguro }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('residencias.show', $residencia->id) }}" class="btn btn-sm btn-info" title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('residencias.edit', $residencia->id) }}" class="btn btn-sm btn-warning" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('residencias.destroy', $residencia->id) }}" method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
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
@endsection
