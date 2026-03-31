<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página no encontrada</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <div class="container vh-100 d-flex flex-column justify-content-center align-items-center">
        <h1 class="display-1 fw-bold text-primary">404</h1>
        <p class="fs-3"> <span class="text-danger">¡Oops!</span> Página no encontrada.</p>
        <p class="lead">
            El animal que buscas no está en nuestro zoológico.
        </p>
        <a href="{{ url('/') }}" class="btn btn-primary">Volver al Inicio</a>
    </div>
</body>
</html>
