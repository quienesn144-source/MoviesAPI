@extends('layouts.app')

@section('title', 'Editar Residencia')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Editar Residencia</h4>
                </div>
                <div class="card-body">
                    
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>¡Error!</strong> Corrige lo siguiente:
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('residencias.update', $gtvresidencia->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Asesor Externo</label>
                                <input type="text" class="form-control bg-light" 
                                       value="{{ $gtvresidencia->asesor_externo }}" readonly>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Puesto Asesor Externo</label>
                                <input type="text" class="form-control bg-light" 
                                       value="{{ $gtvresidencia->puesto_asesor_externo }}" readonly>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label class="form-label">Asesor Interno</label>
                            <input type="text" name="asesor_interno"
                                   class="form-control"
                                   value="{{ old('asesor_interno', $gtvresidencia->asesor_interno) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Puesto Asesor Interno</label>
                            <input type="text" name="puesto_asesor_interno"
                                   class="form-control"
                                   value="{{ old('puesto_asesor_interno', $gtvresidencia->puesto_asesor_interno) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Correo</label>
                            <input type="text" name="correo"
                                   class="form-control"
                                   value="{{ old('correo', $gtvresidencia->correo) }}">
                        </div>

                        <div class="alert alert-info">
                            <strong>Nota:</strong> Los datos bloqueados no pueden modificarse.
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('residencias.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                            <button type="submit" class="btn btn-warning">Actualizar</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
