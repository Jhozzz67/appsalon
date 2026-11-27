<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }}</title>
    @include('reportes._pdf-estilos')
</head>
<body>
    <div class="cab">
        <h1>AppSalon</h1>
        <div class="sub">{{ $titulo }}</div>
    </div>

    <div class="info">
        <table width="100%">
            <tr>
                <td class="et">Generado:</td><td>{{ $fecha }}</td>
                <td class="et">Total de citas:</td><td>{{ $citas->count() }}</td>
            </tr>
            <tr>
                <td class="et">Desde:</td><td>{{ $desde ? \Carbon\Carbon::parse($desde)->format('d/m/Y') : 'Sin límite' }}</td>
                <td class="et">Hasta:</td><td>{{ $hasta ? \Carbon\Carbon::parse($hasta)->format('d/m/Y') : 'Sin límite' }}</td>
            </tr>
        </table>
    </div>

    <table class="datos">
        <thead>
            <tr>
                <th style="width:6%">ID</th>
                <th style="width:13%">Fecha</th>
                <th style="width:8%">Hora</th>
                <th style="width:22%">Cliente</th>
                <th style="width:36%">Servicios</th>
                <th style="width:15%" class="der">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($citas as $cita)
                <tr>
                    <td>{{ $cita->id }}</td>
                    <td>{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</td>
                    <td>{{ substr($cita->hora, 0, 5) }}</td>
                    <td>{{ $cita->usuario->name ?? '—' }}</td>
                    <td>{{ $cita->servicios->pluck('nombre')->implode(', ') }}</td>
                    <td class="der">${{ number_format($cita->servicios->sum('precio'), 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;padding:18px;color:#999;">No hay citas en este período</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">Total estimado: ${{ number_format($total, 0, ',', '.') }}</div>

    <div class="pie">AppSalon — Reporte generado automáticamente · © {{ date('Y') }}</div>
</body>
</html>