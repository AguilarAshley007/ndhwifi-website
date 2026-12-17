@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card contenedor">
                <div class="card-header fw-bolder text-center">
                    CREAR SERVICIO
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
                    <form id="servicio-form" action="{{ route('servicios.store') }}" method="POST" enctype="multipart/form-data" onsubmit="return confirmarPosicion()">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="posicion" class="form-label fw-bold">Posición</label>
                            <input type="number" min="1" class="form-control" id="posicion" name="posicion" value="{{ old('posicion') }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="nombre" class="form-label fw-bold">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="imagen" class="form-label fw-bold">Imagen</label>
                            <input type="file" class="form-control" id="imagen" name="imagen">
                        </div>
                        <div class="form-group mb-3">
                            <label for="icono" class="form-label fw-bold">Nombre del icono</label>
                            <input type="text" class="form-control" id="icono" name="icono" value="{{ old('icono') }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="descripcion" class="form-label fw-bold">Descripción <small class="text-muted">(máximo 200 caracteres)</small></label>
                            <textarea style="resize: none;height: 80px;" class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion" rows="3" required>{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="elementos" class="form-label"><span class="fw-bold">Elementos</span></label>
                            <textarea style="resize: none;height: 80px;" class="form-control" id="elementos" name="elementos" required>{{ old('elementos') }}</textarea>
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

const servicioForm = document.getElementById('servicio-form');
const validationErrors = document.getElementById('validation-errors');

function mostrarErrores(mensajes, titulo = 'Errores de validación:'){
    const lista = validationErrors.querySelector('ul');
    lista.replaceChildren();
    validationErrors.querySelector('strong').textContent = titulo;

    mensajes.forEach((mensaje) => {
        const elemento = document.createElement('li');
        elemento.textContent = mensaje;
        lista.appendChild(elemento);
    });

    validationErrors.classList.remove('d-none');
    validationErrors.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

servicioForm.addEventListener('submit', async (event) => {
    if (event.defaultPrevented) {
        return;
    }

    event.preventDefault();

    const boton = servicioForm.querySelector('button[type="submit"]');
    boton.disabled = true;
    validationErrors.classList.add('d-none');

    try {
        const respuesta = await fetch(servicioForm.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new FormData(servicioForm)
        });

        if (respuesta.redirected) {
            window.location.assign(respuesta.url);
            return;
        }

        const resultado = await respuesta.json();
        if (!respuesta.ok) {
            const mensajes = resultado.errors
                ? Object.values(resultado.errors).flat()
                : [resultado.message || `No se pudo guardar el servicio (${respuesta.status}).`];
            mostrarErrores(mensajes, resultado.errors ? 'Errores de validación:' : 'No se pudo guardar el servicio:');
            return;
        }

        window.location.assign(resultado.redirect || '/admin/servicios');
    } catch {
        mostrarErrores(['No se pudo enviar el formulario. Verifica tu conexión e inténtalo de nuevo.'], 'Error de conexión:');
    } finally {
        boton.disabled = false;
    }
});
</script>
@endsection