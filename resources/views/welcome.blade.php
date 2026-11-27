<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AppSalon</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

{{-- Ruta de "Reservar cita": si todavía no existe la ruta 'citas.create', el botón apunta a "#" --}}
@php
    if (Route::has('citas.create')) {
        $rutaCita = route('citas.create');
    } elseif (Route::has('login')) {
        $rutaCita = auth()->check() ? route('servicios.index') : route('login');
    } else {
        $rutaCita = '#';
    }
@endphp

{{-- ===== MENÚ ===== --}}
<header class="contenedor nav">
    <a href="{{ url('/') }}" class="logo">App<span>Salon</span></a>

    <nav class="nav-links" aria-label="Principal">
        <a href="#servicios">Servicios</a>
        <a href="#galeria">Galería</a>
        <a href="#como-reservar">Cómo reservar</a>

        @auth
            <a href="{{ url('/dashboard') }}">Mi cuenta</a>
        @else
            @if (Route::has('login'))
                <a href="{{ route('login') }}">Iniciar sesión</a>
            @endif
        @endauth

        <a href="{{ $rutaCita }}" class="boton boton-chico">Reservar cita</a>
    </nav>
</header>

{{-- ===== PORTADA ===== --}}
<section class="hero contenedor">
    <div class="hero-texto">
        <div class="etiqueta">Salón de belleza</div>
        <h1 class="hero-titulo">Tu estilo, tu cita, tu momento.</h1>
        <p class="hero-sub">Reserva en línea tu corte, peinado o tratamiento. Elige todos los servicios que necesitas y deja tu cita lista en minutos.</p>
        <div class="hero-botones">
            <a href="{{ $rutaCita }}" class="boton">Reservar mi cita</a>
            <a href="#servicios" class="boton boton-borde">Ver servicios</a>
        </div>
    </div>

    {{-- Para poner tu foto: public/img/portada.jpg  y cambia el div por:
         <img class="hero-foto" src="{{ asset('img/portada.jpg') }}" alt="Corte de cabello"> --}}
  <img class="hero-foto" src="{{ asset('img/portada.png') }}" alt="Corte de cabello">
{{-- ===== SERVICIOS (vienen de la base de datos) ===== --}}
<section id="servicios" class="seccion seccion-alt">
    <div class="contenedor">
        <div class="seccion-titulo">
            <div class="etiqueta">Servicios</div>
            <h2>Elige lo que necesitas</h2>
            <p>Combina varios servicios en una sola cita.</p>
        </div>

        <div class="grid-servicios">
            @foreach ($servicios as $servicio)
                <article class="tarjeta-servicio">
                    {{-- Foto del servicio: cámbialo por <img src="{{ asset('img/servicios/' . $servicio->id . '.jpg') }}" alt="{{ $servicio->nombre }}"> --}}
                    @if (file_exists(public_path('img/servicios/' . $servicio->id . '.jpg')))
                        <img class="tarjeta-foto" src="{{ asset('img/servicios/' . $servicio->id . '.jpg') }}" alt="{{ $servicio->nombre }}">
                                @else
                                <div class="tarjeta-foto foto-vacia">{{ $servicio->nombre }}</div>
                                @endif
                    <div class="tarjeta-cuerpo">
                        <h3>{{ $servicio->nombre }}</h3>
                        <div class="tarjeta-pie">
                            <span class="precio">${{ number_format($servicio->precio, 0) }}</span>
                            <a href="{{ $rutaCita }}" class="boton boton-borde boton-chico">Reservar</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== GALERÍA ===== --}}
<section id="galeria" class="seccion">
    <div class="contenedor">
        <div class="seccion-titulo">
            <div class="etiqueta">Galería</div>
            <h2>Cortes y estilos</h2>
        </div>

        {{-- Cada div.foto-vacia se reemplaza por una <img> con tus fotos en public/img/galeria/ --}}
        <div class="galeria">
            <img class="galeria-item galeria-grande" src="{{ asset('img/galeria/mujer.jpeg') }}" alt="Corte de mujer">
            <img class="galeria-item" src="{{ asset('img/galeria/hombre.jpg') }}" alt="Corte de hombre">
            <img class="galeria-item" src="{{ asset('img/galeria/barba.jpg') }}" alt="Barba">
            <img class="galeria-item" src="{{ asset('img/galeria/peinado.jpg') }}" alt="Peinado">
            <img class="galeria-item" src="{{ asset('img/galeria/tinte.jpg') }}" alt="Tinte">
            <img class="galeria-item" src="{{ asset('img/galeria/unas.jpg') }}" alt="Uñas">
            <img class="galeria-item" src="{{ asset('img/galeria/infantil.jpg') }}" alt="Corte infantil">
        </div>
    </div>
</section>

{{-- ===== CÓMO RESERVAR ===== --}}
<section id="como-reservar" class="seccion seccion-alt">
    <div class="contenedor">
        <div class="seccion-titulo">
            <div class="etiqueta">Cómo reservar</div>
            <h2>Tu cita en tres pasos</h2>
        </div>

        <div class="pasos">
            <div class="paso">
                <div class="paso-numero">1</div>
                <h3>Crea tu cuenta</h3>
                <p>Regístrate con tu correo y confirma tu cuenta para empezar.</p>
            </div>
            <div class="paso">
                <div class="paso-numero">2</div>
                <h3>Elige tus servicios</h3>
                <p>Selecciona uno o varios servicios y mira el total antes de confirmar.</p>
            </div>
            <div class="paso">
                <div class="paso-numero">3</div>
                <h3>Escoge fecha y hora</h3>
                <p>Reserva el día y la hora que mejor te quede y listo.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== LLAMADO FINAL ===== --}}
<section class="seccion">
    <div class="contenedor">
        <div class="cta">
            <div>
                <h2>¿Lista para tu próximo look?</h2>
                <p>Agenda hoy y elige el horario que prefieras.</p>
            </div>
            <a href="{{ $rutaCita }}" class="boton boton-oscuro">Reservar cita</a>
        </div>
    </div>
</section>

{{-- ===== PIE DE PÁGINA ===== --}}
<footer class="pie">
    <div class="contenedor pie-interno">
        <div>
            <div class="logo">App<span>Salon</span></div>
            <p>Sistema de citas para tu salón de belleza.</p>
        </div>
        <div>
            <strong>Horario</strong>
            <p>[DÍAS Y HORAS]</p>
        </div>
        <div>
            <strong>Contacto</strong>
            <p>[DIRECCIÓN]<br>[TELÉFONO]</p>
        </div>
    </div>
    <div class="contenedor pie-copy">© {{ date('Y') }} AppSalon. Todos los derechos reservados.</div>
</footer>

</body>
</html>