
@extends('layouts.app')

@section('title', 'Editar escuela')

@section('content')
<div class="card stat-card p-4">
    <h3 class="fw-bold mb-3">Editar escuela</h3>

    <form action="{{ route('escuelas.update', $escuela->id_escuela) }}"
          method="POST">
        @csrf
        @method('PUT')

        @include('escuelas.form')

        <button class="btn btn-primary">
            <i class="bi bi-save"></i> Actualizar escuela
        </button>

        <a href="{{ route('rutas.index') }}" class="btn btn-outline-secondary">
            Cancelar
        </a>
    </form>
</div>
@endsection
