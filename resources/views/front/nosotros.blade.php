@extends('layouts.app')

@section('content')
<section class="py-3 mt-3">
    <div class="container">
        <div class="row align-items-center">
            
            <div class="col-md-6 mb-4">
                <img src="{{ asset('img/nosotros/nosotros.png') }}" class="img-fluid rounded shadow" alt="Negocios de Hoy">
            </div>

            <div class="col-md-6">
                <h1 class="fw-bold mb-3">Sobre Nosotros</h1>

                <p class="text-muted" style="text-align: justify;">
                    Somos una pequeña empresa independiente dedicada a brindar productos y servicios 
                    en el área de TI. Gracias al esfuerzo de todo el equipo NDH, nos hemos posicionado 
                    como uno de los principales distribuidores de Telecomunicaciones de la península.
                </p>

                <p class="text-muted" style="text-align: justify;">
                    La empresa cuenta con un equipo de profesionales certificados dispuestos a apoyar
                    a nuestros clientes. Nuestra experiencia en el campo de TI da como resultado un
                    servicio de calidad a un costo accesible.
                </p>
            </div>
        </div>
    </div>
</section>
<section class="py-0 bg-light">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="card card-mision shadow-sm border-0">
                    <h4 class="fw-bold mb-3">Misión</h4>
                    <p class="text">
                        Mejorar la rentabilidad de nuestros clientes, colaboradores y socios
                        mediante el desarrollo, provisión e implementación de tecnologías de
                        la información con estándares de calidad internacional.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-vision shadow-sm border-0">
                    <h4 class="fw-bold mb-3">Visión</h4>
                    <p class="text">
                        Ser reconocidos como una empresa que ofrece servicios y productos
                        tecnológicos de alta calidad a nivel internacional.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-valores shadow-sm border-0">
                    <h4 class="fw-bold mb-3">Valores</h4>
                    <p class="text">
                        Calidad · Innovación · Solidaridad · Puntualidad
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection