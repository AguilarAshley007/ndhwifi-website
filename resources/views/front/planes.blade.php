@extends('layouts.app')

@section('content')
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="fw-bold">Paquetes por zona</h1>
            <p class="text-muted">Selecciona tu fraccionamiento o área de cobertura para consultar los paquetes disponibles.</p>
        </div>

        <div class="row g-4">
            @forelse ($zonas as $zona)
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('planes.zona', $zona->slug) }}" class="text-decoration-none text-reset">
                        <div class="card service-card h-100 p-4 border-0 shadow-sm text-center">
                            <div class="icon-box mb-3">
                                <i class="{{ $zona->icono }}"></i>
                            </div>
                            <h2 class="h4 fw-bold">{{ $zona->nombre }}</h2>
                            <p class="text-muted mb-0">{{ $zona->descripcion ?: 'Consulta los paquetes disponibles en esta zona.' }}</p>
                            <small class="text-muted mt-2">{{ $zona->paquetes_count }} paquetes disponibles</small>
                            <span class="btn btn-pagina w-100 mt-4">Ver paquetes</span>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted">Aún no hay zonas de internet disponibles.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
