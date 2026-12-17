@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    AJUSTES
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
                    <form action="{{ route('ajustes.update', $ajustes->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <!-- Favicon -->
                        <div class="form-group mb-3">
                            <label for="favicon" class="form-label"><span class="fw-bold">Favicon</span></label><br>
                            <img src="{{ asset('img/ajustes/'.$ajustes->favicon) }}" alt="Favicon" class="img-thumbnail" style="max-width: 32px; max-height: 32px;">
                            <input type="file" class="form-control" id="favicon" name="favicon">
                        </div>
                        <!-- Título y nombre -->
                        <div class="form-group row mb-3">
                            <div class="col-sm-6">
                                <label for="titulo" class="form-label"><span class="fw-bold">Título</span></label>
                                <input type="text" class="form-control" id="titulo" name="titulo" value="{{ $ajustes->titulo }}" required>
                            </div>
                            <div class="col-sm-6">
                                <label for="nombre" class="form-label"><span class="fw-bold">Nombre</span></label>
                                <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $ajustes->nombre }}" required>
                            </div>
                        </div>
                        <!-- Slogan -->
                        <div class="form-group mb-3">
                            <label for="slogan" class="form-label"><strong>Slogan</strong></label>
                            <input type="text" class="form-control" id="slogan" name="slogan" value="{{ $ajustes->slogan }}" required>
                        </div>
                        <!-- Logo -->
                        <div class="form-group mb-3">
                            <label for="logo" class="form-label"><strong>Logo</strong></label><br>
                            <img src="{{ asset('img/ajustes/'.$ajustes->logo) }}" alt="Logo" class="img-thumbnail" style="max-width: 200px; max-height: 110px;">
                            <input type="file" class="form-control" id="logo" name="logo">
                        </div>
                        <!-- Descripción -->
                        <div class="form-group mb-3">
                            <label for="descripcion" class="form-label"><span class="fw-bold">Descripción</span></label>
                            <textarea style="resize: none;height: 80px;" class="form-control" id="descripcion" name="descripcion" required>{{ $ajustes->descripcion }}</textarea>
                        </div>
                        <!-- Dirección -->
                        <div class="form-group mb-3">
                            <label for="direccion" class="form-label"><span class="fw-bold">Dirección</span></label>
                            <input type="text" class="form-control" id="direccion" name="direccion" value="{{ $ajustes->direccion }}" required>
                        </div>
                        <!-- Horario -->
                        <div class="form-group mb-3">
                            <label for="horario" class="form-label"><span class="fw-bold">Horario</span></label>
                            <textarea style="resize: none;height: 80px;" class="form-control" id="horario" name="horario" required>{{ $ajustes->horario }}</textarea>
                        </div>
                        <!-- Teléfonos -->
                        <div class="form-group row mb-3">
                            <div class="col-sm-6">
                                <label for="telefono_1" class="form-label"><span class="fw-bold">Teléfono 1</span></label>
                                <input type="text" class="form-control" id="telefono_1" name="telefono_1" value="{{ $ajustes->telefono_1 }}" required>
                            </div>
                            <div class="col-sm-6">
                                <label for="telefono_2" class="form-label"><span class="fw-bold">Teléfono 2</span></label>
                                <input type="text" class="form-control" id="telefono_2" name="telefono_2" value="{{ $ajustes->telefono_2 }}" required>
                            </div>
                        </div>
                        <!-- Email -->
                        <div class="form-group mb-3">
                            <label for="email" class="form-label"><span class="fw-bold">Email</span></label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ $ajustes->email }}" required>
                        </div>
                        <!-- Redes Sociales -->
                        <div class="form-group row mb-3">
                            <div class="col-sm-6">
                                <label for="facebook" class="form-label"><span class="fw-bold">Facebook</span></label>
                                <input type="url" class="form-control" id="facebook" name="facebook" value="{{ $ajustes->facebook }}">
                            </div>
                            <div class="col-sm-6">
                                <label for="instagram" class="form-label"><span class="fw-bold">Instagram</span></label>
                                <input type="url" class="form-control" id="instagram" name="instagram" value="{{ $ajustes->instagram }}">
                            </div>
                        </div>
                        <!-- Botón de Guardar -->
                        <div class="text-center">
                            <button type="submit" class="btn btn-guardar w-50">Guardar</button>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
