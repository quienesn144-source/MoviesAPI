@extends('layouts.app')

@section('title', 'Detalle de Residencia')

@section('content')
<div class="container">
    <h1>Detalle de Residencia</h1>

    <div class="card mb-3">
        <div class="card-header">
            Residencia #{{ $residencia->id }}
        </div>
        <div class="card-body">
            <p><strong>Asesor Externo:</strong> {{ $residencia->asesor_externo ?? '-' }}</p>
            <p><strong>Puesto Asesor Externo:</strong> {{ $residencia->puesto_asesor_externo ?? '-' }}</p>
            <p><strong>Asesor Interno:</strong> {{ $residencia->asesor_interno ?? '-' }}</p>
            <p><strong>Puesto Asesor Interno:</strong> {{ $residencia->puesto_asesor_interno ?? '-' }}</p>
            <p><strong>Correo:</strong> {{ $residencia->correo ?? '-' }}</p>
            <p><strong>Seguro:</strong> {{ $residencia->seguro ? 'Sí' : 'No' }}</p>
            <p><strong>No. Seguro:</strong> {{ $residencia->no_seguro ?? '-' }}</p>
            <p><strong>Coordinador:</strong> {{ $residencia->coordinador ?? '-' }}</p>

            <p><strong>Estados:</strong></p>
            <ul>
                <li>Aceptado: {{ $residencia->aceptado ? 'Sí' : 'No' }}</li>
                <li>Impreso: {{ $residencia->impreso ? 'Sí' : 'No' }}</li>
                <li>Acreditado: {{ $residencia->acreditado ? 'Sí' : 'No' }}</li>
                <li>Autoriza Asesor: {{ $residencia->autoriza_asesor ? 'Sí' : 'No' }}</li>
            </ul>

            <p><strong>Revisores:</strong></p>
            <ul>
                <li>Revisor 1: {{ $residencia->revisor_1 ?? '-' }}</li>
                <li>Revisor 2: {{ $residencia->revisor_2 ?? '-' }}</li>
            </ul>

            <p><strong>Intermediario:</strong> {{ $residencia->intermediario ?? '-' }}</p>
            <p><strong>Puesto Intermediario:</strong> {{ $residencia->puesto_intermediario ?? '-' }}</p>
        </div>
        <div class="card-footer">
            <a href="{{ route('residencias.index') }}" class="btn btn-secondary">Volver al listado</a>
            <a href="{{ route('residencias.edit', $residencia->id) }}" class="btn btn-warning">Editar</a>

            <form action="{{ route('residencias.destroy', $residencia->id) }}" method="POST" class="d-inline delete-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Eliminar</button>
            </form>
        </div>
    </div>
</div>
@endsection
