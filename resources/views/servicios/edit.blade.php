{{-- Editar un servicio (solo administradores) --}}
<x-salon-layout titulo="Editar servicio">

    <div class="pagina-encabezado">
        <div>
            <div class="etiqueta">Administración</div>
            <h1 class="pagina-titulo">Editar servicio</h1>
        </div>
    </div>

    <x-alertas />

    <form method="POST" action="{{ route('servicios.update', $servicio) }}" class="formulario">
        @method('PUT')
        @include('servicios._form', ['boton' => 'Guardar cambios'])
    </form>

</x-salon-layout>