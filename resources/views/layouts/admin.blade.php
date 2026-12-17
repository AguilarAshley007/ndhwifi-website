<!doctype html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Panel de Administración</title>
        <link rel="icon" href="{{ asset('img/ajustes/'.$ajustes->favicon) }}" type="image/x-icon">

        <link rel="dns-prefetch" href="//fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

        @vite([
            'resources/sass/app.scss',
            'resources/js/app.js',
            'resources/css/admin.css'
        ])

    </head>

    <body>
        <div id="app">
            <!-- NAVBAR -->
            <nav class="navbar navbar-expand-md navbar-dark bg-dark shadow-sm">
                <div class="container">
                    <a class="navbar-brand text-white" href="{{ route('admin.ajustes') }}">
                        <img src="{{ asset('img/ajustes/'.$ajustes->logo) }}" alt="Negocios De Hoy" style="max-width: 100px; max-height: auto;">
                    </a>

                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" >
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">

                        <ul class="navbar-nav me-auto"></ul>

                        <ul class="navbar-nav ms-auto">

                            @guest

                                @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                                </li>
                                @endif

                                @else

                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                        {{ Auth::user()->name }}
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                                        </a>
                                        
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                        </form>
                                    </div>
                                </li>

                            @endguest

                        </ul>

                    </div>
                </div>
            </nav>

        <!-- ADMIN LAYOUT -->
        <div class="admin-layout">
            @include('admin.aside')
            <div class="admin-content">
                @yield('content')
            </div>
            </div>
        </div>
    </body>
</html>