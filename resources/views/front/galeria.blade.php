@extends('layouts.app')

@section('content')

<section class="py-4">
    <div class="container">
        <div class="text-center mb-4">
            <h1 class="fw-bold">Galería</h1>
            <p class="text-muted">
                Explora nuestra galería de imágenes para conocer más sobre nuestras instalaciones, eventos y servicios.
            </p>
        </div>

        <div class="row g-4">
            @foreach($imagenes as $imagen)
            <div class="col-md-4">
                <div class="card-galeria">
                    <img 
                        src="{{ asset('img/galeria/'.$imagen->imagen) }}" 
                        class="galeria-img card-img-top"
                        alt="{{ $imagen->nombre }}"
                    >
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection