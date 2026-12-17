@extends('layouts.app')

@section('content')
<section class="py-4">
<div class="container">

    <!-- Título -->
    <div class="text-center mb-4">
        <h1 class="fw-bold">Contáctanos</h1>
        <p class="text-muted">
            Estamos listos para ayudarte. Ponte en contacto con nuestro equipo.
        </p>
    </div>

    <div class="row g-4">

        <!-- Dirección -->
        <div class="col-md-4">
            <div class="card card-hover p-4 shadow-sm border-0 h-100 text-center">
                <i class="bi bi-geo-alt-fill fs-2 text-success"></i>
                <h5 class="mt-2">Dirección</h5>
                <p class="text-muted">{{$ajustes->direccion}}</p>
                <a href="https://maps.app.goo.gl/zHBMXtv45z1hGeMx5" target="_blank" class="btn btn-pagina w-100 mt-auto">
                    Ver en Google Maps
                </a>
            </div>
        </div>

        <!-- Horario -->
        <div class="col-md-4">
            <div class="card card-hover p-4 shadow-sm border-0 h-100 text-center">
                <i class="bi bi-clock-fill fs-2 text-success"></i>
                <h5 class="mt-2">Horario</h5>
                <p class="text-muted white-space-pre">{{$ajustes->horario}}</p>
            </div>
        </div>

        <!-- Teléfonos -->
        <div class="col-md-4">
            <div class="card card-hover p-4 shadow-sm border-0 h-100 text-center">
                <i class="bi bi-telephone-fill fs-2 text-success"></i>
                <h5 class="mt-2">Teléfonos</h5>
                <p class="text-muted">Administración: {{$ajustes->telefono_1}}</p>
                <p class="text-muted">Soporte: {{$ajustes->telefono_2}}</p>
                <a href="tel:{{$ajustes->telefono_1}}" class="btn btn-pagina w-100 mt-auto">
                    Llamar
                </a>
            </div>
        </div>

        <!-- Email -->
        <div class="col-md-4">
            <div class="card card-hover p-4 shadow-sm border-0 h-100 text-center">
                <i class="bi bi-envelope-fill fs-2 text-success"></i>
                <h5 class="mt-2">Correo</h5>
                <p class="text-muted">{{$ajustes->email}}</p>
                <a href="mailto:{{$ajustes->email}}" class="btn btn-pagina w-100 mt-auto">
                    Enviar correo
                </a>
            </div>
        </div>

        <!-- Facebook -->
        <div class="col-md-4">
            <div class="card card-hover p-4 shadow-sm border-0 h-100 text-center">
                <i class="bi bi-facebook fs-2 text-success"></i>
                <h5 class="mt-2">Facebook</h5>
                <a href="{{$ajustes->facebook}}" target="_blank" class="btn btn-pagina w-100 mt-auto">
                    Visitar Facebook
                </a>
            </div>
        </div>

        <!-- Instagram -->
        <div class="col-md-4">
            <div class="card card-hover p-4 shadow-sm border-0 h-100 text-center">
                <i class="bi bi-instagram fs-2 text-success"></i>
                <h5 class="mt-2">Instagram</h5>
                <a href="{{$ajustes->instagram}}" target="_blank" class="btn btn-pagina w-100 mt-auto">
                    Visitar Instagram
                </a>
            </div>
        </div>

    </div>

</div>
</section>
@endsection