@php
  $editing = isset($empresa);
@endphp

<div class="mb-3">
  <label class="form-label">Nombre de la empresa</label>
  <input type="text" name="nombre" class="form-control"
         value="{{ old('nombre', $editing ? $empresa->nombre : '') }}" required>
</div>

<div class="mb-3">
  <label class="form-label">Número de empleados</label>
  <input type="number" name="numero_empleados" min="0" class="form-control"
         value="{{ old('numero_empleados', $editing ? $empresa->numero_empleados : '') }}" required>
</div>

<div class="mb-3">
  <label class="form-label">Ubicación</label>
  <input type="text" name="ubicacion" class="form-control"
         value="{{ old('ubicacion', $editing ? $empresa->ubicacion : '') }}" required>
</div>

<button type="submit" class="btn btn-primary">
  {{ $editing ? 'Actualizar' : 'Guardar' }}
</button>
<a href="{{ route('empresas.index') }}" class="btn btn-secondary">Cancelar</a>