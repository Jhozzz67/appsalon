{{-- Lista de citas: el cliente ve las suyas, el administrador ve todas --}}
<x-salon-layout titulo="Mis citas">

    @php
        $esAdmin = auth()->check() && auth()->user()->role === 'admin';
    @endphp

    <div class="pagina-encabezado">
        <div>
            <div class="etiqueta">{{ $esAdmin ? 'Administración' : 'Mi cuenta' }}</div>
            <h1 class="pagina-titulo">{{ $esAdmin ? 'Todas las citas' : 'Mis citas' }}</h1>
            <p class="texto-suave">Total de citas: <strong>{{ $citas->count() }}</strong></p>
        </div>

        <a href="{{ route('citas.create') }}" class="boton">Reservar cita</a>
    </div>

    <x-alertas />

    <div class="lista-citas">
        @forelse ($citas as $cita)
            <article class="cita-tarjeta">
                <div class="cita-fecha">
                    <strong>{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</strong>
                    <span>{{ substr($cita->hora, 0, 5) }}</span>
                </div>

                <div class="cita-detalle">
                    @if ($esAdmin)
                        <p class="texto-suave">Cliente: <strong>{{ $cita->usuario->name ?? '—' }}</strong></p>
                    @endif

                    <ul class="cita-servicios-lista">
                        @foreach ($cita->servicios as $servicio)
                            <li>{{ $servicio->nombre }} <span class="texto-suave">${{ number_format($servicio->precio, 2) }}</span></li>
                        @endforeach
                    </ul>
                </div>

                <div class="cita-acciones">
                    <span class="precio">${{ number_format($cita->servicios->sum('precio'), 2) }}</span>

                    <form method="POST"
                          action="{{ route('citas.destroy', $cita) }}"
                          class="form-inline"
                          onsubmit="return confirm('¿Cancelar esta cita?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="boton boton-peligro boton-chico">Cancelar</button>
                        <a href="{{ route('citas.reagendar', $cita) }}" class="rep-btn rep-sec">Reagendar</a>
                    </form>
                </div>
            </article>
        @empty
            <p class="texto-suave">Todavía no tienes citas. ¡Reserva la primera!</p>
        @endforelse
    </div>

</x-salon-layout>