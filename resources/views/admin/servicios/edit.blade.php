@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header fw-bolder text-center">
                    EDITAR SERVICIO
                </div>
                <div class="card-body">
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
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show text-center">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    <form action="{{ route('servicios.update', $servicio->id) }}" method="POST" enctype="multipart/form-data" onsubmit="return confirmarPosicion()">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label for="posicion" class="form-label fw-bold">Posición</label>
                            <input type="number" class="form-control" id="posicion" name="posicion" value="{{ $servicio->posicion }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="nombre" class="form-label fw-bold">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $servicio->nombre }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="imagen" class="form-label fw-bold">Imagen</label><br>
                            <img src="/img/servicios/{{ $servicio->imagen}}" alt="Imagen" class="img-thumbnail" style="max-width: 200px; max-height: 110px;">
                            <input type="file" class="form-control" id="imagen" name="imagen">
                        </div>
                        <div class="form-group mb-3">
                            <label for="icono" class="form-label fw-bold">Nombre del icono</label>
                            <input type="text" class="form-control" id="icono" name="icono" value="{{ $servicio->icono }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="descripcion" class="form-label fw-bold">Descripción <small class="text-muted">(máximo 200 caracteres)</small></label>
                            <textarea style="resize: none;height: 80px;" class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion" rows="3" required>{{ $servicio->descripcion }}</textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label for="elementos" class="form-label"><span class="fw-bold">Elementos</span></label>
                            <textarea style="resize: none;height: 80px;" class="form-control" id="elementos" name="elementos" required>{{ $servicio->elementos }}</textarea>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-guardar w-50">Guardar</button>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
let posicionOriginal = {{ $servicio->posicion }};

function confirmarPosicion(){

    let posicion = parseInt(document.getElementById("posicion").value);

    let posicionesExistentes = @json($posiciones);

    // Si no cambió la posición
    if(posicion === posicionOriginal){
        return true;
    }

    if(posicionesExistentes.includes(posicion)){
        return confirm("Esta posición ya existe. ¿Deseas reemplazar el elemento en esa posición y reordenar los demás?");
    }

    return true;
}
</script>
@endsection