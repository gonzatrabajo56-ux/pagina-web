<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Forzar que el footer quede abajo */
        html, body {
            height: 100%;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1; /* ocupa todo el espacio disponible */
        }
    </style>
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">gestion de proyectos</a>
        </div>
    </nav>

    <!-- Contenido principal -->
    <main class="container text-center mt-5">
        <h1 class="display-4">Bienvenido a la aplicación</h1>
        <p class="lead">Aquí podrás gestionar proyectos y dejar requerimientos fácilmente.</p>

        <div class="mt-4">
            <a href="{{ route('proyectos.index') }}" class="btn btn-success btn-lg">
                Ver Proyectos
            </a>
            <a href="{{ route('proyectos.create') }}" class="btn btn-outline-primary btn-lg">
                Crear Proyecto
            </a>
        </div>
    </main>

    <!-- Footer fijo abajo -->
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <p>&copy; {{ date('Y') }} Mi Aplicación - Todos los derechos reservados</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

