@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header fw-bolder text-center">
                    PÁGINAS
                </div>
                <div class="card-body centrado">
                    <a href= {{ route('paginas.create') }} class="btn btn-crear btn-success mb-3">Crear Página</a>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Orden</th>
                                <th>Nombre</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($paginas as $pagina)
                            <tr>
                                <td>{{$pagina->posicion}}</td>
                                <td>{{$pagina->nombre}}</td>
                                <td>
                                    <a href="{{ route('paginas.edit', $pagina->id) }}" class="btn btn-editar btn-sm">Editar</a>
                                    <form action="{{ route('paginas.destroy', $pagina->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de que quieres eliminar esta página?')">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                                @empty 
                                <tr>
                                    <td colspan="3" class="text-center">No hay páginas para mostrar.</td>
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
