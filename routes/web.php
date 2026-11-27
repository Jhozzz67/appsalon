<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AgifyController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\UsuarioController;
use App\Models\Servicio;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CitaReagendarController;
use App\Http\Controllers\HorarioController;

// Página de inicio pública (muestra los servicios desde la base de datos)
Route::get('/', function () {
    return view('welcome', ['servicios' => Servicio::all()]);
});

// Panel: estadísticas (admin) o próximas citas (cliente)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Rutas para cualquier usuario con sesión iniciada
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Todos pueden ver servicios
    Route::get('/servicios', [ServicioController::class, 'index'])->name('servicios.index');

    // Citas: reservar, ver y cancelar
    Route::get('/citas', [CitaController::class, 'index'])->name('citas.index');
    Route::get('/citas/crear', [CitaController::class, 'create'])->name('citas.create');
    Route::post('/citas', [CitaController::class, 'store'])->name('citas.store');
    Route::delete('/citas/{cita}', [CitaController::class, 'destroy'])->name('citas.destroy');
        // Reagendar cita y horas disponibles
    Route::get('/citas/horas', [CitaReagendarController::class, 'horas'])->name('citas.horas');
    Route::get('/citas/{cita}/reagendar', [CitaReagendarController::class, 'edit'])->name('citas.reagendar');
    Route::put('/citas/{cita}/reagendar', [CitaReagendarController::class, 'update'])->name('citas.reagendar.update');

    // Predictor de edad (API externa Agify)
    Route::get('/agify', [AgifyController::class, 'index'])->name('agify.index');
    Route::post('/agify/predict', [AgifyController::class, 'predict'])->name('agify.predict');
});

// Rutas protegidas solo para Admin (manejo de roles)
Route::middleware(['auth', 'role:admin'])->group(function () {
    // CRUD de servicios
    Route::get('/servicios/create', [ServicioController::class, 'create'])->name('servicios.create');
    Route::post('/servicios', [ServicioController::class, 'store'])->name('servicios.store');
    Route::get('/servicios/{servicio}/edit', [ServicioController::class, 'edit'])->name('servicios.edit');
    Route::put('/servicios/{servicio}', [ServicioController::class, 'update'])->name('servicios.update');
    Route::delete('/servicios/{servicio}', [ServicioController::class, 'destroy'])->name('servicios.destroy');

    // Agenda
    Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
        // Horarios del salón y días bloqueados
    Route::get('/admin/horarios', [HorarioController::class, 'index'])->name('horarios.index');
    Route::put('/admin/horarios', [HorarioController::class, 'guardar'])->name('horarios.guardar');
    Route::post('/admin/horarios/bloqueos', [HorarioController::class, 'bloquear'])->name('horarios.bloquear');
    Route::delete('/admin/horarios/bloqueos/{bloqueo}', [HorarioController::class, 'desbloquear'])->name('horarios.desbloquear');

    // Gestión de usuarios
    Route::prefix('admin/usuarios')->name('usuarios.')->group(function () {
        Route::get('/', [UsuarioController::class, 'index'])->name('index');
        Route::patch('{user}/rol', [UsuarioController::class, 'cambiarRol'])->name('rol');
        Route::patch('{user}/estado', [UsuarioController::class, 'cambiarEstado'])->name('estado');
    });

      // Reportes y exportación
    Route::prefix('reportes')->name('reportes.')->group(function () {
        Route::get('/', [ReporteController::class, 'index'])->name('index');
        Route::get('citas/pdf', [ReporteController::class, 'citasPdf'])->name('citas.pdf');
        Route::get('servicios/pdf', [ReporteController::class, 'serviciosPdf'])->name('servicios.pdf');
        Route::get('ingresos', [ReporteController::class, 'ingresos'])->name('ingresos');
        Route::get('exportar/{recurso}/{formato}', [ReporteController::class, 'exportar'])
            ->whereIn('recurso', ['citas', 'servicios'])
            ->whereIn('formato', ['xlsx', 'csv'])
            ->name('exportar');
        Route::get('graficas', [ReporteController::class, 'graficas'])->name('graficas');
    });
});

require __DIR__ . '/auth.php';