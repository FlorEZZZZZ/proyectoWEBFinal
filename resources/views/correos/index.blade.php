@extends('adminlte::page')

@section('title', 'Enviar Correo')

@section('content_header')
    <h1>Enviar Correo Electrónico</h1>
@stop

@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card card-primary">

    <div class="card-header">
        <h3 class="card-title">Redactar mensaje</h3>
    </div>

    <form action="{{ route('correos.send') }}" method="POST" class="form-guardar">
        @csrf

        <div class="card-body">

            <div class="form-group">
                <label>Destinatario *</label>
                <input type="email" name="destinatario"
                    class="form-control @error('destinatario') is-invalid @enderror"
                    value="{{ old('destinatario') }}"
                    placeholder="ejemplo@correo.com" required>
                @error('destinatario')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Asunto *</label>
                <input type="text" name="asunto"
                    class="form-control @error('asunto') is-invalid @enderror"
                    value="{{ old('asunto') }}"
                    placeholder="Asunto del correo" required>
                @error('asunto')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Mensaje *</label>
                <textarea name="cuerpo" rows="8"
                    class="form-control @error('cuerpo') is-invalid @enderror"
                    placeholder="Escribe el mensaje aquí..." required>{{ old('cuerpo') }}</textarea>
                @error('cuerpo')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

        </div>

        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-paper-plane"></i> Enviar Correo
            </button>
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
                title: '¿Enviar correo?',
                text: "El mensaje será enviado al destinatario.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, enviar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });
});
</script>
@stop