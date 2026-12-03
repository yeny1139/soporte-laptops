<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">DNI *</label>
        <input type="text" name="dni" maxlength="8" value="{{ old('dni', $tecnico->dni) }}"
               class="form-control @error('dni') is-invalid @enderror">
        @error('dni') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Código de Técnico *</label>
        <input type="text" name="codigo_tecnico" maxlength="20"
               value="{{ old('codigo_tecnico', $tecnico->codigo_tecnico) }}"
               placeholder="TEC-001"
               class="form-control @error('codigo_tecnico') is-invalid @enderror">
        @error('codigo_tecnico') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Nombres *</label>
        <input type="text" name="nombres" value="{{ old('nombres', $tecnico->nombres) }}"
               class="form-control @error('nombres') is-invalid @enderror">
        @error('nombres') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Apellidos *</label>
        <input type="text" name="apellidos" value="{{ old('apellidos', $tecnico->apellidos) }}"
               class="form-control @error('apellidos') is-invalid @enderror">
        @error('apellidos') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Especialidad *</label>
        <select name="especialidad" class="form-select @error('especialidad') is-invalid @enderror">
            <option value="">Seleccione...</option>
            @foreach(\App\Models\Tecnico::ESPECIALIDADES as $esp)
                <option value="{{ $esp }}" @selected(old('especialidad', $tecnico->especialidad) === $esp)>
                    {{ $esp }}
                </option>
            @endforeach
        </select>
        @error('especialidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Cuenta de usuario (opcional)</label>
        <select name="user_id" class="form-select @error('user_id') is-invalid @enderror">
            <option value="">Sin cuenta vinculada</option>
            @foreach($cuentas as $cuenta)
                <option value="{{ $cuenta->id }}" @selected(old('user_id', $tecnico->user_id) == $cuenta->id)>
                    {{ $cuenta->name }} ({{ $cuenta->email }})
                </option>
            @endforeach
        </select>
        @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>