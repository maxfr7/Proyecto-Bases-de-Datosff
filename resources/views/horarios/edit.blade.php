
@extends('layouts.app')

@section('title', 'Editar horario')

@section('content')
<div class="card stat-card p-4">
    <h3 class="fw-bold mb-3">Editar horario</h3>

    <form action="{{ route('horarios.update', $horario->id_horario) }}"
          method="POST">
        @csrf
        @method('PUT')

        @include('horarios.form')

        <button class="btn btn-primary">
            <i class="bi bi-save"></i> Actualizar horario
        </button>

        <a href="{{ route('rutas.index') }}" class="btn btn-outline-secondary">
            Cancelar
        </a>
    </form>
</div>
@endsection
