<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"></head>
<body style="margin:0;padding:24px;background:#1a1b15;font-family:Arial,sans-serif;color:#e8e9de;">
    <div style="max-width:520px;margin:0 auto;background:#23241d;border:1px solid #34352c;border-radius:12px;padding:28px;">
        <h1 style="margin:0 0 4px;color:#0da6f3;font-size:24px;">AppSalon</h1>
        <p style="margin:0 0 20px;color:#b4b5a8;">{{ $asunto }}</p>

        <p>Hola <strong>{{ $cita->usuario->name ?? 'cliente' }}</strong>, estos son los detalles de tu cita:</p>

        <table width="100%" cellpadding="6" style="border-collapse:collapse;margin:16px 0;">
            <tr>
                <td style="color:#b4b5a8;width:30%;">Fecha</td>
                <td><strong>{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</strong></td>
            </tr>
            <tr>
                <td style="color:#b4b5a8;">Hora</td>
                <td><strong>{{ substr($cita->hora, 0, 5) }}</strong></td>
            </tr>
        </table>

        <p style="margin:16px 0 6px;color:#b4b5a8;">Servicios</p>
        <table width="100%" cellpadding="6" style="border-collapse:collapse;">
            @foreach ($cita->servicios as $s)
                <tr style="border-top:1px solid #34352c;">
                    <td>{{ $s->nombre }}</td>
                    <td align="right">${{ number_format($s->precio, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr style="border-top:2px solid #0da6f3;">
                <td><strong>Total</strong></td>
                <td align="right"><strong style="color:#0da6f3;">${{ number_format($cita->servicios->sum('precio'), 0, ',', '.') }}</strong></td>
            </tr>
        </table>

        <p style="margin-top:24px;color:#b4b5a8;font-size:13px;">
            Si necesitas cancelar o cambiar tu cita, entra a "Mis citas" en la página.
            ¡Te esperamos!
        </p>
    </div>
</body>
</html>