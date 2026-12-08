<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ClienteReservaController;
use App\Http\Controllers\MobiliarioController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PaqueteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\UsuarioController;
use App\Models\Paquete;
use App\Models\Reserva;
use App\Models\Servicio;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'servicios' => Servicio::where('estado', 'activo')->orderBy('nombre')->get(),
        'paquetes'  => Paquete::where('estado', 'activo')->with('servicios')->orderBy('precio')->get(),
    ]);
});

Route::get('/dashboard', function () {
    return match (auth()->user()->rol) {
        'administrador' => redirect()->route('admin.dashboard'),
        'empleado'      => redirect()->route('empleado.dashboard'),
        default         => redirect()->route('cliente.inicio'),
    };
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

  
    Route::middleware('rol:cliente')->group(function () {
        Route::get('/mi-cuenta', function () {
            $reservas = Reserva::with(['paquete', 'servicio'])
                ->whereHas('cliente', fn ($q) => $q->where('correo', auth()->user()->email))
                ->orderByDesc('fecha_evento')->get();

            return view('cliente.inicio', compact('reservas'));
        })->name('cliente.inicio');

        Route::get('/mi-cuenta/reservar', [ClienteReservaController::class, 'create'])->name('cliente.reservar');
        Route::post('/mi-cuenta/reservar', [ClienteReservaController::class, 'store'])->name('cliente.reservar.store');
    });

   
    Route::middleware('rol:empleado')->get('/empleado', function () {
        return view('empleado.dashboard', [
            'reservasHoy' => Reserva::whereDate('fecha_evento', today())->count(),
            'pendientes'  => Reserva::where('estado', 'pendiente')->count(),
            'proximas'    => Reserva::with('cliente')
                                ->whereDate('fecha_evento', '>=', today())
                                ->orderBy('fecha_evento')->take(5)->get(),
        ]);
    })->name('empleado.dashboard');


    Route::middleware('rol:administrador,empleado')->group(function () {
        Route::resource('clientes', ClienteController::class)->except('destroy');
        Route::resource('reservas', ReservaController::class)->except('destroy');
        Route::patch('reservas/{reserva}/cancelar', [ReservaController::class, 'cancelar'])->name('reservas.cancelar');
        Route::resource('pagos', PagoController::class)->except(['show', 'destroy']);

        Route::get('servicios', [ServicioController::class, 'index'])->name('servicios.index');
        Route::get('paquetes', [PaqueteController::class, 'index'])->name('paquetes.index');
        Route::get('mobiliarios', [MobiliarioController::class, 'index'])->name('mobiliarios.index');
    });

  
    Route::middleware('rol:administrador')->group(function () {
        Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');

      
        Route::delete('clientes/{cliente}', [ClienteController::class, 'destroy'])->name('clientes.destroy');
        Route::delete('reservas/{reserva}', [ReservaController::class, 'destroy'])->name('reservas.destroy');
        Route::delete('pagos/{pago}', [PagoController::class, 'destroy'])->name('pagos.destroy');

        Route::resource('servicios', ServicioController::class)->except(['index', 'show']);
        Route::resource('paquetes', PaqueteController::class)->except(['index', 'show']);
        Route::resource('mobiliarios', MobiliarioController::class)->except(['index', 'show']);
        Route::resource('usuarios', UsuarioController::class)->only(['index', 'create', 'store', 'destroy']);
    });
});

require __DIR__.'/auth.php';