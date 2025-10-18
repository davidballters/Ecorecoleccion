<?php

namespace App\Http\Controllers;

use App\Models\Recoleccion;
use App\Models\Punto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalRecolecciones = $user->recolecciones()->count();
        $recoleccionesCompletadas = $user->recolecciones()
            ->where('estado', Recoleccion::ESTADO_COMPLETADA)
            ->count();
        
        $puntosPorMes = Punto::where('user_id', $user->id)
            ->where('tipo', Punto::TIPO_GANADO)
            ->where('created_at', '>=', now()->subMonths(6))
            ->selectRaw('MONTH(created_at) as mes, SUM(puntos) as total')
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        $distribucionResiduos = $user->recolecciones()
            ->where('estado', Recoleccion::ESTADO_COMPLETADA)
            ->selectRaw('tipo_residuo, COUNT(*) as cantidad, SUM(peso_kg) as peso_total')
            ->groupBy('tipo_residuo')
            ->get();

        $ranking = DB::table('users')
            ->select('id', 'name', 'puntos_totales')
            ->where('role', 'usuario')
            ->orderBy('puntos_totales', 'desc')
            ->get()
            ->map(function ($user, $index) {
                $user->posicion = $index + 1;
                return $user;
            });
        
        $posicionUsuario = $ranking->firstWhere('id', $user->id);

        $historialPuntos = $user->puntos()
            ->latest()
            ->take(10)
            ->get();

        return view('reportes.index', compact(
            'totalRecolecciones',
            'recoleccionesCompletadas',
            'puntosPorMes',
            'distribucionResiduos',
            'posicionUsuario',
            'ranking',
            'historialPuntos'
        ));
    }
}