<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UsuarioController extends Controller
{
    private const ROLES = ['admin', 'empleado', 'cliente'];

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $rol = $request->query('rol');

        $usuarios = User::query()
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%");
            }))
            ->when(in_array($rol, self::ROLES, true), fn ($query) => $query->where('role', $rol))
            ->orderBy('name')
            ->get();

        return view('usuarios.index', ['usuarios' => $usuarios, 'q' => $q, 'rol' => $rol, 'roles' => self::ROLES]);
    }

    public function cambiarRol(Request $request, User $user)
    {
        $datos = $request->validate(['role' => 'required|in:' . implode(',', self::ROLES)]);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'No puedes cambiar tu propio rol.');
        }

        $user->role = $datos['role'];
        $user->save();

        return back()->with('success', "Rol de {$user->name} actualizado a {$datos['role']}.");
    }

    public function cambiarEstado(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'No puedes desactivar tu propia cuenta.');
        }

        $user->activo = ! $user->activo;
        $user->save();

        if (! $user->activo) {
            // Cierra sus tokens de API y sus sesiones abiertas
            $user->tokens()->delete();
            try {
                DB::table('sessions')->where('user_id', $user->id)->delete();
            } catch (\Throwable $e) {
                // si las sesiones no están en base de datos, no pasa nada
            }
        }

        return back()->with('success', $user->name . ($user->activo ? ' fue activado.' : ' fue desactivado.'));
    }
}