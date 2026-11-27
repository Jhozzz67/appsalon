<x-salon-layout>
    <div class="as-page">
        <x-alertas />

        <div class="as-hero">
            <div>
                <p class="as-kicker">Administración</p>
                <h1 class="as-title">Reportes y exportación</h1>
                <p class="as-sub">Genera PDFs, descarga Excel o CSV y revisa las estadísticas del salón.</p>
            </div>
            <div class="as-hero-actions">
                <a class="as-btn" href="{{ url('reportes/graficas') }}">📊 Ver gráficas</a>
                <a class="as-btn as-btn-ghost" href="{{ url('reportes/ingresos') }}">💰 Ingresos</a>
            </div>
        </div>

        <div class="as-stats">
            <div class="as-stat"><div class="as-stat-ico">📅</div><div><b>{{ $resumen['citas'] }}</b><span>Citas</span></div></div>
            <div class="as-stat"><div class="as-stat-ico">✂️</div><div><b>{{ $resumen['servicios'] }}</b><span>Servicios</span></div></div>
            <div class="as-stat"><div class="as-stat-ico">👥</div><div><b>{{ $resumen['clientes'] }}</b><span>Clientes</span></div></div>
        </div>

        <div class="as-grid">
            {{-- Citas --}}
            <form method="GET" class="as-tile">
                <div class="as-tile-ico">📅</div>
                <h3>Reporte de citas</h3>
                <p>Filtra por fechas (opcional) y elige el formato.</p>
                <div class="as-fields">
                    <label class="as-field">Desde <input type="date" name="desde"></label>
                    <label class="as-field">Hasta <input type="date" name="hasta"></label>
                </div>
                <div class="as-actions">
                    <button class="as-btn as-btn-sm" formaction="{{ url('reportes/citas/pdf') }}">⬇ PDF</button>
                    <button class="as-btn as-btn-sm as-btn-ghost" formaction="{{ url('reportes/citas/pdf') }}" name="ver" value="1" formtarget="_blank">👁 Vista previa</button>
                    <button class="as-btn as-btn-sm as-btn-ghost" formaction="{{ url('reportes/exportar/citas/xlsx') }}">Excel</button>
                    <button class="as-btn as-btn-sm as-btn-ghost" formaction="{{ url('reportes/exportar/citas/csv') }}">CSV</button>
                </div>
            </form>

            {{-- Servicios --}}
            <form method="GET" class="as-tile">
                <div class="as-tile-ico">✂️</div>
                <h3>Catálogo de servicios</h3>
                <p>Precios, duración y número de reservas de cada servicio.</p>
                <div class="as-actions">
                    <button class="as-btn as-btn-sm" formaction="{{ url('reportes/servicios/pdf') }}">⬇ PDF</button>
                    <button class="as-btn as-btn-sm as-btn-ghost" formaction="{{ url('reportes/servicios/pdf') }}" name="ver" value="1" formtarget="_blank">👁 Vista previa</button>
                    <button class="as-btn as-btn-sm as-btn-ghost" formaction="{{ url('reportes/exportar/servicios/xlsx') }}">Excel</button>
                    <button class="as-btn as-btn-sm as-btn-ghost" formaction="{{ url('reportes/exportar/servicios/csv') }}">CSV</button>
                </div>
            </form>

            {{-- Ingresos --}}
            <div class="as-tile">
                <div class="as-tile-ico">💰</div>
                <h3>Ingresos</h3>
                <p>Ingresos por servicio y período, con filtros y PDF.</p>
                <div class="as-actions"><a class="as-btn as-btn-sm" href="{{ url('reportes/ingresos') }}">Ver reporte →</a></div>
            </div>

            {{-- Gráficas --}}
            <div class="as-tile">
                <div class="as-tile-ico">📊</div>
                <h3>Estadísticas</h3>
                <p>Gráficas interactivas de citas, servicios e ingresos.</p>
                <div class="as-actions"><a class="as-btn as-btn-sm" href="{{ url('reportes/graficas') }}">Ver gráficas →</a></div>
            </div>
        </div>
    </div>
</x-salon-layout>