@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-11">
            <div class="card">
                <div class="card-header fw-bolder text-center">PAQUETES DE INTERNET</div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show text-center">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <a href="{{ route('paquetes.create') }}" class="btn btn-crear btn-success mb-3">Crear paquete</a>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Zona</th>
                                    <th>Posición</th>
                                    <th>Nombre</th>
                                    <th>Megas</th>
                                    <th>Precio</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($paquetes as $paquete)
                                    <tr>
                                        <td>{{ $paquete->zona->nombre }}</td>
                                        <td>{{ $paquete->posicion }}</td>
                                        <td>{{ $paquete->nombre }}</td>
                                        <td>{{ $paquete->megas }} Mbps</td>
                                        <td>${{ number_format($paquete->precio, 2) }}</td>
                                        <td>
                                            <a href="{{ route('paquetes.edit', $paquete) }}" class="btn btn-sm btn-editar">Editar</a>
                                            <form action="{{ route('paquetes.destroy', $paquete) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-eliminar" onclick="return confirm('¿Estás seguro de que quieres eliminar este paquete?')">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center">No hay paquetes para mostrar.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
