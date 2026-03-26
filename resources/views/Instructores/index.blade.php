@extends('adminlte::page')

@section('title', 'Listado de Instructores')

@section('content_header')
    <h1>Instructores</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <a href="{{ route('instructores.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nuevo Instructor
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Documento</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Teléfono</th>
                        <th>Correo Institucional</th>
                        <th>Tipo Documento</th>
                        <th>EPS</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($instructores as $instructor)
                        <tr>
                            <td>{{ $instructor->NIS }}</td>
                            <td>{{ $instructor->NumDoc }}</td>
                            <td>{{ $instructor->Nombres }}</td>
                            <td>{{ $instructor->Apellidos }}</td>
                            <td>{{ $instructor->Telefono }}</td>
                            <td>{{ $instructor->CorreoInstitucional }}</td>
                            <td>{{ $instructor->tiposdocumento->Denominacion ?? 'N/A' }}</td>
                            <td>{{ $instructor->eps->Denominacion ?? 'N/A' }}</td>
                            <td>
                                <a href="{{ route('instructores.show', $instructor->NIS) }}" class="btn btn-sm btn-info" title="Ver">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('instructores.edit', $instructor->NIS) }}" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('instructores.destroy', $instructor->NIS) }}" method="POST"
                                    style="display: inline;" class="form-eliminar">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">No hay instructores registrados</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3 d-flex justify-content-center">
                {{ $instructores->links() }}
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
                    text: "El instructor será eliminado del sistema.",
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
