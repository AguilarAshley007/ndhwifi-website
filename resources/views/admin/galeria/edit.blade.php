@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header fw-bolder text-center">
                    EDITAR IMAGEN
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
                    <form action="{{ route('galeria.update', $galeria->id) }}" method="POST" enctype="multipart/form-data" onsubmit="return confirmarPosicion()">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label for="posicion">Posición</label>
                            <input type="number" class="form-control" id="posicion" name="posicion" value="{{ $galeria->posicion }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $galeria->nombre }}" required> 
                        </div>
                        <div class="form-group mb-3">
                            <label for="imagen">Imagen</label><br>
                            <img src="/img/galeria/{{ $galeria->imagen}}" alt="Imagen" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                            <input type="file" class="form-control" id="imagen" name="imagen">
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-guardar w-50">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
let posicionOriginal = {{ $galeria->posicion }};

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
