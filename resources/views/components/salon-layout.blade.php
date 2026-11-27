{{-- Layout propio de AppSalon. Uso: <x-salon-layout titulo="Servicios"> ... </x-salon-layout> --}}
@props(['titulo' => 'AppSalon'])

@php
    $rutaCita = Route::has('citas.create')
        ? route('citas.create')
        : (Route::has('servicios.index') ? route('servicios.index') : '#');
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $titulo }} – AppSalon</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/appsalon-ui.css') }}">
</head>
<body>

<header class="contenedor nav">
    <a href="{{ url('/') }}" class="logo">App<span>Salon</span></a>

    <nav class="nav-links" aria-label="Principal">
        <a href="{{ url('/') }}">Inicio</a>

        @auth
            <a href="{{ route('servicios.index') }}">Servicios</a>
            <a href="{{ route('citas.index') }}">Mis citas</a>
            <a href="{{ route('agify.index') }}">Predictor de edad</a>
            <a href="{{ route('dashboard') }}">Mi cuenta</a>

            <form method="POST" action="{{ route('logout') }}" class="form-inline">
                @csrf
                <button type="submit" class="nav-boton">Cerrar sesión</button>
            </form>
        @else
            @if (Route::has('login'))
                <a href="{{ route('login') }}">Iniciar sesión</a>
            @endif
            @if (Route::has('register'))
                <a href="{{ route('register') }}">Registrarse</a>
            @endif
        @endauth
        @if (auth()->user()->role === 'admin')
    <a href="{{ route('reportes.index') }}">Reportes</a>
    <a href="{{ route('agenda.index') }}">Agenda</a>
    <a href="{{ route('usuarios.index') }}">Usuarios</a>
    <a href="{{ route('horarios.index') }}">Horarios</a>
@endif

        <a href="{{ $rutaCita }}" class="boton boton-chico">Reservar cita</a>
    </nav>
</header>

<main class="contenedor pagina">
    {{ $slot }}
</main>

<footer class="pie">
    <div class="contenedor pie-copy" style="border-top:0;margin-top:0;padding-top:0">
        © {{ date('Y') }} AppSalon. Todos los derechos reservados.
    </div>
</footer>

</body>
</html>