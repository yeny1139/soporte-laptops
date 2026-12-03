@extends('layouts.app')

@section('title', 'Registrar Técnico — Soporte Laptops')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Registrar Técnico</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('tecnicos.store') }}" method="POST" novalidate>
                    @csrf
                    @include('tecnicos._form')

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('tecnicos.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar Técnico</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection