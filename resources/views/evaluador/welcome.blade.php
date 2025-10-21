@extends('layouts.app')

@section('content')
        <div class="container mt-5 text-center">
            <h1>Bienvenido, {{ $user->name }}</h1>
            <p>Tu rol es: <strong>{{ $user->role }}</strong></p>
            @if (session('success'))
                <div class="alert alert-success mt-3">
                    {{ session('success') }}
                </div>
            @endif
            @if($signature)
                <h3>Tu firma actual:</h3>
                <img src="{{ asset('storage/' . $signature->filename) }}" alt="Firma" width="200">
            @else
                <h3>No tienes firma registrada aún.</h3>
            @endif

            <form action="{{ route('evaluador.signature') }}" method="POST" enctype="multipart/form-data" class="mt-4">
                @csrf
                <label>Subir nueva firma:</label><br>
                <input type="file" name="signature" required>
                <br><br>
                <button type="submit" class="btn btn-primary">Guardar Firma</button>
            </form>

            <br>
            <a href="{{ route('logout') }}" class="btn btn-danger">Cerrar sesión</a>
        </div>
@endsection