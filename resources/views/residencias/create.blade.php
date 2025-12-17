@extends('layouts.app')

@section('title', 'Crear Residencia')

@section('content')
<div class="container">
    <h1>Crear Residencia</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('residencias.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Asesor Externo:</label>
            <input type="text" name="asesor_externo" class="form-control">
        </div>

        <div class="mb-3">
            <label>Puesto Asesor Externo:</label>
            <input type="text" name="puesto_asesor_externo" class="form-control">
        </div>

        <div class="mb-3">
            <label>Asesor Interno:</label>
            <input type="text" name="asesor_interno" class="form-control">
        </div>

        <div class="mb-3">
            <label>Puesto Asesor Interno:</label>
            <input type="text" name="puesto_asesor_interno" class="form-control">
        </div>

        <div class="mb-3">
            <label>Correo:</label>
            <input type="email" name="correo" class="form-control">
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="seguro" value="1" class="form-check-input" id="seguroCheck">
            <label class="form-check-label" for="seguroCheck">Seguro</label>
        </div>

        <div class="mb-3">
            <label>No Seguro:</label>
            <input type="text" name="no_seguro" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Guardar Residencia</button>
        <a href="{{ route('residencias.index') }}" class="btn btn-secondary">Volver al listado</a>
    </form>
</div>
@endsection
