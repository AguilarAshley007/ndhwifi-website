@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header fw-bolder text-center">
                    CREAR PÁGINA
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
                    <form action="{{ route('paginas.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group row mb-3">
                            <div class= "col-sm-4">
                                <label for="posicion">Posición</label>
                                <input type="number" class="form-control" id="posicion" name="posicion" required>
                            </div>
                            <div class= "col-sm-4">
                                <label for="nombre">Nombre</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            </div>
                            <div class= "col-sm-4">
                                <label for="titulo">Titulo</label>
                                <input type="text" class="form-control" id="titulo" name="titulo" required>
                            </div> 
                        </div>
                        <div class="form-group mb-3">
                            <label for="descripcion">Descripción</label>
                            <textarea style="resize: none;height: 80px;" class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label for="texttop">Texto arriba</label>
                            <textarea style="resize: none;height: 80px;" class="form-control" id="texttop" name="texttop" rows="3" required></textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label for="imagen">Imagen</label>
                            <input type="file" class="form-control" id="imagen" name="imagen">
                        </div>
                        <div class="form-group mb-3">
                            <label for="contenido">Contenido</label>
                            <textarea style="resize: none;height: 80px;" class="form-control" id="contenido" name="contenido" rows="5" required></textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label for="textbottom">Texto abajo</label>
                            <textarea style="resize: none;height: 80px;" class="form-control" id="textbottom" name="textbottom" rows="3" required></textarea>
                        </div>
                        <div class= "text-center">
                            <button type="submit" class="btn btn-guardar w-50">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection