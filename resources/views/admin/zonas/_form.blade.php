@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Errores de validación:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<div id="validation-errors" class="alert alert-danger d-none" role="alert">
    <strong>Errores de validación:</strong>
    <ul class="mb-0 mt-2"></ul>
</div>
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show text-center">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form id="zona-form" action="{{ route('zonas.store') }}" method="POST" enctype="multipart/form-data" onsubmit="return confirmarPosicion()">
    @csrf
    <div class="form-group mb-3">
        <label for="posicion" class="form-label fw-bold">Posición</label>
        <input type="number" min="1" class="form-control" id="posicion" name="posicion" value="{{ old('posicion', $zona->posicion ?? $nextPosition) }}" required>
    </div>
    <div class="form-group mb-3">
        <label for="nombre" class="form-label fw-bold">Nombre</label>
        <input type="text" maxlength="100" class="form-control" id="nombre" name="nombre" value="{{ old('nombre', $zona->nombre ?? '') }}" required>
    </div>
    <div class="form-group mb-3">
        <label for="descripcion" class="form-label fw-bold">Descripción</label>
        <textarea maxlength="2000" class="form-control" id="descripcion" name="descripcion" rows="4">{{ old('descripcion', $zona->descripcion ?? '') }}</textarea>
    </div>
    <div class="form-group mb-3">
        <label for="icono" class="form-label fw-bold">Nombre del icono</label>
        <input type="text" maxlength="100" class="form-control" id="icono" name="icono" value="{{ old('icono', $zona->icono ?? 'bi bi-geo-alt') }}">
    </div>
    <div class="text-center">
        <button type="submit" class="btn btn-guardar w-50">Guardar</button>
    </div>
</form>
