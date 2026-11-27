{{-- Resultado de la predicción de Agify --}}
<x-salon-layout titulo="Resultado">

    <div class="pagina-encabezado">
        <div>
            <div class="etiqueta">API externa</div>
            <h1 class="pagina-titulo">Resultado de la predicción</h1>
        </div>
    </div>

    @if ($result['success'])
        @if ($result['age'])
            <div class="stats-grid">
                <div class="stat">
                    <span class="stat-num">{{ ucfirst($result['name']) }}</span>
                    <span class="stat-nombre">Nombre</span>
                </div>
                <div class="stat">
                    <span class="stat-num">{{ $result['age'] }} años</span>
                    <span class="stat-nombre">Edad predicha</span>
                </div>
                <div class="stat">
                    <span class="stat-num">{{ number_format($result['count']) }}</span>
                    <span class="stat-nombre">Muestras en las que se basa</span>
                </div>
                @if ($result['country_id'])
                    <div class="stat">
                        <span class="stat-num">{{ strtoupper($result['country_id']) }}</span>
                        <span class="stat-nombre">País</span>
                    </div>
                @endif
            </div>

            <p class="texto-suave">Esta predicción es estadística y se basa en datos históricos. La edad real puede variar mucho.</p>
        @else
            <p class="texto-suave">No se pudo determinar una edad para este nombre. Puede ser poco común o tener datos insuficientes.</p>
        @endif
    @else
        <div class="cita-tarjeta">
            <strong style="color:#ff8a8a">{{ $result['message'] ?? 'Error al consultar la API' }}</strong>
        </div>
    @endif

    <h2 class="cita-titulo" style="margin-top:2rem">Respuesta de la API (JSON)</h2>
    <pre class="json-caja">{{ json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>

    <div class="acciones" style="margin-top:1.5rem">
        <a href="{{ route('agify.index') }}" class="boton">Probar otro nombre</a>
        <a href="{{ route('dashboard') }}" class="boton boton-borde">Volver al panel</a>
    </div>

</x-salon-layout>