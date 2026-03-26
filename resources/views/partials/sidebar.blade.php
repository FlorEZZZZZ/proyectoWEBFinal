<div class="sidebar bg-light p-3">
    <ul class="list-unstyled">
        @if(auth()->user()->permissions->contains('view', 'usuarios.index'))
            <li><a href="{{ route('usuarios.index') }}">Usuarios</a></li>
        @endif

        @if(auth()->user()->permissions->contains('view', 'rolesadministrativos.index'))
            <li><a href="{{ route('rolesadministrativos.index') }}">Roles Administrativos</a></li>
        @endif

        @if(auth()->user()->permissions->contains('view', 'aprendices.index'))
            <li><a href="{{ route('aprendices.index') }}">Aprendices</a></li>
        @endif
    </ul>
</div>