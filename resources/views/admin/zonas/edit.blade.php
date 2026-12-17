@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header fw-bolder text-center">EDITAR ZONA DE INTERNET</div>
                <div class="card-body">
                    @include('admin.zonas._form')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
