{{-- Campos del formulario (los usan create y edit). Requiere $boton; opcional $servicio --}}
@csrf

<div class="campo">
    <label for="nombre">Nombre del servicio</label>
    <input id="nombre" name="nombre" type="text" maxlength="255" required
           value="{{ old('nombre', $servicio->nombre ?? '') }}"
           class="@error('nombre') invalido @enderror">
    @error('nombre')
        <p class="error-campo">{{ $message }}</p>
    @enderror
</div>

<div class="campo">
    <label for="precio">Precio ($)</label>
    <input id="precio" name="precio" type="number" step="0.01" min="0" required
           value="{{ old('precio', $servicio->precio ?? '') }}"
           class="@error('precio') invalido @enderror">
    @error('precio')
        <p class="error-campo">{{ $message }}</p>
    @enderror
</div>

<div class="campo">
    <label for="duracion">Duración (minutos, opcional)</label>
    <input id="duracion" name="duracion" type="number" min="5" max="480" step="5"
           value="{{ old('duracion', $servicio->duracion ?? '') }}"
           class="@error('duracion') invalido @enderror">
    @error('duracion')
        <p class="error-campo">{{ $message }}</p>
    @enderror
</div>

<div class="acciones-form">
    <button type="submit" class="boton">{{ $boton }}</button>
    <a href="{{ route('servicios.index') }}" class="boton boton-borde">Cancelar</a>
</div>