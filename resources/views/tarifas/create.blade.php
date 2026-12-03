
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Registrar tarifa</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('tarifas.store') }}" method="POST">
                @csrf

                @include('tarifas.form')

                <button type="submit" class="btn btn-primary">
                    Guardar tarifa
                </button>

                <a href="{{ route('tarifas.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
