<?php

namespace App\Http\Controllers;

use App\Models\Recoleccion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecoleccionController extends Controller
{
    public function create()
    {
        return view('recolecciones.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo_residuo' => ['required', 'in:organico,reciclable,peligroso,electronico'],
            'fecha_programada' => ['required', 'date', 'after_or_equal:today'],
            'hora_programada' => ['nullable', 'date_format:H:i'],
            'direccion' => ['required', 'string', 'max:500'],
            'instrucciones' => ['nullable', 'string', 'max:1000'],
        ]);

        $recoleccion = Auth::user()->recolecciones()->create([
            ...$validated,
            'estado' => Recoleccion::ESTADO_PROGRAMADA,
        ]);

        return redirect('/dashboard')->with('success', '¡Solicitud creada exitosamente! Recibirás una notificación próximamente.');
    }

    public function index()
    {
        $recolecciones = Auth::user()
            ->recolecciones()
            ->latest()
            ->paginate(10);

        return view('recolecciones.index', compact('recolecciones'));
    }

    public function completar(Request $request, Recoleccion $recoleccion)
    {
        $validated = $request->validate([
            'peso_kg' => ['required', 'numeric', 'min:0.1', 'max:1000'],
            'separacion_correcta' => ['required', 'boolean'],
            'notas_recolector' => ['nullable', 'string', 'max:500'],
        ]);

        $recoleccion->completar(
            $validated['peso_kg'],
            $validated['separacion_correcta'],
            $validated['notas_recolector'] ?? null
        );

        return back()->with('success', 'Recolección completada y puntos asignados.');
    }

    public function cancelar(Recoleccion $recoleccion)
    {
        $recoleccion->update(['estado' => Recoleccion::ESTADO_CANCELADA]);

        return back()->with('success', 'Solicitud cancelada exitosamente.');
    }
}