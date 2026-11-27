{{-- Catálogo de servicios: el cliente reserva, el administrador gestiona --}}
<x-salon-layout titulo="Servicios">

    @php
        $esAdmin = auth()->check() && auth()->user()->role === 'admin';
    @endphp

    <div class="pagina-encabezado">
        <div>
            <div class="etiqueta">Catálogo</div>
            <h1 class="pagina-titulo">Servicios</h1>
            <p class="texto-suave">Total de servicios disponibles: <strong>{{ $total }}</strong></p>
        </div>

        @if ($esAdmin)
            <a href="{{ route('servicios.create') }}" class="boton">Nuevo servicio</a>
        @endif
    </div>

    <x-alertas />

    <div class="grid-servicios">
        @forelse ($servicios as $servicio)
            <article class="tarjeta-servicio">

                {{-- Foto: public/img/servicios/{id}.jpg (si no existe, se ve un recuadro) --}}
                @if (file_exists(public_path('img/servicios/' . $servicio->id . '.jpg')))
                    <img class="tarjeta-foto"
                         src="{{ asset('img/servicios/' . $servicio->id . '.jpg') }}"
                         alt="{{ $servicio->nombre }}">
                @else
                    <div class="tarjeta-foto foto-vacia">{{ $servicio->nombre }}</div>
                @endif

                <div class="tarjeta-cuerpo">
                    <h3>{{ $servicio->nombre }}</h3>

                    @if ($servicio->duracion)
                        <p class="texto-suave">Duración: {{ $servicio->duracion }} min</p>
                    @endif

                    <div class="tarjeta-pie">
                        <span class="precio">${{ number_format($servicio->precio, 2) }}</span>

                        @if ($esAdmin)
                            <div class="acciones">
                                <a href="{{ route('servicios.edit', $servicio) }}"
                                   class="boton boton-borde boton-chico">Editar</a>

                                <form method="POST"
                                      action="{{ route('servicios.destroy', $servicio) }}"
                                      class="form-inline"
                                      onsubmit="return confirm('¿Eliminar el servicio {{ e($servicio->nombre) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="boton boton-peligro boton-chico">Eliminar</button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('citas.create', ['servicio' => $servicio->id]) }}"
                               class="boton boton-borde boton-chico">Reservar</a>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <p class="texto-suave">Todavía no hay servicios registrados.</p>
        @endforelse
    </div>

</x-salon-layout>