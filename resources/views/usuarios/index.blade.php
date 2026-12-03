@extends('layouts.app')

@section('title', 'Usuarios del Sistema — Soporte Laptops')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0">Usuarios del Sistema</h3>
        <small class="text-muted">{{ $usuarios->total() }} cuentas registradas</small>
    </div>
    <a href="{{ route('usuarios.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>Nuevo usuario
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Ficha Técnica</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($usuarios as $u)
                <tr>
                    <td class="fw-semibold">{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                            {{ $u->nombreRol() }}
                        </span>
                    </td>
                    <td>
                        @if($u->tecnico)
                            {{ $u->tecnico->apellidos }}, {{ $u->tecnico->nombres }}
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('usuarios.edit', $u) }}" class="btn btn-sm btn-outline-warning">Editar</a>

                        @unless($u->is(auth()->user()))
                            <form action="{{ route('usuarios.destroy', $u) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar esta cuenta de usuario?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        @endunless
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">No hay usuarios registrados.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $usuarios->links('pagination::bootstrap-5') }}
</div>
@endsection