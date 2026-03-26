@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Asignar permisos a {{ $usuario->name }}</h2>

    <form action="{{ route('usuarios.updatePermissions', $usuario->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label><input type="checkbox" name="permissions[]" value="usuarios.index"
        {{ $usuario->permissions->contains('view', 'usuarios.index') ? 'checked' : '' }}> Usuarios</label>

    <label><input type="checkbox" name="permissions[]" value="rolesadministrativos.index"
        {{ $usuario->permissions->contains('view', 'rolesadministrativos.index') ? 'checked' : '' }}> Roles Administrativos</label>

    <label><input type="checkbox" name="permissions[]" value="aprendices.index"
        {{ $usuario->permissions->contains('view', 'aprendices.index') ? 'checked' : '' }}> Aprendices</label>

    <button type="submit">Guardar permisos</button>
</form>
</div>
@endsection