@extends('layouts.app')

@section('content')
<section class="home-section mt-5 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Dashboard') }}</div>

                    <div class="card-body py-5 text-center">
                        <a href="/admin/ajustes" class="btn btn-dark">
                            ADMINISTRACIÓN
                        </a>  
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection