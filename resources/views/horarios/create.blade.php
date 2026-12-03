
@extends('layouts.app')

@section('title', 'Nuevo horario')

@section('content')
<div class="card stat-card p-4">
    <h3 class="fw-bold mb-3">Registrar horario</h3>

    <form action="{{ route('horarios.store') }}" method="POST">
        @csrf

        @include('horarios.form')

        <button class="btn btn-primary">
            <i class="bi bi-save"></i> Guardar horario
        </button>

        <a href="{{ route('rutas.index') }}" class="btn btn-outline-secondary">
            Cancelar
        </a>
    </form>
</div>
@endsection
