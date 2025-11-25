@extends('layouts.app')

@section('title', 'Nueva Residencia')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Nueva Residencia</h4>
                </div>

                <div class="card-body">

                    {{-- ERRORES --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>¡Error!</strong> Por favor corrige los siguientes errores:
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('residencias.store') }}" method="POST">
                        @csrf

                        {{-- ASESOR EXTERNO --}}
                        <div class="mb-3">
                            <label class="form-label">Asesor Externo</label>
                            <input type="text" name="asesor_externo" class="form-control" value="{{ old('asesor_externo') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Puesto Asesor Externo</label>
                            <input type="text" name="puesto_asesor_externo" class="form-control" value="{{ old('puesto_asesor_externo') }}">
                        </div>

                        {{-- ASESOR INTERNO --}}
                        <div class="mb-3">
                            <label class="form-label">Asesor Interno</label>
                            <input type="text" name="asesor_interno" class="form-control" value="{{ old('asesor_interno') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Puesto Asesor Interno</label>
                            <input type="text" name="puesto_asesor_interno" class="form-control" value="{{ old('puesto_asesor_interno') }}">
                        </div>

                        {{-- DATOS ADICIONALES --}}
                        <div class="mb-3">
                            <label class="form-label">Correo</label>
                            <input type="email" name="correo" class="form-control" value="{{ old('correo') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Seguro</label>
                            <input type="number" name="seguro" class="form-control" value="{{ old('seguro') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Número de Seguro</label>
                            <input type="text" name="no_seguro" class="form-control" value="{{ old('no_seguro') }}">
                        </div>

                        <button type="submit" class="btn btn-success w-100">Guardar</button>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
