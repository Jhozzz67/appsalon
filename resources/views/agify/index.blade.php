{{-- Predictor de edad: consume la API externa Agify.io --}}
<x-salon-layout titulo="Predictor de edad">

    <div class="pagina-encabezado">
        <div>
            <div class="etiqueta">API externa</div>
            <h1 class="pagina-titulo">Predictor de edad</h1>
            <p class="texto-suave">Usa la API pública Agify.io para estimar la edad probable según un nombre.</p>
        </div>
    </div>

    <x-alertas />

    <form method="POST" action="{{ route('agify.predict') }}" class="formulario">
        @csrf

        <div class="campo">
            <label for="name">Ingresa un nombre</label>
            <input id="name" name="name" type="text" required autofocus
                   value="{{ old('name') }}" placeholder="Ejemplo: Carlos, María, John">
            @error('name')
                <p class="error-campo">{{ $message }}</p>
            @enderror
        </div>

        <div class="acciones-form">
            <button type="submit" class="boton">Predecir edad</button>
            <a href="{{ url('/api/documentation') }}" class="boton boton-borde">Ver documentación API</a>
        </div>
    </form>

</x-salon-layout>