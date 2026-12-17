@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card contendor">
                <div class="card-header fw-bolder text-center">
                    CREAR ZONA DE COBERTURA
                </div>
                <div class="card-body">
                    @include('admin.zonas._form')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
