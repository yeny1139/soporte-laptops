@extends('layouts.app')

@section('title', 'Personal Técnico — Soporte Laptops')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0">Personal Técnico</h3>
        <small class="text-muted">{{ $tecnicos->total() }} técnicos encontrados</small>
    </div>
    <a href="{{ route('tecnicos.create') }}" class="btn btn-primary">
        <i class="bi bi-person-badge me-1"></i>Registrar técnico
    </a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form action="{{ route('tecnicos.index') }}" method="GET" class="row g-2" role="search">
            <div class="col-md-4">
                <input type="search" name="buscar" value="{{ $buscar }}" class="form-control"
                       placeholder="Apellido, DNI o código...">
            </div>
            <div class="col-md-4">
                <select name="especialidad" class="form-select">
                    <option value="">Todas las especialidades</option>
                    @foreach(\App\Models\Tecnico::ESPECIALIDADES as $esp)
                        <option value="{{ $esp }}" @selected($especialidad === $esp)>{{ $esp }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="estado" class="form-select">
                    <option value="activos" @selected($estado === 'activos')>Activos</option>
                    <option value="inactivos" @selected($estado === 'inactivos')>Inactivos</option>
                    <option value="todos" @selected($estado === 'todos')>Todos</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-funnel me-1"></i>Filtrar
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Código</th>
                    <th>Apellidos y nombres</th>
                    <th>Especialidad</th>
                    <th class="text-center">Órdenes</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tecnicos as $tecnico)
                <tr>
                    <td class="fw-semibold">{{ $tecnico->codigo_tecnico }}</td>
                    <td>
                        {{ $tecnico->apellidos }}, {{ $tecnico->nombres }}
                        <div class="small text-muted">DNI: {{ $tecnico->dni }}</div>
                    </td>
                    <td>{{ $tecnico->especialidad }}</td>
                    <td class="text-center">
                        <span class="badge bg-secondary">{{ $tecnico->ordenes_servicio_count }}</span>
                    </td>
                    <td><x-estado :activo="$tecnico->activo" /></td>
                    <td class="text-end">
                        <a href="{{ route('tecnicos.show', $tecnico) }}" class="btn btn-sm btn-outline-info">Ver</a>
                        <a href="{{ route('tecnicos.edit', $tecnico) }}" class="btn btn-sm btn-outline-warning">Editar</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No se encontraron técnicos.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $tecnicos->links('pagination::bootstrap-5') }}
</div>
@endsection