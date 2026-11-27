<x-salon-layout>
    <div class="as-page">
        <x-alertas />

        <div class="as-hero">
            <div>
                <p class="as-kicker">Reportes</p>
                <h1 class="as-title">Reporte de ingresos</h1>
                <p class="as-sub">Ingresos por servicio, filtrados por período y servicio.</p>
            </div>
            <div class="as-hero-actions">
                <a class="as-btn as-btn-ghost" href="{{ route('reportes.index') }}">← Reportes</a>
            </div>
        </div>

        <form method="GET" class="as-card">
            <div class="as-fields">
                <label class="as-field">Desde <input type="date" name="desde" value="{{ $desde }}"></label>
                <label class="as-field">Hasta <input type="date" name="hasta" value="{{ $hasta }}"></label>
                <label class="as-field">Servicio
                    <select name="servicio_id">
                        <option value="">Todos</option>
                        @foreach ($servicios as $s)
                            <option value="{{ $s->id }}" @selected((string) $servicioId === (string) $s->id)>{{ $s->nombre }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="as-btn">Filtrar</button>
                <button type="submit" class="as-btn as-btn-ghost" name="pdf" value="1">⬇ PDF</button>
            </div>
        </form>

        <div class="as-stats">
            <div class="as-stat"><div class="as-stat-ico">✂️</div><div><b>{{ $totalCitas }}</b><span>Servicios realizados</span></div></div>
            <div class="as-stat"><div class="as-stat-ico">💰</div><div><b>${{ number_format($totalGeneral, 0, ',', '.') }}</b><span>Ingresos</span></div></div>
        </div>

        @php $maximo = max((float) collect($filas)->max('ingresos'), 1); @endphp

        <div class="as-card as-table-wrap">
            <table class="as-table">
                <thead>
                    <tr><th>Servicio</th><th class="as-right">Cantidad</th><th>Peso</th><th class="as-right">Ingresos</th></tr>
                </thead>
                <tbody>
                    @forelse ($filas as $f)
                        <tr>
                            <td><strong>{{ $f->nombre }}</strong></td>
                            <td class="as-right">{{ $f->cantidad }}</td>
                            <td><div class="as-bar"><i style="width: {{ round(($f->ingresos / $maximo) * 100) }}%"></i></div></td>
                            <td class="as-right">${{ number_format($f->ingresos, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="as-center">No hay datos con esos filtros.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-salon-layout>