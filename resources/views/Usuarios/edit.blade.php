@extends('adminlte::page')

@section('title', 'Editar Usuario')

@section('content_header')
    <h1>Editar Usuario</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Modificar datos del usuario</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('usuarios.update', $usuario->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nombre</label>
                <input type="text" class="form-control" value="{{ $usuario->name }}" disabled>
            </div>

            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" name="email" value="{{ $usuario->email }}" class="form-control" required>
            </div>

            <hr>

            <h5>Cambiar contraseña (opcional)</h5>

            <div class="form-group">
                <label>Nueva contraseña</label>
                <input type="password" name="password" class="form-control">
            </div>

            <div class="form-group">
                <label>Confirmar contraseña</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>

            <button class="btn btn-primary">
                <i class="fas fa-save"></i> Guardar Cambios
            </button>

            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
                Cancelar
            </a>

        </form>

    </div>

</div>

@stop