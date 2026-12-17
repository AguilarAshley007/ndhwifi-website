@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header fw-bolder text-center">
                    GALERÍA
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
                    <!-- FORM -->
                    <form action="{{ route('galeria.store') }}" method="POST" enctype="multipart/form-data" onsubmit="return confirmarPosicion()">
                        @csrf
                        <div class="form-group mb-3">
                            <label class="form-label"><span class="fw-bold">Posición</span></label>
                            <input type="number" id="posicion" class="form-control" name="posicion" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label"><span class="fw-bold">Nombre</span></label>
                            <input type="text" class="form-control" name="nombre" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label"><span class="fw-bold">Imagen</span></label>
                            <input type="file" class="form-control" name="imagen">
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
function confirmarPosicion(){

    let posicion = document.getElementById("posicion").value;

    let posicionesExistentes = @json($posiciones);

    if(posicionesExistentes.includes(parseInt(posicion))){
        return confirm("Esta posición ya existe. ¿Deseas reemplazar el elemento en esa posición y reordenar los demás?");
    }

    return true;
}
</script>
@endsection

