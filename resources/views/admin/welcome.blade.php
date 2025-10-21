@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h1 class="text-center mb-4">Panel de Administración</h1>

        <table class="table table-bordered text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Firma</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($evaluadores as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role }}</td>
                        <td>
                            @if($user->signature)
                                <img src="{{ asset('storage/' . $user->signature->filename) }}" alt="Firma" width="100">
                            @else
                                <span class="text-muted">Sin firma</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.preview.pdf', $user->id) }}" target="_blank"
                                class="btn btn-secondary btn-sm">
                                Ver PDF
                            </a>
                        </td>
                        <td>
                            <a href="{{ route('admin.download.pdf', $user->id) }}" class="btn btn-primary btn-sm">Descargar
                                PDF</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('logout') }}" class="btn btn-danger mt-3">Cerrar sesión</a>
    </div>
@endsection