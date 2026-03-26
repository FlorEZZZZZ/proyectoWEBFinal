@extends('adminlte::page')

@section('title', 'Editar Aprendiz')

@section('content_header')
<h1>Editar Aprendiz</h1>
@stop

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-warning">

            <div class="card-header">
                <h3 class="card-title">Modificar Información</h3>
            </div>

            <form action="{{ route('aprendices.update', $aprendice) }}" method="POST" class="form-guardar">
                @csrf
                @method('PUT')

                <div class="card-body">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Número de Documento *</label>
                                <input type="number" name="NumDoc"
                                    class="form-control @error('NumDoc') is-invalid @enderror"
                                    value="{{ old('NumDoc', $aprendice->NumDoc) }}" required>
                                @error('NumDoc')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tipo de Documento *</label>
                                <select name="tbl_tiposdocumentos_NIS"
                                    class="form-control @error('tbl_tiposdocumentos_NIS') is-invalid @enderror"
                                    required>
                                    <option value="">Seleccione...</option>
                                    @foreach ($tiposdoc as $tipo)
                                    <option value="{{ $tipo->NIS }}"
                                        {{ old('tbl_tiposdocumentos_NIS', $aprendice->tbl_tiposdocumentos_NIS) == $tipo->NIS ? 'selected' : '' }}>
                                        {{ $tipo->Denominacion }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('tbl_tiposdocumentos_NIS')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nombres *</label>
                                <input type="text" name="Nombres"
                                    class="form-control @error('Nombres') is-invalid @enderror"
                                    value="{{ old('Nombres', $aprendice->Nombres) }}" required>
                                @error('Nombres')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Apellidos *</label>
                                <input type="text" name="Apellidos"
                                    class="form-control @error('Apellidos') is-invalid @enderror"
                                    value="{{ old('Apellidos', $aprendice->Apellidos) }}" required>
                                @error('Apellidos')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Dirección *</label>
                        <textarea name="Direccion"
                            class="form-control @error('Direccion') is-invalid @enderror"
                            rows="2" required>{{ old('Direccion', $aprendice->Direccion) }}</textarea>
                        @error('Direccion')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Teléfono *</label>
                                <input type="tel" name="Telefono"
                                    class="form-control @error('Telefono') is-invalid @enderror"
                                    value="{{ old('Telefono', $aprendice->Telefono) }}" required>
                                @error('Telefono')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Sexo *</label>
                                <select name="tbl_sexos_NIS"
                                    class="form-control @error('tbl_sexos_NIS') is-invalid @enderror"
                                    required>
                                    <option value="">Seleccione...</option>
                                    @foreach ($sexos as $sexo)
                                    <option value="{{ $sexo->NIS }}"
                                        {{ old('tbl_sexos_NIS', $aprendice->tbl_sexos_NIS) == $sexo->NIS ? 'selected' : '' }}>
                                        {{ $sexo->Denominacion }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('tbl_sexos_NIS')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Correo Institucional *</label>
                                <input type="email" name="CorreoInstitucional"
                                    class="form-control @error('CorreoInstitucional') is-invalid @enderror"
                                    value="{{ old('CorreoInstitucional', $aprendice->CorreoInstitucional) }}" required>
                                @error('CorreoInstitucional')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Correo Personal *</label>
                                <input type="email" name="CorreoPersonal"
                                    class="form-control @error('CorreoPersonal') is-invalid @enderror"
                                    value="{{ old('CorreoPersonal', $aprendice->CorreoPersonal) }}" required>
                                @error('CorreoPersonal')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Fecha de Nacimiento *</label>
                        <input type="date" name="FechaNac"
                            class="form-control @error('FechaNac') is-invalid @enderror"
                            value="{{ old('FechaNac', $aprendice->FechaNac?->format('Y-m-d')) }}" required>
                        @error('FechaNac')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Programa de Formación *</label>
                                <select name="tbl_programasdeformacion_NIS"
                                    class="form-control @error('tbl_programasdeformacion_NIS') is-invalid @enderror"
                                    required>
                                    <option value="">Seleccione...</option>
                                    @foreach ($programas as $programa)
                                    <option value="{{ $programa->NIS }}"
                                        {{ old('tbl_programasdeformacion_NIS', $aprendice->tbl_programasdeformacion_NIS) == $programa->NIS ? 'selected' : '' }}>
                                        {{ $programa->Denominacion }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('tbl_programasdeformacion_NIS')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Centro de Formación *</label>
                                <select name="tbl_centrodeformacion_NIS"
                                    class="form-control @error('tbl_centrodeformacion_NIS') is-invalid @enderror"
                                    required>
                                    <option value="">Seleccione...</option>
                                    @foreach ($centros as $centro)
                                    <option value="{{ $centro->NIS }}"
                                        {{ old('tbl_centrodeformacion_NIS', $aprendice->tbl_centrodeformacion_NIS) == $centro->NIS ? 'selected' : '' }}>
                                        {{ $centro->Denominacion }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('tbl_centrodeformacion_NIS')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>EPS *</label>
                        <select name="tbl_eps_NIS"
                            class="form-control @error('tbl_eps_NIS') is-invalid @enderror"
                            required>
                            <option value="">Seleccione...</option>
                            @foreach ($listaEps as $epsItem)
                            <option value="{{ $epsItem->NIS }}"
                                {{ old('tbl_eps_NIS', $aprendice->tbl_eps_NIS) == $epsItem->NIS ? 'selected' : '' }}>
                                {{ $epsItem->Denominacion }}
                            </option>
                            @endforeach
                        </select>
                        @error('tbl_eps_NIS')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('aprendices.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-warning">Actualizar Aprendiz</button>
                </div>

            </form>
        </div>
    </div>
</div>

@stop

@include('sweetalert::alert')

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.form-guardar').forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!form.checkValidity()) return;
                e.preventDefault();
                Swal.fire({
                    title: '¿Actualizar aprendiz?',
                    text: "Se guardarán los cambios realizados.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, actualizar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    });
</script>
@stop
