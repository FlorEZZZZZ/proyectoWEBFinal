@extends('adminlte::page')

@section('title', 'Tipos de Documento')

@section('content_header')
    <h1>Tipos de Documento</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header">
        <a href="{{ route('tiposdocumento.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Tipo de Documento
        </a>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Denominación</th>
                    <th>Observaciones</th>
                    <th width="150">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tipos as $tipo)
                    <tr>
                        <td>{{ $tipo->NIS }}</td>
                        <td>{{ $tipo->Denominacion }}</td>
                        <td>{{ $tipo->Observaciones ?? '-' }}</td>
                        <td>
                            <a href="{{ route('tiposdocumento.show', $tipo->NIS) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('tiposdocumento.edit', $tipo->NIS) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('tiposdocumento.destroy', $tipo->NIS) }}"
                                method="POST" style="display:inline;" class="form-eliminar">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No hay tipos de documento registrados</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3 d-flex justify-content-center">
            {{ $tipos->links() }}
        </div>
    </div>
</div>

@stop

@include('sweetalert::alert')

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.form-eliminar').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Este tipo de documento será eliminado.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });
});
</script>
@stop
