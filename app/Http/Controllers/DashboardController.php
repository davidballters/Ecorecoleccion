<?php

namespace App\Http\Controllers;

use App\Models\Recoleccion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $proximasRecolecciones = $user->recolecciones()
            ->whereIn('estado', [Recoleccion::ESTADO_PROGRAMADA, Recoleccion::ESTADO_EN_PROCESO])
            ->where('fecha_programada', '>=', today())
            ->orderBy('fecha_programada')
            ->take(3)
            ->get();

        $historialReciente = $user->recolecciones()
            ->latest()
            ->take(5)
            ->get();

        $puntosRecientes = $user->puntos()
            ->where('tipo', 'ganado')
            ->latest()
            ->take(3)
            ->get();

        $recoleccionesEsteMes = $user->recolecciones()
            ->whereMonth('created_at', now()->month)
            ->where('estado', Recoleccion::ESTADO_COMPLETADA)
            ->count();

        return view('dashboard.index', compact(
            'proximasRecolecciones',
            'historialReciente',
            'puntosRecientes',
            'recoleccionesEsteMes'
        ));
    }
}