@extends('layouts.error')

@section('title', 'Página no encontrada')

@section('content')
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="text-center">
            <div class="mb-5">
                <h1 class="error-code">404</h1>
                <h2 class="error-title">Página no encontrada</h2>
                <p>La página que estás buscando no existe o ha sido movida.</p>
            </div>
            <a class="btn btn-home" href="{{ route('login') }}"><i class="fas fa-home me-2"></i>Volver al inicio</a>
        </div>
    </div>
@endsection
