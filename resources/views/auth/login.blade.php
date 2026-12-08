<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión | Eventos Élite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --color-principal: #4a1d6b; --color-oscuro: #2a0f3d; --color-acento: #e0a526; }
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center;
               background: linear-gradient(135deg, var(--color-oscuro), var(--color-principal)); }
        .caja { width: 100%; max-width: 410px; border: 0; border-radius: 14px; }
        .marca { color: var(--color-oscuro); font-weight: 700; font-size: 1.5rem; }
        .marca .bi { color: var(--color-acento); }
        .btn-acento { background: var(--color-acento); color: #2a0f3d; font-weight: 600; border: 0; }
        .btn-acento:hover { background: #c78f17; color: #fff; }
        .form-control:focus { border-color: var(--color-principal); box-shadow: 0 0 0 .2rem rgba(74, 29, 107, .2); }
    </style>
</head>
<body>
    <div class="container px-3">
        <div class="card caja shadow-lg mx-auto">
            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">
                    <div class="marca"><i class="bi bi-stars me-1"></i>Eventos Élite</div>
                    <p class="text-muted mb-0">Acceso al sistema</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger py-2">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Correo o contraseña incorrectos.
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-success py-2">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="correo@empresa.com" required autofocus autocomplete="username">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input id="password" type="password" name="password"
                               class="form-control" required autocomplete="current-password">
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Recordarme</label>
                    </div>

                    <button type="submit" class="btn btn-acento w-100 py-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Iniciar sesión
                    </button>
                </form>

                <div class="text-center mt-3 small">
                    ¿Eres cliente? <a href="{{ route('register') }}" style="color: var(--color-principal);">Regístrate aquí</a>
                </div>

                <div class="text-center mt-4">
                    <a href="{{ url('/') }}" class="text-decoration-none small" style="color: var(--color-principal);">
                        <i class="bi bi-arrow-left"></i> Volver al sitio
                    </a>
                </div>

            </div>
        </div>
    </div>
</body>
</html>