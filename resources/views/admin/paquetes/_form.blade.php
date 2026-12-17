@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Errores de validación:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ isset($paquete) ? route('paquetes.update', $paquete) : route('paquetes.store') }}" method="POST">
    @csrf
    @isset($paquete)
        @method('PUT')
    @endisset

    <div class="form-group mb-3">
        <label for="zona_id" class="form-label fw-bold">Zona</label>
        <select class="form-select" id="zona_id" name="zona_id" required>
            <option value="">Selecciona una zona</option>
            @foreach ($zonas as $zona)
                <option value="{{ $zona->id }}" @selected((string) old('zona_id', $selectedZonaId ?? '') === (string) $zona->id)>{{ $zona->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group mb-3">
        <label for="posicion" class="form-label fw-bold">Posición dentro de la zona</label>
        <input type="number" min="1" class="form-control" id="posicion" name="posicion" value="{{ old('posicion', $paquete->posicion ?? $nextPosition) }}" required>
    </div>
    <div class="form-group mb-3">
        <label for="nombre" class="form-label fw-bold">Nombre</label>
        <input type="text" maxlength="100" class="form-control" id="nombre" name="nombre" value="{{ old('nombre', $paquete->nombre ?? '') }}" required>
    </div>
    <div class="form-group mb-3">
        <label for="megas" class="form-label fw-bold">Megas (Mbps)</label>
        <input type="number" min="1" class="form-control" id="megas" name="megas" value="{{ old('megas', $paquete->megas ?? '') }}" required>
    </div>
    <div class="form-group mb-3">
        <label for="precio" class="form-label fw-bold">Precio</label>
        <input type="number" min="0" max="99999999.99" step="0.01" class="form-control" id="precio" name="precio" value="{{ old('precio', $paquete->precio ?? '') }}" required>
    </div>
    <div class="form-group mb-3">
        <label for="caracteristicas" class="form-label fw-bold">Características</label>
        <textarea maxlength="5000" class="form-control" id="caracteristicas" name="caracteristicas" rows="5" aria-describedby="caracteristicas-ayuda">{{ old('caracteristicas', $paquete->caracteristicas ?? '') }}</textarea>
        <small id="caracteristicas-ayuda" class="text-muted">Escribe una característica por línea.</small>
    </div>
    <div class="text-center">
        <button type="submit" class="btn btn-guardar w-50" @disabled($zonas->isEmpty())>Guardar</button>
        @if ($zonas->isEmpty())
            <p class="text-danger mt-2 mb-0">Primero crea una zona para poder agregar paquetes.</p>
        @endif
    </div>
</form>
