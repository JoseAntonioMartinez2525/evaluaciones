@extends('layouts.app')
@section('title', 'Login')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-3">
                <h4>Login por correo</h4>
                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                        @if ($errors->has('email'))
                        <div class="text-danger">{{ $errors->first('email') }}</div> @endif
                    </div>
                    <button class="btn btn-primary">Entrar</button>
                </form>
                <p class="mt-3 text-muted">Usa el correo que está en la lista fija de usuarios.</p>
            </div>
        </div>
    </div>
@endsection