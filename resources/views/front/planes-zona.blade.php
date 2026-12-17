@extends('layouts.app')

@section('content')
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <a href="{{ route('planes') }}" class="text-decoration-none">
                <i class="bi bi-arrow-left"></i> Ver todas las zonas
            </a>
            <h1 class="fw-bold mt-3">Paquetes disponibles en {{ $zona->nombre }}</h1>
            <p class="text-muted">{{ $zona->descripcion ?: 'Elige el paquete que mejor se adapte a tus necesidades.' }}</p>
        </div>

        <div class="row g-4">
            @forelse ($zona->paquetes as $paquete)
                <div class="col-md-6 col-lg-4">
                    <div class="card service-card h-100 p-4 border-0 shadow-sm text-center">
                        <div class="icon-box mb-3">
                            <i class="bi bi-wifi"></i>
                        </div>
                        <h2 class="h4 fw-bold">{{ $paquete->nombre }}</h2>
                        <p class="text-muted mb-2">Velocidad: {{ $paquete->megas }} Mbps</p>
                        <p class="h5 fw-bold mb-3">${{ number_format($paquete->precio, 2) }}</p>
                        @if ($paquete->caracteristicas)
                            <ul class="list-unstyled text-muted mb-4">
                                @foreach (preg_split('/\r\n|\r|\n/', $paquete->caracteristicas) as $caracteristica)
                                    @if (trim($caracteristica) !== '')
                                        <li class="mb-1">{{ $caracteristica }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif
                        <a href="{{ route('contratar') }}" class="btn btn-pagina w-100 mt-auto">
                            Contratar
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted">Aún no hay paquetes disponibles en esta zona.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
