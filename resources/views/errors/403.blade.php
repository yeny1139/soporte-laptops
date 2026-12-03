@extends('layouts.app')

@section('title', '403 Acceso Denegado — Soporte Laptops')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-6">
        <div class="card border-danger shadow-sm">
            <div class="card-body text-center p-5">
                <div class="display-1 fw-bold text-danger mb-2">403</div>
                <h4 class="fw-bold mb-3">Acceso Denegado</h4>
                <p class="text-muted mb-3">
                    {{ $exception->getMessage() ?: 'No tienes permiso para acceder a esta sección o realizar esta acción.' }}
                </p>
                <p class="mb-4">
                    Tu rol actual es:
                    <span class="badge bg-dark">{{ auth()->user()?->nombreRol() }}</span>
                </p>
                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                    <i class="bi bi-house-door me-1"></i>Volver al inicio
                </a>
            </div>
        </div>
    </div>
</div>
@endsection