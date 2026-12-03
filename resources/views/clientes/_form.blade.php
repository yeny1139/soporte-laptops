<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">DNI *</label>
        <input type="text" name="dni" maxlength="8" value="{{ old('dni', $cliente->dni) }}"
               class="form-control @error('dni') is-invalid @enderror">
        @error('dni') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Nombres *</label>
        <input type="text" name="nombres" value="{{ old('nombres', $cliente->nombres) }}"
               class="form-control @error('nombres') is-invalid @enderror">
        @error('nombres') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Apellidos *</label>
        <input type="text" name="apellidos" value="{{ old('apellidos', $cliente->apellidos) }}"
               class="form-control @error('apellidos') is-invalid @enderror">
        @error('apellidos') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Celular *</label>
        <input type="text" name="telefono" maxlength="9" value="{{ old('telefono', $cliente->telefono) }}"
               placeholder="9XXXXXXXX"
               class="form-control @error('telefono') is-invalid @enderror">
        @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Correo electrónico</label>
        <input type="email" name="email" value="{{ old('email', $cliente->email) }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Dirección</label>
        <input type="text" name="direccion" value="{{ old('direccion', $cliente->direccion) }}"
               class="form-control @error('direccion') is-invalid @enderror">
        @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>