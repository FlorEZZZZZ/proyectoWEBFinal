@extends('adminlte::page')

@section('title', 'Crear Usuario')

@section('content_header')
    <h1>Crear Usuario</h1>
@stop

@section('content')
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card card-primary">

    <div class="card-header">
        <h3 class="card-title">Formulario de Registro</h3>
    </div>

    <form action="{{ route('usuarios.store') }}" method="POST">
        @csrf

        <div class="card-body">

            <div class="form-group">
                <label>Nombre *</label>
                <input type="text" name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}" required>
                @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" required>
                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Contraseña *</label>
                <input type="password" name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    required>
                @error('password')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Confirmar Contraseña *</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Rol *</label>
                <select name="NIS" class="form-control @error('NIS') is-invalid @enderror" required>
                    <option value="">Seleccione un rol...</option>
                    @foreach($roles as $rol)
                        <option value="{{ $rol->NIS }}"
                            {{ old('NIS') == $rol->NIS ? 'selected' : '' }}>
                            {{ $rol->Descripcion }}
                        </option>
                    @endforeach
                </select>
                @error('NIS')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

        </div>

        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Guardar Usuario</button>
        </div>

    </form>
</div>
</div>
</div>
@stop

@include('sweetalert::alert')
