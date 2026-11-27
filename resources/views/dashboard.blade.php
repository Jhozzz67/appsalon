@php
    $usuario  = auth()->user();
    $esAdmin  = $usuario->role === 'admin';
    $hoy      = now()->toDateString();
    $hora     = (int) now()->format('G');
    $saludo   = $hora < 12 ? 'Buenos días' : ($hora < 19 ? 'Buenas tardes' : 'Buenas noches');

    if ($esAdmin) {
        $citasHoy      = \App\Models\Cita::whereDate('fecha', $hoy)->count();
        $citasTotal    = \App\Models\Cita::count();
        $clientes      = \App\Models\User::where('role', 'cliente')->count();
        $serviciosTotal = \App\Models\Servicio::count();
        $ingresos      = \Illuminate\Support\Facades\DB::table('citas_servicios')
                            ->join('servicios', 'servicios.id', '=', 'citas_servicios.servicioId')
                            ->sum('servicios.precio');
        $proximas      = \App\Models\Cita::with(['usuario', 'servicios'])
                            ->whereDate('fecha', '>=', $hoy)->orderBy('fecha')->orderBy('hora')->limit(5)->get();
        $top           = \App\Models\Servicio::withCount('citas')->orderByDesc('citas_count')->limit(5)->get();
        $maxTop        = max((int) $top->max('citas_count'), 1);
    } else {
        $misCitas = \App\Models\Cita::where('usuarioId', $usuario->id)->count();
        $proximas = \App\Models\Cita::with('servicios')->where('usuarioId', $usuario->id)
                        ->whereDate('fecha', '>=', $hoy)->orderBy('fecha')->orderBy('hora')->limit(5)->get();
    }
@endphp

<x-salon-layout>
    <div class="as-page">
        <x-alertas />

        {{-- Cabecera --}}
        <div class="as-hero">
            <div>
                <p class="as-kicker">{{ $esAdmin ? 'Administración' : 'Mi panel' }}</p>
                <h1 class="as-title">{{ $saludo }}, {{ $usuario->name }} 👋</h1>
                <p class="as-sub">
                    {{ $esAdmin ? 'Este es el resumen de tu salón hoy.' : 'Aquí tienes el resumen de tus citas.' }}
                </p>
            </div>
            <div class="as-hero-actions">
                <a class="as-btn" href="{{ route('citas.create') }}">✂️ Reservar cita</a>
                <a class="as-btn as-btn-ghost" href="{{ route('citas.index') }}">📅 {{ $esAdmin ? 'Todas las citas' : 'Mis citas' }}</a>
            </div>
        </div>

        @if ($esAdmin)
            {{-- Estadísticas --}}
            <div class="as-stats">
                <div class="as-stat"><div class="as-stat-ico">🗓️</div><div><b>{{ $citasHoy }}</b><span>Citas de hoy</span></div></div>
                <div class="as-stat"><div class="as-stat-ico">📅</div><div><b>{{ $citasTotal }}</b><span>Citas en total</span></div></div>
                <div class="as-stat"><div class="as-stat-ico">👥</div><div><b>{{ $clientes }}</b><span>Clientes</span></div></div>
                <div class="as-stat"><div class="as-stat-ico">✂️</div><div><b>{{ $serviciosTotal }}</b><span>Servicios</span></div></div>
                <div class="as-stat"><div class="as-stat-ico">💰</div><div><b>${{ number_format($ingresos, 0, ',', '.') }}</b><span>Ingresos estimados</span></div></div>
            </div>

            {{-- Accesos rápidos --}}
            <div class="as-quick">
                <a href="{{ route('agenda.index') }}"><span>🗓️</span> Agenda</a>
                <a href="{{ route('reportes.index') }}"><span>📊</span> Reportes</a>
                <a href="{{ route('usuarios.index') }}"><span>👥</span> Usuarios</a>
                <a href="{{ route('horarios.index') }}"><span>🕘</span> Horarios</a>
            </div>
        @else
            <div class="as-stats">
                <div class="as-stat"><div class="as-stat-ico">📅</div><div><b>{{ $misCitas }}</b><span>Mis citas</span></div></div>
                <div class="as-stat"><div class="as-stat-ico">⏳</div><div><b>{{ $proximas->count() }}</b><span>Próximas</span></div></div>
            </div>
        @endif

        <div class="as-dash">
            {{-- Próximas citas --}}
            <section class="as-card">
                <h2>⏰ Próximas citas</h2>

                @forelse ($proximas as $c)
                    @php $f = \Carbon\Carbon::parse($c->fecha); @endphp
                    <div class="as-next">
                        <div class="as-next-date">
                            <b>{{ $f->format('j') }}</b>
                            <span>{{ $f->copy()->locale('es')->translatedFormat('M') }}</span>
                        </div>
                        <div class="as-next-info">
                            <strong>
                                {{ substr($c->hora, 0, 5) }}
                                @if ($esAdmin) · {{ $c->usuario->name ?? '—' }} @endif
                            </strong>
                            <small>{{ $c->servicios->pluck('nombre')->implode(', ') }}</small>
                        </div>
                        <span class="as-slot-price">${{ number_format($c->servicios->sum('precio'), 0, ',', '.') }}</span>
                    </div>
                @empty
                    <div class="as-empty">
                        🌿 No hay citas próximas.<br>
                        <a class="as-btn as-btn-sm" style="margin-top:.8rem;" href="{{ route('citas.create') }}">Reservar una cita</a>
                    </div>
                @endforelse

                @if ($proximas->count())
                    <a class="as-link" href="{{ route('citas.index') }}">Ver todas las citas →</a>
                @endif
            </section>

            {{-- Servicios más pedidos (admin) --}}
            @if ($esAdmin)
                <section class="as-card">
                    <h2>🏆 Servicios más pedidos</h2>

                    @foreach ($top as $i => $s)
                        <div class="as-rank">
                            <span class="as-rank-n">{{ $i + 1 }}</span>
                            <div class="as-rank-body">
                                <div class="as-rank-top">
                                    <strong>{{ $s->nombre }}</strong>
                                    <small>{{ $s->citas_count }} {{ $s->citas_count == 1 ? 'reserva' : 'reservas' }}</small>
                                </div>
                                <div class="as-bar"><i style="width: {{ round(($s->citas_count / $maxTop) * 100) }}%"></i></div>
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif
        </div>
    </div>
</x-salon-layout>