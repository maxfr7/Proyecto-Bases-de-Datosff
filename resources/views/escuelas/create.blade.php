
@extends('layouts.app')

@section('title', 'Nueva escuela')

@section('content')
<div class="card stat-card p-4">
    <h3 class="fw-bold mb-3">Registrar escuela</h3>

    <form action="{{ route('escuelas.store') }}" method="POST">
        @csrf

        @include('escuelas.form')

        <button class="btn btn-primary">
            <i class="bi bi-save"></i> Guardar escuela
        </button>

        <a href="{{ route('rutas.index') }}" class="btn btn-outline-secondary">
            Cancelar
        </a>
    </form>
</div>
@endsection
