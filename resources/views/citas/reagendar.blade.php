<x-salon-layout>
    <div class="pagina">
        <x-alertas />

        <h1>Reagendar cita</h1>
        <p class="rep-sub">
            Cita actual: {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }} a las {{ substr($cita->hora, 0, 5) }}
            · {{ $cita->servicios->pluck('nombre')->implode(', ') }}
        </p>

        <form method="POST" action="{{ route('citas.reagendar.update', $cita) }}" class="rep-card">
            @csrf
            @method('PUT')

            <div class="rep-filtros">
                <label>Nueva fecha
                    <input type="date" id="fecha" name="fecha" min="{{ now()->toDateString() }}"
                           value="{{ old('fecha', \Carbon\Carbon::parse($cita->fecha)->toDateString()) }}" required>
                </label>
                <label>Nueva hora
                    <select id="hora" name="hora" required>
                        <option value="">Cargando…</option>
                    </select>
                </label>
            </div>

            <div class="rep-botones">
                <button type="submit" class="rep-btn">Guardar cambio</button>
                <a href="{{ route('citas.index') }}" class="rep-btn rep-sec">Cancelar</a>
            </div>
        </form>
    </div>

    <script>
        const fecha = document.getElementById('fecha');
        const hora = document.getElementById('hora');
        const url = @json(route('citas.horas'));
        const citaId = @json($cita->id);
        const horaActual = @json(old('hora', substr($cita->hora, 0, 5)));

        async function cargar(seleccion) {
            if (!fecha.value) {
                hora.innerHTML = '<option value="">Elige una fecha</option>';
                return;
            }
            hora.innerHTML = '<option value="">Cargando…</option>';
            try {
                const r = await fetch(url + '?fecha=' + fecha.value + '&ignorar=' + citaId, {
                    headers: { 'Accept': 'application/json' }
                });
                const d = await r.json();
                if (!d.horas || d.horas.length === 0) {
                    hora.innerHTML = '<option value="">Sin horas disponibles ese día</option>';
                    return;
                }
                hora.innerHTML = d.horas.map(function (h) {
                    return '<option value="' + h + '"' + (h === seleccion ? ' selected' : '') + '>' + h + '</option>';
                }).join('');
            } catch (e) {
                hora.innerHTML = '<option value="">Error al cargar las horas</option>';
            }
        }

        fecha.addEventListener('change', function () { cargar(null); });
        cargar(horaActual);
    </script>
</x-salon-layout>