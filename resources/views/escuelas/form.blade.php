
<div class="mb-3">
    <label class="form-label">Nombre de la escuela</label>
    <input
        type="text"
        name="nombre"
        class="form-control"
        maxlength="120"
        value="{{ old('nombre', $escuela->nombre ?? '') }}"
        required
    >
    @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Dirección</label>
    <input
        type="text"
        name="direccion"
        class="form-control"
        maxlength="200"
        value="{{ old('direccion', $escuela->direccion ?? '') }}"
    >
    @error('direccion') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-4">
    <label class="form-label">Calendario educativo</label>
    <select name="id_calendario" class="form-select" required>
        <option value="">Seleccionar calendario</option>

        @foreach($calendarios as $calendario)
            <option value="{{ $calendario->id_calendario }}"
                @selected(old('id_calendario', $escuela->id_calendario ?? '') == $calendario->id_calendario)>
                {{ $calendario->nombre }}
            </option>
        @endforeach
    </select>
    @error('id_calendario') <small class="text-danger">{{ $message }}</small> @enderror
</div>
