<x-salon-layout>
    <div class="pagina">
        <h1>Estadísticas</h1>

        <div class="rep-resumen">
            <div class="rep-dato"><span>{{ $stats['citas'] }}</span> citas totales</div>
            <div class="rep-dato"><span>{{ $stats['hoy'] }}</span> citas hoy</div>
            <div class="rep-dato"><span>{{ $stats['clientes'] }}</span> clientes</div>
            <div class="rep-dato"><span>${{ number_format($stats['ingresos'], 0, ',', '.') }}</span> ingresos</div>
        </div>

        <div class="rep-graficas">
            <div class="rep-card"><h2>Servicios más pedidos</h2><div class="rep-chart"><canvas id="gServicios"></canvas></div></div>
            <div class="rep-card"><h2>Citas por mes</h2><div class="rep-chart"><canvas id="gMes"></canvas></div></div>
            <div class="rep-card"><h2>Ingresos por servicio</h2><div class="rep-chart"><canvas id="gIngresos"></canvas></div></div>
            <div class="rep-card"><h2>Usuarios por rol</h2><div class="rep-chart"><canvas id="gRol"></canvas></div></div>
        </div>

        <p><a class="rep-btn rep-sec" href="{{ route('reportes.index') }}">← Volver a reportes</a></p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        const d = @json($datos);
        const paleta = ['#0da6f3', '#f3a50d', '#43c59e', '#e5566d', '#9b7bff', '#f27cb2', '#7fd1ff', '#c2c24a'];

        Chart.defaults.color = '#b4b5a8';
        Chart.defaults.borderColor = '#34352c';
        Chart.defaults.font.family = 'Poppins, sans-serif';

        const base = { responsive: true, maintainAspectRatio: false };

        new Chart(document.getElementById('gServicios'), {
            type: 'bar',
            data: { labels: d.servLabels, datasets: [{ label: 'Reservas', data: d.servTotales, backgroundColor: paleta }] },
            options: { ...base, indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } } }
        });

        new Chart(document.getElementById('gMes'), {
            type: 'line',
            data: { labels: d.mesLabels, datasets: [{ label: 'Citas', data: d.mesTotales, borderColor: '#0da6f3',
                    backgroundColor: 'rgba(13,166,243,.15)', fill: true, tension: .35, pointRadius: 4 }] },
            options: { ...base, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
        });

        new Chart(document.getElementById('gIngresos'), {
            type: 'bar',
            data: { labels: d.servLabels, datasets: [{ label: 'Ingresos', data: d.servIngresos, backgroundColor: '#0da6f3', borderRadius: 6 }] },
            options: { ...base, plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { callback: v => '$' + v.toLocaleString() } } } }
        });

        new Chart(document.getElementById('gRol'), {
            type: 'doughnut',
            data: { labels: d.rolLabels, datasets: [{ data: d.rolTotales, backgroundColor: paleta, borderColor: '#23241d', borderWidth: 2 }] },
            options: { ...base, plugins: { legend: { position: 'bottom' } } }
        });
    </script>
</x-salon-layout>