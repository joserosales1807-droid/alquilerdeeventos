<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Eventos Élite | Organización de eventos corporativos y celebraciones')</title>
    <meta name="description" content="Organizamos eventos corporativos, celebraciones y actividades sociales.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --color-principal: #4a1d6b;
            --color-oscuro: #2a0f3d;
            --color-acento: #e0a526;
        }
        html { scroll-behavior: smooth; }
        body { font-family: 'Segoe UI', system-ui, Arial, sans-serif; }
        section[id] { scroll-margin-top: 70px; }

        .btn-acento { background: var(--color-acento); color: #2a0f3d; font-weight: 600; border: 0; }
        .btn-acento:hover { background: #c78f17; color: #fff; }
        .btn-outline-acento { border: 2px solid var(--color-acento); color: var(--color-acento); font-weight: 600; }
        .btn-outline-acento:hover { background: var(--color-acento); color: #2a0f3d; }

        .titulo-seccion { color: var(--color-principal); font-weight: 700; }
        .linea { width: 70px; height: 4px; background: var(--color-acento); border-radius: 2px; margin: 12px auto 0; }
    </style>

    @stack('estilos')
</head>
<body>

    @yield('contenido')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>