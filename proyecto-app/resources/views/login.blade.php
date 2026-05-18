<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Variables de Sesión</title>
</head>
<body>
    <div style="margin: 50px auto; width: 300px; text-align: center;">
        <h2>Iniciar Sesión</h2>

        @if(session('error'))
            <p style="color: red;">{{ session('error') }}</p>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf <label>Usuario:</label><br>
            <input type="text" name="username" required><br><br>
            
            <label>Contraseña:</label><br>
            <input type="password" name="password" required><br><br>
            
            <button type="submit">Ingresar</button>
        </form>
    </div>
</body>
</html>