@extends('layouts.app')

@section('title', 'Ficha del Técnico — Soporte Laptops')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0">{{ $tecnico->apellidos }}, {{ $tecnico->nombres }}</h3>
        <div class="d-flex align-items-center gap-2 mt-1">
            <span class="text-muted">{{ $tecnico->especialidad }}</span>
            <x-estado :activo="$tecnico->activo" />
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tecnicos.edit', $tecnico) }}" class="btn btn-warning">
            <i class="bi bi-pencil-square me-1"></i>Editar
        </a>
        <form action="{{ route('tecnicos.estado', $tecnico) }}" method="POST"
              onsubmit="return confirm('¿Cambiar el estado de este técnico?')">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn {{ $tecnico->activo ? 'btn-outline-danger' : 'btn-outline-success' }}">
                {{ $tecnico->activo ? 'Desactivar' : 'Activar' }}
            </button>
        </form>
        <a href="{{ route('tecnicos.index') }}" class="btn btn-secondary">Volver al listado</a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3"><strong>DNI:</strong> {{ $tecnico->dni }}</div>
            <div class="col-md-3"><strong>Código Técnico:</strong> {{ $tecnico->codigo_tecnico }}</div>
            <div class="col-md-6">
                <strong>Cuenta de usuario:</strong>
                {{ $tecnico->user?->email ?? 'Sin cuenta vinculada' }}
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-semibold">Órdenes en Curso</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Código</th>
                    <th>Cliente</th>
                    <th>Equipo</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($ordenesPendientes as $orden)
                <tr>
                    <td class="fw-semibold">{{ $orden->codigo_orden }}</td>
                    <td>{{ $orden->cliente->apellidos }}, {{ $orden->cliente->nombres }}</td>
                    <td>{{ $orden->marca_laptop }} {{ $orden->modelo_laptop }}</td>
                    <td><span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $orden->estado)) }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('ordenes.show', $orden) }}" class="btn btn-sm btn-outline-primary">Ver Orden</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">No tiene órdenes en curso.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection