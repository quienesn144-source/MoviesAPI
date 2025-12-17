@extends('layouts.app')

@section('title', 'Editar Residencia')

@section('content')
<div class="container">
    <h1>Editar Residencia</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('residencias.update', $residencia->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Asesor Externo:</label>
            <input type="text" name="asesor_externo" class="form-control" value="{{ $residencia->asesor_externo }}">
        </div>

        <div class="mb-3">
            <label>Puesto Asesor Externo:</label>
            <input type="text" name="puesto_asesor_externo" class="form-control" value="{{ $residencia->puesto_asesor_externo }}">
        </div>

        <div class="mb-3">
            <label>Asesor Interno:</label>
            <input type="text" name="asesor_interno" class="form-control" value="{{ $residencia->asesor_interno }}">
        </div>

        <div class="mb-3">
            <label>Puesto Asesor Interno:</label>
            <input type="text" name="puesto_asesor_interno" class="form-control" value="{{ $residencia->puesto_asesor_interno }}">
        </div>

        <div class="mb-3">
            <label>Correo:</label>
            <input type="email" name="correo" class="form-control" value="{{ $residencia->correo }}">
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="seguro" value="1" class="form-check-input" id="seguroCheck" {{ $residencia->seguro ? 'checked' : '' }}>
            <label class="form-check-label" for="seguroCheck">Seguro</label>
        </div>

        <div class="mb-3">
            <label>No Seguro:</label>
            <input type="text" name="no_seguro" class="form-control" value="{{ $residencia->no_seguro }}">
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Residencia</button>
        <a href="{{ route('residencias.index') }}" class="btn btn-secondary">Volver al listado</a>
    </form>
</div>
@endsection
