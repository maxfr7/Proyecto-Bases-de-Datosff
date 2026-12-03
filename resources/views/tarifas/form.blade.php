
<div class="mb-3">
    <label class="form-label">Ruta</label>
    <select name="id_ruta" class="form-select" required>
        <option value="">Seleccione una ruta</option>

        @foreach($rutas as $ruta)
            <option value="{{ $ruta->id_ruta }}"
                {{ old('id_ruta', $tarifa->id_ruta ?? '') == $ruta->id_ruta ? 'selected' : '' }}>
                {{ $ruta->nombre }}
            </option>
        @endforeach
    </select>
    @error('id_ruta')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Modalidad</label>
    <select name="id_modalidad" class="form-select" required>
        <option value="">Seleccione una modalidad</option>

        @foreach($modalidades as $modalidad)
            <option value="{{ $modalidad->id_modalidad }}"
                {{ old('id_modalidad', $tarifa->id_modalidad ?? '') == $modalidad->id_modalidad ? 'selected' : '' }}>
                {{ $modalidad->nombre }}
            </option>
        @endforeach
    </select>
    @error('id_modalidad')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Precio (L.)</label>
    <input type="number" name="precio" class="form-control"
           step="0.01" min="0"
           value="{{ old('precio', $tarifa->precio ?? '') }}" required>
    @error('precio')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Vigente desde</label>
    <input type="date" name="vigente_desde" class="form-control"
           value="{{ old('vigente_desde', $tarifa->vigente_desde ?? '') }}" required>
    @error('vigente_desde')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Vigente hasta</label>
    <input type="date" name="vigente_hasta" class="form-control"
           value="{{ old('vigente_hasta', $tarifa->vigente_hasta ?? '') }}">
    <small class="text-muted">Déjalo vacío si no tiene fecha de finalización.</small>
    @error('vigente_hasta')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>
