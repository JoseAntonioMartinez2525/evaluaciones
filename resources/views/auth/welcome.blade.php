<h2>Bienvenido, {{ $user->name }} (Administrador)</h2>
<p>Panel de control del administrador.</p>

<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Cerrar sesión</button>
</form>