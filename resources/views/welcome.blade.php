@extends('layouts.app')

@section('content')
<section class="hero position-relative text-white d-flex align-items-center" style="min-height: 90vh; background-image: linear-gradient(130deg, rgba(50,50,68,0.9), rgba(0,0,0,0.7)), url('{{ asset('img/inicio/laptop.jpg') }}'); background-size: cover; background-position: center;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">{{ $ajustes->nombre }}</h1>
        <p class="lead fw-light mb-4 fs-4">{{ $ajustes->descripcion }}</p>
        <a href="{{ route('contacto') }}" class="btn btn-pagina btn-lg px-5 py-3 shadow">Contáctanos</a>
    </div>
</section>

<section id="servicios" class="py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-3">
            <div class="col-md-8 offset-md-2">
                <h2 class="fw-bold">Conoce nuestros servicios</h2>
            </div>
        </div>
        <div class="row g-4">
            @foreach ($servicios as $servicio)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 card-modern">
                        <img src="{{ asset('img/servicios/'.$servicio->imagen) }}" class="card-img-top" style="height:220px; object-fit:cover;" alt="{{ $servicio->nombre }}">
                        <div class="card-body d-flex flex-column">
                            <h3 class="card-title fw-bold text-center">{{ $servicio->nombre }}</h3>
                            <p class="card-text text-muted" style="text-align: justify;">
                                {{ Str::limit($servicio->descripcion ?? 'Descripción no disponible', 200) }}
                            </p>
                            <a href="{{route('servicios')}}" class="btn btn-pagina w-100 mt-auto">
                                Ver más
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="seccion-paquetes" class="py-5 text-white">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-5">
                <img
                    src="{{ asset('img/inicio/wifi.jpg') }}"
                    class="img-fluid rounded-3 shadow"
                    alt="Tecnología para mantenerte conectado"
                    style="width: 100%; max-height: 320px; object-fit: cover;"
                >
            </div>
            <div class="col-md-7 text-center text-md-start" style="max-width: 650px; margin: 0 auto; margin-top: 20px;">
                <h2 class="fw-bold mb-3">Consulta los paquetes disponibles en tu zona</h2>
                <p class="lead mb-4">Revisa las zonas con cobertura y conoce nuestros paquetes de internet.</p>
                <a href="{{ route('planes') }}" class="btn btn-blanco btn-lg px-4">
                    Ver paquetes por zona
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-4 bg-light">
    <div class="container" style="max-width: 1000px;">
        <h3 class="fw-bold text-center mb-3">Nuestras Marcas</h3>
        <p class="text-muted text-center mb-4">
            Trabajamos con marcas líderes en la industria tecnológica para garantizar que nuestros clientes reciban productos y soluciones de la más alta calidad, confiabilidad y rendimiento.
        </p>

        <div class="alianzas-slider">
            <div class="alianzas-track">

                <img src="{{ asset('img/marcas/Ubiquiti.png') }}">
                <img src="{{ asset('img/marcas/TPLINK.png') }}">
                <img src="{{ asset('img/marcas/Mimosa.png') }}">
                <img src="{{ asset('img/marcas/Hikvision.png') }}">
                <img src="{{ asset('img/marcas/Cambium.png') }}">
                <img src="{{ asset('img/marcas/Ruijie.png') }}">
                <img src="{{ asset('img/marcas/Panduit.png') }}">

                <!-- duplicadas para efecto infinito -->
                <img src="{{ asset('img/marcas/Ubiquiti.png') }}">
                <img src="{{ asset('img/marcas/TPLINK.png') }}">
                <img src="{{ asset('img/marcas/Mimosa.png') }}">
                <img src="{{ asset('img/marcas/Hikvision.png') }}">
                <img src="{{ asset('img/marcas/Cambium.png') }}">
                <img src="{{ asset('img/marcas/Ruijie.png') }}">
                <img src="{{ asset('img/marcas/Panduit.png') }}">

            </div>
        </div>
    </div>
</section>

<section class="py-3 bg-light mt-4">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="fw-bold mb-3">¿Por qué elegir NDH WIFI?</h3>
            <p class="text-muted">Nuestro enfoque combina conectividad de alta velocidad, soluciones a la medida para tu hogar o empresa y un soporte constante para mantenerte siempre conectado con lo que más importa.</p>
        </div>

        <div class="row g-4" style="max-width: 1000px; margin: 0 auto;">
            <div class="col-md-6">
                <div class="d-flex">
                    <div class="me-3 fs-2"><i class="bi bi-emoji-wink-fill" style="color: #23990E;"></i></div>
                    <div class="info-text">
                        <h5 class="fw-bold">Clientes satisfechos</h5>
                        <p class="text-muted text-justify">Nuestra experiencia da como resultado un servicio de calidad.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="d-flex">
                    <div class="me-3 fs-2"><i class="bi bi-lightbulb-fill" style="color: #E9ED11;"></i></div>
                    <div class="info-text">
                        <h5 class="fw-bold">Soluciones TI</h5>
                        <p class="text-muted text-justify">Brindamos soluciones completas pensadas para ti.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="d-flex">
                    <div class="me-3 fs-2"><i class="bi bi-graph-up-arrow" style="color: #412069;"></i></div>
                    <div class="info-text">
                        <h5 class="fw-bold">Innovación constante</h5>
                        <p class="text-muted text-justify">Nos mantenemos a la vanguardia tecnológica para ofrecerte herramientas modernas y eficientes.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="d-flex">
                    <div class="me-3 fs-2"><i class="bi bi-headset" style="color: #8F033B;"></i></div>
                    <div class="info-text">
                        <h5 class="fw-bold">Atención a clientes</h5>
                        <p class="text-muted text-justify">Contamos con un equipo de profesionales certificados dispuestos a apoyarte.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
