
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Editar tarifa</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('tarifas.update', $tarifa->id_tarifa) }}"
                  method="POST">
                @csrf
                @method('PUT')

                @include('tarifas.form')

                <button type="submit" class="btn btn-primary">
                    Actualizar tarifa
                </button>

                <a href="{{ route('tarifas.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
