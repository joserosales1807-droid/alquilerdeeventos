<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro de cliente | Eventos Élite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --color-principal: #4a1d6b; --color-oscuro: #2a0f3d; --color-acento: #e0a526; }
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px 0;
               background: linear-gradient(135deg, var(--color-oscuro), var(--color-principal)); }
        .caja { width: 100%; max-width: 440px; border: 0; border-radius: 14px; }
        .marca { color: var(--color-oscuro); font-weight: 700; font-size: 1.5rem; }
        .marca .bi { color: var(--color-acento); }
        .btn-acento { background: var(--color-acento); color: #2a0f3d; font-weight: 600; border: 0; }
        .btn-acento:hover { background: #c78f17; color: #fff; }
    </style>
</head>
<body>
    <div class="container px-3">
        <div class="card caja shadow-lg mx-auto">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="marca"><i class="bi bi-stars me-1"></i>Eventos Élite</div>
                    <p class="text-muted mb-0">Crea tu cuenta de cliente</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre completo</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required autofocus>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirmar secret~+removed</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn btn-acento w-100 py-2"><i class="bi bi-person-plus me-1"></i> Crear cuenta</button>
                </form>

                <div class="text-center mt-4 small">
                    ¿Ya tienes cuenta? <a href="{{ route('login') }}" style="color: var(--color-principal);">Inicia sesión</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>