{{-- Mensajes de estado: éxito, error y errores de validación. Uso: <x-alertas /> --}}
@if (session('success'))
    <div class="alerta alerta-ok" role="status">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alerta alerta-error" role="alert">{{ session('error') }}</div>
@endif

@if ($errors->any())
    <div class="alerta alerta-error" role="alert">
        <strong>Revisa el formulario:</strong>
        <ul>
            @foreach ($errors->all() as $mensaje)
                <li>{{ $mensaje }}</li>
            @endforeach
        </ul>
    </div>
@endif