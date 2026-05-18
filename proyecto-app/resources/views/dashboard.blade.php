<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Seguro</title>
</head>
<body>
    <div style="margin: 50px; text-align: center;">
        <h1>¡Bienvenido, {{ $usuarioActivo }}!</h1>
        <p>Has accedido correctamente porque tu <strong>variable de sesión</strong> está activa en el servidor de Laravel.</p>
        
        <hr style="width: 50%;">

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" style="background-color: #ff4d4d; color: white; padding: 5px 10px; border: none; cursor: pointer;">
                Cerrar Sesión (Destruir Variable)
            </button>
        </form>
    </div>
</body>
</html>