@extends('adminlte::page')

@section('title', 'Detalle EPS')

@section('content_header')
    <h1>Detalle de la EPS</h1>
@stop

@section('content')
    <div class="card">

        <div class="card-header">
            <h3 class="card-title">{{ $ep->Denominacion }}</h3>
        </div>

        <div class="card-body">

            <p><strong>NIS:</strong> {{ $ep->NIS }}</p>
            <p><strong>Número Documento:</strong> {{ $ep->NumDoc }}</p>
            <p><strong>Denominación:</strong> {{ $ep->Denominacion }}</p>
            <p><strong>Observaciones:</strong> {{ $ep->Observaciones ?? 'N/A' }}</p>

            <hr>

            <p><strong>Fecha de Creación:</strong>
                {{ $ep->created_at ? $ep->created_at->format('d-m-Y H:i:s') : 'N/A' }}
            </p>
            <p><strong>Última Actualización:</strong>
                {{ $ep->updated_at ? $ep->updated_at->format('d-m-Y H:i:s') : 'N/A' }}
            </p>

        </div>

        <div class="card-footer">
            <a href="{{ route('eps.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
            <a href="{{ route('eps.edit', $ep->NIS) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Editar
            </a>
        </div>

    </div>
@stop

@include('sweetalert::alert')
