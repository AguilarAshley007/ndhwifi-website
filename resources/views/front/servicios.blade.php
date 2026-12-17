@extends('layouts.app')

@section('content')

<section class="py-4 bg-light mt-2" >
    <div class="container">
        <div class="text-center mb-4">
            <h1 class="fw-bold">Nuestros Servicios</h1>
        </div>
        <div class="row g-4">
            @foreach($servicios as $servicio)
            <div class="col-md-4">
                <div class="card service-card h-auto text-center p-4 border-0 shadow-sm">
                    <div class="icon-box mb-3">
                        <i class="{{ $servicio->icono }}"></i>
                    </div>

                    <h4 class="fw-bold mb-2">{{ $servicio->nombre }}</h4>
                    
                    <p class="text-muted mb-4 elementos-servicio white-space-pre text-align mt-3">{{ $servicio->elementos }}</p>
                    
                    <button type="button" class="btn btn-sm boton-verMas mb-3" onclick="toggleTexto(this)">
                        <i class="bi bi-chevron-down"></i> Ver más
                    </button>
                    
                    <a href="{{ route('contacto') }}" class="btn btn-pagina w-100 mt-auto">
                        Me interesa
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>   
</section>
<script>
function toggleTexto(boton){

    let texto = boton.previousElementSibling;

    if(texto.classList.contains("expandido")){
        texto.classList.remove("expandido");
        boton.innerHTML = '<i class="bi bi-chevron-down"></i> Ver más';
    }else{
        texto.classList.add("expandido");
        boton.innerHTML = '<i class="bi bi-chevron-up"></i> Ver menos';
    }

}
</script>
@endsection