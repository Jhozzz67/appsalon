<x-salon-layout>
    <div class="as-page">
        <x-alertas />

        <div class="as-hero">
            <div>
                <p class="as-kicker">Administración</p>
                <h1 class="as-title">Usuarios</h1>
                <p class="as-sub">Activa o desactiva cuentas y asigna roles.</p>
            </div>
        </div>

        <form method="GET" class="as-card">
            <div class="as-fields">
                <label class="as-field" style="flex:2 1 240px;">Buscar
                    <input type="text" name="q" value="{{ $q }}" placeholder="Nombre o correo">
                </label>
                <label class="as-field">Rol
                    <select name="rol">
                        <option value="">Todos</option>
                        @foreach ($roles as $r)
                            <option value="{{ $r }}" @selected($rol === $r)>{{ ucfirst($r) }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="as-btn">🔍 Filtrar</button>
            </div>
        </form>

        <div class="as-card as-table-wrap">
            <table class="as-table">
                <thead>
                    <tr><th>Usuario</th><th>Rol</th><th>Estado</th><th class="as-right">Acción</th></tr>
                </thead>
                <tbody>
                    @forelse ($usuarios as $u)
                        <tr>
                            <td>
                                <div class="as-user">
                                    <div class="as-avatar">{{ strtoupper(mb_substr($u->name, 0, 1)) }}</div>
                                    <div>
                                        <strong>{{ $u->name }}</strong>
                                        <small>{{ $u->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td style="min-width:150px;">
                                <form method="POST" action="{{ route('usuarios.rol', $u) }}" class="as-form-inline">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" onchange="this.form.submit()" @disabled($u->id === auth()->id())>
                                        @foreach ($roles as $r)
                                            <option value="{{ $r }}" @selected($u->role === $r)>{{ ucfirst($r) }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td>
                                <span class="as-tag {{ $u->activo ? 'as-tag-ok' : 'as-tag-off' }}">{{ $u->activo ? 'Activo' : 'Inactivo' }}</span>
                            </td>
                            <td class="as-right">
                                @if ($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('usuarios.estado', $u) }}" class="as-form-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="as-btn as-btn-sm {{ $u->activo ? 'as-btn-danger' : 'as-btn-ghost' }}">
                                            {{ $u->activo ? 'Desactivar' : 'Activar' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="as-tag as-tag-ok" style="background:rgba(13,166,243,.14);color:var(--as-acc)">Tú</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="as-center">No hay usuarios con ese filtro.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-salon-layout>