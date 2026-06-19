<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar sesión - Blog USAP</title>
    @vite(['resources/css/app.css'])
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1 class="login-title">Blog USAP</h1>
                <p class="login-subtitle">Panel administrativo</p>
            </div>

            <form action="{{ route('login') }}" method="POST" class="login-form">
                @csrf

                @if ($errors->any())
                    <div class="login-alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="login-field">
                    <label for="email" class="login-label">Correo electrónico</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="login-input"
                        value="{{ old('email') }}"
                        placeholder="ejemplo@blogusap.com"
                        autofocus
                        required
                    >
                </div>

                <div class="login-field">
                    <label for="password" class="login-label">Contraseña</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="login-input"
                        placeholder="••••••••"
                        required
                    >
                </div>

                <div class="login-remember">
                    <label>
                        <input type="checkbox" name="remember">
                        <span>Recordarme</span>
                    </label>
                </div>

                <button type="submit" class="login-btn">Iniciar sesión</button>
            </form>

            <div class="login-footer">
                <a href="{{ url('/') }}">← Volver al blog</a>
            </div>
        </div>
    </div>
</body>
</html>