@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header fw-bolder text-center">
                    SERVICIOS
                </div>
                <div class="card-body centrado">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show text-center">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    <a href= {{ route('servicios.create') }} class="btn btn-crear btn-success mb-3">Crear Servicio</a>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Orden</th>
                                <th>Nombre</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($servicios as $servicio)
                            <tr>
                                <td>{{$servicio->posicion}}</td>
                                <td class="izquierda">{{$servicio->nombre}}</td>
                                <td>
                                    <a href="{{ route('servicios.edit', $servicio->id) }}" class="btn btn-sm btn-editar">Editar</a>
                                    <form action="{{ route('servicios.destroy', $servicio->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-eliminar" onclick="return confirm('¿Estás seguro de que quieres eliminar este servicio?')">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                                @empty 
                                <tr>
                                    <td colspan="3" class="text-center">No hay servicios para mostrar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
