<x-salon-layout>
    <div class="as-page">
        <x-alertas />

        <div class="as-hero">
            <div>
                <p class="as-kicker">Reservas</p>
                <h1 class="as-title">Reserva tu cita</h1>
                <p class="as-sub">Elige uno o varios servicios, la fecha y la hora que más te convenga.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('citas.store') }}" class="as-booking">
            @csrf

            <div>
                {{-- 1. Servicios --}}
                <section class="as-card">
                    <h2><span class="as-step">1</span> Elige tus servicios</h2>
                    <p class="as-hint" style="margin-bottom:.9rem;">Toca un servicio para elegirlo. Vuelve a tocarlo para quitarlo.</p>

                    <div class="as-services">
                        @foreach ($servicios as $s)
                            <label class="as-service">
                                <input type="checkbox" name="servicios[]" value="{{ $s->id }}"
                                       data-nombre="{{ $s->nombre }}" data-precio="{{ $s->precio }}"
                                       @checked(in_array($s->id, array_map('intval', (array) old('servicios', $seleccionados))))>
                                <span class="as-service-box">
                                    <span class="as-service-name">{{ $s->nombre }}</span>
                                    <span class="as-service-meta">
                                        <span>⏱ {{ $s->duracion }} min</span>
                                        <b>${{ number_format($s->precio, 2) }}</b>
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('servicios')<p class="as-error">{{ $message }}</p>@enderror
                </section>

                {{-- 2. Fecha y hora --}}
                <section class="as-card">
                    <h2><span class="as-step">2</span> Fecha y hora</h2>

                    <label class="as-field" style="max-width:260px;margin-bottom:1rem;">Fecha
                        <input type="date" id="fecha" name="fecha" min="{{ now()->toDateString() }}"
                               value="{{ old('fecha', now()->toDateString()) }}" required>
                    </label>
                    @error('fecha')<p class="as-error">{{ $message }}</p>@enderror

                    <div class="as-meta-line"><span>Horas disponibles</span></div>
                    <div class="as-pills" id="horas"><span class="as-hint">Elige una fecha…</span></div>
                    @error('hora')<p class="as-error">{{ $message }}</p>@enderror
                </section>
            </div>

            {{-- Resumen --}}
            <aside class="as-card as-summary">
                <h2>🧾 Tu selección</h2>
                <ul class="as-sum-list" id="resumen"></ul>
                <p class="as-hint" id="vacio">Todavía no elegiste servicios.</p>
                <div class="as-meta-line"><span>Servicios elegidos</span><b id="cuenta">0</b></div>
                <div class="as-total"><span>Total</span><b id="total">$0.00</b></div>
                <button type="submit" class="as-btn">Confirmar cita</button>
            </aside>
        </form>
    </div>

    <script>
        (function () {
            const checks = document.querySelectorAll('input[name="servicios[]"]');
            const lista = document.getElementById('resumen');
            const vacio = document.getElementById('vacio');
            const cuenta = document.getElementById('cuenta');
            const total = document.getElementById('total');

            function actualizarResumen() {
                let suma = 0, n = 0, html = '';
                checks.forEach(function (c) {
                    if (c.checked) {
                        n++;
                        suma += parseFloat(c.dataset.precio);
                        html += '<li><span>' + c.dataset.nombre + '</span><span>$' + parseFloat(c.dataset.precio).toFixed(2) + '</span></li>';
                    }
                });
                lista.innerHTML = html;
                vacio.style.display = n ? 'none' : 'block';
                cuenta.textContent = n;
                total.textContent = '$' + suma.toFixed(2);
            }
            checks.forEach(function (c) { c.addEventListener('change', actualizarResumen); });
            actualizarResumen();

            // ----- Horas disponibles según el horario del salón -----
            const fecha = document.getElementById('fecha');
            const cont = document.getElementById('horas');
            const url = @json(route('citas.horas'));
            const anterior = @json(old('hora'));

            async function cargarHoras() {
                if (!fecha.value) { cont.innerHTML = '<span class="as-hint">Elige una fecha…</span>'; return; }
                cont.innerHTML = '<span class="as-hint">Cargando…</span>';
                try {
                    const r = await fetch(url + '?fecha=' + fecha.value, { headers: { 'Accept': 'application/json' } });
                    const d = await r.json();
                    if (!d.horas || !d.horas.length) {
                        cont.innerHTML = '<span class="as-hint">😕 No hay horas disponibles ese día. Prueba con otra fecha.</span>';
                        return;
                    }
                    cont.innerHTML = d.horas.map(function (h) {
                        return '<label class="as-pill"><input type="radio" name="hora" value="' + h + '" required' +
                               (h === anterior ? ' checked' : '') + '><span>' + h + '</span></label>';
                    }).join('');
                } catch (e) {
                    cont.innerHTML = '<span class="as-hint">No se pudieron cargar las horas.</span>';
                }
            }
            fecha.addEventListener('change', cargarHoras);
            cargarHoras();
        })();
    </script>
</x-salon-layout>