@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header fw-bolder text-center">
                    ZONAS 
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show text-center">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <a href="{{ route('zonas.create') }}" class="btn btn-crear btn-success mb-3">Crear zona</a>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Posición</th>
                                    <th>Zona</th>
                                    <th>Icono</th>
                                    <th>Paquetes</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($zonas as $zona)
                                    <tr>
                                        <td>{{ $zona->posicion }}</td>
                                        <td>{{ $zona->nombre }}</td>
                                        <td><i class="{{ $zona->icono }}"></i> <code>{{ $zona->icono }}</code></td>
                                        <td>{{ $zona->paquetes_count }}</td>
                                        <td>
                                            <a href="{{ route('zonas.edit', $zona) }}" class="btn btn-sm btn-editar">Editar</a>
                                            <form action="{{ route('zonas.destroy', $zona) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-eliminar" onclick="return confirm('¿Eliminar esta zona y sus paquetes?')">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center">No hay zonas para mostrar.</td></tr>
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
