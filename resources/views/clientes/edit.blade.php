@extends('layouts.app')

@section('title', 'Editar Cliente — Soporte Laptops')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Editar Cliente: {{ $cliente->nombre_completo }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('clientes.update', $cliente) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    @include('clientes._form')

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection