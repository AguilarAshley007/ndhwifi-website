<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $ajustes->titulo }} | {{ $ajustes->slogan }}</title>
    <link rel="icon" href="{{ asset('img/ajustes/'.$ajustes->favicon) }}" type="image/x-icon">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">
    <div id="app" class="d-flex flex-column min-vh-100">
        <nav class="navbar navbar-expand-md navbar-dark bg-dark shadow-sm p-3">
            <div class="container">
                <a class="navbar-brand text-white" href="{{ route('inicio') }}">
                    <img src="{{ asset('img/ajustes/'.$ajustes->logo) }}" style="max-width: 100px; height: auto;" alt="Negocios De Hoy"> 
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto ">
                        <li class= "nav-item">
                            <a class="nav-link text-white" href="{{ route('inicio') }}">Inicio</a>
                        </li>
                        <li class= "nav-item">
                            <a class="nav-link text-white" href="{{ route('servicios') }}">Servicios</a>
                        </li>
                        <li class= "nav-item">
                            <a class="nav-link text-white" href="{{ route('planes') }}">Paquetes</a>
                        </li>
                        <li class= "nav-item">
                            <a class="nav-link text-white" href="{{ route('nosotros') }}">Nosotros</a>
                        </li>
                        <li class= "nav-item">
                            <a class="nav-link text-white" href="{{ route('contacto') }}">Contacto</a>
                        </li>
                        <li class= "nav-item">
                            <a class="nav-link text-white" href="{{ route('galeria') }}">Galería</a>
                        </li>
                        <li class= "nav-item">
                            <a class="nav-link text-white nav-link-contratar" href="{{ route('contratar') }}">Contratar</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <main class="flex-grow-1">
            @yield('content')
        </main>
        
        @include('layouts.footer')
        
    </div>
</body>
</html>
