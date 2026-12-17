@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header fw-bolder text-center">
                    EDITAR PÁGINA
                </div>
                <div class="card-body">
                    <form action="{{ route('paginas.update', $pagina->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group row mb-3">
                            <div class= "col-sm-4">
                                <label for="posicion">Posición</label>
                                <input type="number" class="form-control" id="posicion" name="posicion" value="{{ $pagina->posicion }}" required>
                            </div>
                            <div class= "col-sm-4">
                                <label for="nombre">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $pagina->nombre }}" required>
                            </div>
                            <div class= "col-sm-4">
                                <label for="titulo">Titulo</label>
                                <input type="text" class="form-control" id="titulo" name="titulo" value="{{ $pagina->titulo }}" required> 
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label for="descripcion">Descripción</label>
                            <textarea style="resize: none;height: 80px;" class="form-control" id="descripcion" name="descripcion" rows="3" required>{{ $pagina->descripcion }}</textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label for="texttop">Texto arriba</label>
                            <textarea style="resize: none;height: 80px;" class="form-control" id="texttop" name="texttop" rows="3" required>{{ $pagina->texttop }}</textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label for="imagen">Imagen</label><br>
                            <img src="/img/paginas/{{ $pagina->imagen}}" alt="Imagen" class="img-thumbnail" style="max-width: 200px; max-height: 110px;">
                            <input type="file" class="form-control" id="imagen" name="imagen">
                        </div>
                        <div class="form-group mb-3">
                            <label for="contenido">Contenido</label>
                            <textarea style="resize: none;height: 80px;" class="form-control" id="contenido" name="contenido" rows="5" required>{{ $pagina->contenido }}</textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label for="textbottom">Texto abajo</label>
                            <textarea style="resize: none;height: 80px;" class="form-control" id="textbottom" name="textbottom" rows="3" required>{{ $pagina->textbottom }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-success">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function() {
        ClassicEditor
            .create( document.querySelector( '#contenido' ) )
            .catch( error => {
                console.error( error );
            } );

        ClassicEditor
            .create( document.querySelector( '#texttop' ) )
            .catch( error => {
                console.error( error );
            } );

        ClassicEditor
            .create( document.querySelector( '#textbottom' ) )
            .catch( error => {
                console.error( error );
            } );
    });
</script>