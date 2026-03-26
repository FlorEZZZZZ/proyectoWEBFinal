@extends('adminlte::page')

@section('title', 'Editar EPS')

@section('content_header')
    <h1>Editar Registro de EPS</h1>
@stop

@section('content')

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">Formulario de Edición</h3>
                </div>

                <form action="{{ route('eps.update', $ep->NIS) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card-body">

                        <div class="form-group">
                            <label>Número Documento *</label>
                            <input type="number" class="form-control @error('NumDoc') is-invalid @enderror"
                                name="NumDoc" value="{{ old('NumDoc', $ep->NumDoc) }}" required>
                            @error('NumDoc')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Denominación *</label>
                            <input type="text" class="form-control @error('Denominacion') is-invalid @enderror"
                                name="Denominacion" value="{{ old('Denominacion', $ep->Denominacion) }}" required>
                            @error('Denominacion')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Observaciones</label>
                            <textarea class="form-control @error('Observaciones') is-invalid @enderror"
                                name="Observaciones" rows="3">{{ old('Observaciones', $ep->Observaciones) }}</textarea>
                            @error('Observaciones')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('eps.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-warning">Actualizar EPS</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

@stop

@include('sweetalert::alert')
