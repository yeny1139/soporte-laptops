@extends('layouts.app')

@section('title', 'Nuevo Usuario — Soporte Laptops')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Registrar Nuevo Usuario</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('usuarios.store') }}" method="POST" novalidate>
                    @csrf
                    @include('usuarios._form')

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar Usuario</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection