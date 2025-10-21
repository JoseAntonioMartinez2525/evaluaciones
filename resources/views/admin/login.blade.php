<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>

<body>
    <h2>Iniciar sesión</h2>

    <form method="POST" action="/login">
        @csrf
        <label>Email:</label>
        <input type="email" name="email" required>
        <button type="submit">Entrar</button>
    </form>

    @if($errors->any())
        <div style="color:red;">{{ $errors->first() }}</div>
    @endif
</body>

</html>