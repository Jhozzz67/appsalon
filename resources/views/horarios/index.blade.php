<x-salon-layout>
    <div class="as-page">
        <x-alertas />

        <div class="as-hero">
            <div>
                <p class="as-kicker">Administración</p>
                <h1 class="as-title">Horarios del salón</h1>
                <p class="as-sub">Define a qué horas atiende cada día y bloquea días especiales como festivos o vacaciones.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('horarios.guardar') }}" class="as-card">
            @csrf
            @method('PUT')

            <h2>🕘 Horario semanal</h2>
            <div class="as-table-wrap">
                <table class="as-table">
                    <thead>
                        <tr><th>Día</th><th>Abierto</th><th>Apertura</th><th>Cierre</th><th>Pausa desde</th><th>Pausa hasta</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($dias as $numero => $nombre)
                            @php $h = $horarios->get($numero); @endphp
                            <tr>
                                <td><strong>{{ $nombre }}</strong></td>
                                <td>
                                    <label class="as-switch">
                                        <input type="checkbox" name="dias[{{ $numero }}][abierto]" value="1" @checked($h ? $h->abierto : $numero !== 0)>
                                        <span></span>
                                    </label>
                                </td>
                                <td><input type="time" name="dias[{{ $numero }}][apertura]" value="{{ $h ? substr($h->apertura, 0, 5) : '09:00' }}" required></td>
                                <td><input type="time" name="dias[{{ $numero }}][cierre]" value="{{ $h ? substr($h->cierre, 0, 5) : '18:00' }}" required></td>
                                <td><input type="time" name="dias[{{ $numero }}][pausa_inicio]" value="{{ $h && $h->pausa_inicio ? substr($h->pausa_inicio, 0, 5) : '' }}"></td>
                                <td><input type="time" name="dias[{{ $numero }}][pausa_fin]" value="{{ $h && $h->pausa_fin ? substr($h->pausa_fin, 0, 5) : '' }}"></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top:1rem;">
                <button type="submit" class="as-btn">💾 Guardar horario</button>
            </div>
        </form>

        <div class="as-card">
            <h2>⛔ Días bloqueados</h2>

            <form method="POST" action="{{ route('horarios.bloquear') }}" class="as-fields" style="margin-bottom:1rem;">
                @csrf
                <label class="as-field">Fecha <input type="date" name="fecha" min="{{ now()->toDateString() }}" required></label>
                <label class="as-field" style="flex:2 1 220px;">Motivo <input type="text" name="motivo" maxlength="120" placeholder="Ej: Festivo"></label>
                <button type="submit" class="as-btn">Bloquear día</button>
            </form>

            <div class="as-table-wrap">
                <table class="as-table" style="min-width:0;">
                    <tbody>
                        @forelse ($bloqueados as $b)
                            <tr>
                                <td><strong>{{ $b->fecha->format('d/m/Y') }}</strong></td>
                                <td>{{ $b->motivo ?: '—' }}</td>
                                <td class="as-right">
                                    <form method="POST" action="{{ route('horarios.desbloquear', $b) }}" class="as-form-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="as-btn as-btn-sm as-btn-ghost">Desbloquear</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td class="as-center">No hay días bloqueados. 🎉</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-salon-layout>