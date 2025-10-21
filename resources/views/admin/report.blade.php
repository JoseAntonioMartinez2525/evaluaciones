<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte de {{ $user->name }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 20px;
        }

        h1 {
            text-align: center;
        }

        .firma {
            text-align: center;
            margin-top: 30px;
        }

        img {
            max-height: 120px;
        }
    </style>
</head>

<body>
    <h1>Reporte del usuario</h1>

    <p><strong>Nombre:</strong> {{ $user->name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Rol:</strong> {{ $user->role }}</p>

    <div class="firma">
        <h3>Firma registrada</h3>
        @if($user->signature)
            <img src="{{ public_path('storage/' . $user->signature->filename) }}" alt="Firma">
        @else
            <p>No tiene firma registrada.</p>
        @endif
    </div>
</body>

</html>