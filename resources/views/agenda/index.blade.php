<x-salon-layout>
    <div class="as-page">
        <x-alertas />

        <div class="as-hero">
            <div>
                <p class="as-kicker">Administración</p>
                <h1 class="as-title">Agenda</h1>
                <p class="as-sub">Citas programadas por día o por semana.</p>
            </div>
            <div class="as-seg">
                <a class="{{ $vista === 'dia' ? 'on' : '' }}" href="{{ route('agenda.index', ['vista' => 'dia', 'fecha' => $fechaBase]) }}">Día</a>
                <a class="{{ $vista === 'semana' ? 'on' : '' }}" href="{{ route('agenda.index', ['vista' => 'semana', 'fecha' => $fechaBase]) }}">Semana</a>
            </div>
        </div>

        <div class="as-toolbar">
            <div class="as-nav">
                <a class="as-btn as-btn-ghost as-btn-sm" href="{{ route('agenda.index', ['vista' => $vista, 'fecha' => $anterior]) }}">← Anterior</a>
                <a class="as-btn as-btn-sm" href="{{ route('agenda.index', ['vista' => $vista]) }}">Hoy</a>
                <a class="as-btn as-btn-ghost as-btn-sm" href="{{ route('agenda.index', ['vista' => $vista, 'fecha' => $siguiente]) }}">Siguiente →</a>
            </div>
        </div>

        <div class="as-days {{ $vista === 'semana' ? 'semana' : '' }}">
            @foreach ($dias as $dia)
                @php $lista = $citas->get($dia->toDateString(), collect()); @endphp

                <div class="as-day {{ $dia->isToday() ? 'hoy' : '' }}">
                    <div class="as-day-head">
                        <div class="as-day-num">{{ $dia->format('j') }}</div>
                        <div class="as-day-name">
                            {{ $dia->copy()->locale('es')->translatedFormat('l') }}
                            <small>{{ $dia->copy()->locale('es')->translatedFormat('F Y') }}</small>
                        </div>
                        <span class="as-count">{{ $lista->count() }} {{ $lista->count() === 1 ? 'cita' : 'citas' }}</span>
                    </div>

                    @forelse ($lista as $c)
                        <div class="as-slot">
                            <span class="as-slot-time">{{ substr($c->hora, 0, 5) }}</span>
                            <div>
                                <strong>{{ $c->usuario->name ?? '—' }}</strong>
                                <small>{{ $c->servicios->pluck('nombre')->implode(', ') }}</small>
                            </div>
                            <span class="as-slot-price">${{ number_format($c->servicios->sum('precio'), 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <div class="as-empty">🌿 Sin citas este día</div>
                    @endforelse
                </div>
            @endforeach
        </div>
    </div>
</x-salon-layout>