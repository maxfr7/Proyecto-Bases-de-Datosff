
@extends('layouts.app')

@section('title', 'Registrar cliente')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Registrar padre de familia</h3>
        <p class="text-secondary">
            Ingresa los datos del padre o responsable del estudiante.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('clientes.store') }}" method="POST">
                @csrf

                <h5 class="fw-bold mb-3">Información personal</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Primer nombre *</label>
                        <input type="text" name="nombre1"
                               class="form-control"
                               value="{{ old('nombre1') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Segundo nombre</label>
                        <input type="text" name="nombre2"
                               class="form-control"
                               value="{{ old('nombre2') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Primer apellido *</label>
                        <input type="text" name="apellido1"
                               class="form-control"
                               value="{{ old('apellido1') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Segundo apellido</label>
                        <input type="text" name="apellido2"
                               class="form-control"
                               value="{{ old('apellido2') }}">
                    </div>

                </div>

                <hr>

                <h5 class="fw-bold mb-3">Información de contacto</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono"
                               class="form-control"
                               value="{{ old('telefono') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="correo"
                               class="form-control"
                               value="{{ old('correo') }}">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Dirección</label>
                        <textarea name="direccion"
                                  class="form-control"
                                  rows="3">{{ old('direccion') }}</textarea>
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('clientes.index') }}"
                       class="btn btn-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i>
                        Guardar cliente
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection

