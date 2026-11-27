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
                <td class="et">Servicios:</td><td>{{ $servicios->count() }}</td>
            </tr>
        </table>
    </div>

    <table class="datos">
        <thead>
            <tr>
                <th style="width:8%">ID</th>
                <th style="width:42%">Servicio</th>
                <th style="width:18%" class="der">Precio</th>
                <th style="width:16%">Duración</th>
                <th style="width:16%" class="der">Reservas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($servicios as $s)
                <tr>
                    <td>{{ $s->id }}</td>
                    <td>{{ $s->nombre }}</td>
                    <td class="der">${{ number_format($s->precio, 0, ',', '.') }}</td>
                    <td>{{ $s->duracion }}</td>
                    <td class="der">{{ $s->citas_count }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center;padding:18px;color:#999;">No hay servicios</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="pie">AppSalon — Reporte generado automáticamente · © {{ date('Y') }}</div>
</body>
</html>