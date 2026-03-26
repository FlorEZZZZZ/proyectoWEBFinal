{{-- resources/views/centros/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Centros de Formación')

@section('content_header')
    <h1>Centros de Formación</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <a href="{{ route('centros.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nuevo Centro
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Código</th>
                        <th>Denominación</th>
                        <th>Dirección</th>
                        <th>Observaciones</th>
                        <th>Regional</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($centros as $centro)
                        <tr>
                            <td>{{ $centro->NIS }}</td>
                            <td>{{ $centro->Codigo }}</td>
                            <td>{{ $centro->Denominacion }}</td>
                            <td>{{ $centro->Direccion }}</td>
                            <td>{{ $centro->Observaciones ?? 'Sin observaciones' }}</td>
                            <td>{{ $centro->regionale?->Denominacion ?? 'N/A' }}</td>
                            <td>
                                <a href="{{ route('centros.show', $centro->NIS) }}" class="btn btn-sm btn-info" title="Ver">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('centros.edit', $centro->NIS) }}" class="btn btn-sm btn-warning"
                                    title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('centros.destroy', $centro->NIS) }}" method="POST"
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
                            <td colspan="7" class="text-center">No hay centros registrados</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3 d-flex justify-content-center">
                {{ $centros->links() }}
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
                        text: "¡No podrás revertir esto!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Sí, eliminar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: '{{ session('success') }}',
                    timer: 3000,
                    showConfirmButton: false
                });
            @endif
        });
    </script>
@stop
