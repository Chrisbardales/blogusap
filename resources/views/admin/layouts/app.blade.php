<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel administrativo') - Blog USAP</title>

    {{-- Estilos compilados por Vite --}}
    @vite(['resources/css/app.css'])

    {{-- Bootstrap Icons para el sidebar --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @yield('styles')
</head>
<body class="admin-body">

    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar__logo">
            <img src="{{ asset('assets/img/logo-usap.jpg') }}" alt="USAP" onerror="this.style.display='none'">
        </div>

        <nav class="sidebar__nav">
            <a href="{{ url('/') }}" class="sidebar__link" target="_blank">
                <i class="bi bi-house-door"></i>
                <span>Home</span>
            </a>

            <a href="{{ route('admin.posts.index') }}"
               class="sidebar__link {{ request()->routeIs('admin.posts.*') ? 'is-active' : '' }}">
                <i class="bi bi-person"></i>
                <span>Artículos</span>
            </a>

            <a href="#" class="sidebar__link sidebar__link--disabled">
                <i class="bi bi-briefcase"></i>
                <span>Bolsa de Empleo</span>
            </a>

            <a href="#" class="sidebar__link sidebar__link--disabled">
                <i class="bi bi-gear"></i>
                <span>Configuraciones</span>
            </a>
        </nav>
    </aside>

    {{-- Contenido principal --}}
    <div class="admin-main">

        {{-- Topbar --}}
        <header class="topbar">
            <button class="topbar__toggle" id="sidebarToggle" aria-label="Menú">
                <i class="bi bi-list"></i>
            </button>

            <div class="topbar__user" id="userMenu">
                <button class="topbar__user-btn">
                    <span>{{ auth()->user()->name }}</span>
                    <i class="bi bi-chevron-down"></i>
                </button>

                <div class="topbar__dropdown" id="userDropdown">
                    <div class="topbar__dropdown-info">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ auth()->user()->email }}</small>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="topbar__dropdown-item">
                            <i class="bi bi-box-arrow-right"></i>
                            Cerrar sesión
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Contenido específico de cada página --}}
        <main class="admin-content">
            {{-- Mensajes flash --}}
            @if(session('success'))
                <div class="alert alert--success">
                    <i class="bi bi-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert--error">
                    <i class="bi bi-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- Scripts --}}
    <script>
        // Toggle del dropdown de usuario
        const userBtn = document.querySelector('.topbar__user-btn');
        const userDropdown = document.getElementById('userDropdown');

        if (userBtn) {
            userBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                userDropdown.classList.toggle('is-open');
            });

            document.addEventListener('click', (e) => {
                if (!e.target.closest('#userMenu')) {
                    userDropdown.classList.remove('is-open');
                }
            });
        }

        // Toggle del sidebar en pantallas pequeñas
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('is-open');
            });
        }
    </script>

    @yield('scripts')
</body>
</html>