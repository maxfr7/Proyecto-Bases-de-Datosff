
<div class="row g-3 mb-4">

    <div class="col-md-6">
        <label class="form-label">Ruta</label>
        <select name="id_ruta" class="form-select" required>
            <option value="">Seleccionar ruta</option>
            @foreach($rutas as $ruta)
                <option value="{{ $ruta->id_ruta }}"
                    @selected(old('id_ruta', $horario->id_ruta ?? '') == $ruta->id_ruta)>
                    {{ $ruta->nombre }}
                </option>
            @endforeach
        </select>
        @error('id_ruta') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Bus</label>
        <select name="id_bus" class="form-select" required>
            <option value="">Seleccionar bus</option>
            @foreach($buses as $bus)
                <option value="{{ $bus->id_bus }}"
                    @selected(old('id_bus', $horario->id_bus ?? '') == $bus->id_bus)>
                    {{ $bus->placa }}
                </option>
            @endforeach
        </select>
        @error('id_bus') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Conductor</label>
        <select name="id_conductor" class="form-select" required>
            <option value="">Seleccionar conductor</option>
            @foreach($conductores as $conductor)
                <option value="{{ $conductor->id_conductor }}"
                    @selected(old('id_conductor', $horario->id_conductor ?? '') == $conductor->id_conductor)>
                    {{ $conductor->nombre }}
                </option>
            @endforeach
        </select>
        @error('id_conductor') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Niñera / Tripulante</label>
        <select name="id_ninera" class="form-select" required>
            <option value="">Seleccionar trabajador</option>
            @foreach($tripulantes as $tripulante)
                <option value="{{ $tripulante->id_tripulante }}"
                    @selected(old('id_ninera', $horario->id_ninera ?? '') == $tripulante->id_tripulante)>
                    {{ $tripulante->nombre }}
                </option>
            @endforeach
        </select>
        @error('id_ninera') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Día de la semana</label>
        <select name="id_dia_semana" class="form-select" required>
            <option value="">Seleccionar día</option>
            @foreach($dias as $dia)
                <option value="{{ $dia->id_dia_semana }}"
                    @selected(old('id_dia_semana', $horario->id_dia_semana ?? '') == $dia->id_dia_semana)>
                    {{ $dia->nombre }}
                </option>
            @endforeach
        </select>
        @error('id_dia_semana') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">Hora de salida</label>
        <input type="time" name="hora_salida" class="form-control"
               value="{{ old('hora_salida', isset($horario) ? substr($horario->hora_salida, 0, 5) : '') }}"
               required>
        @error('hora_salida') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">Hora de llegada</label>
        <input type="time" name="hora_llegada" class="form-control"
               value="{{ old('hora_llegada', isset($horario) ? substr($horario->hora_llegada, 0, 5) : '') }}"
               required>
        @error('hora_llegada') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

</div>
