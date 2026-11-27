{{-- Crear un servicio (solo administradores) --}}
<x-salon-layout titulo="Nuevo servicio">

    <div class="pagina-encabezado">
        <div>
            <div class="etiqueta">Administración</div>
            <h1 class="pagina-titulo">Nuevo servicio</h1>
        </div>
    </div>

    <x-alertas />

    <form method="POST" action="{{ route('servicios.store') }}" class="formulario">
        @include('servicios._form', ['boton' => 'Crear servicio'])
    </form>

</x-salon-layout>