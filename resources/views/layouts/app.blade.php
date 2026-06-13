<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Blog USAP')</title>

    {{-- Estilos compilados por Vite --}}
    @vite(['resources/css/app.css'])
</head>
<body>
    @yield('content')

    @yield('scripts')
</body>
</html>