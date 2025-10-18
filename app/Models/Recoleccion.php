<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\User;


class Recoleccion extends Model
{
    use HasFactory;

    const ESTADO_PENDIENTE = 'pendiente';
    const ESTADO_PROGRAMADA = 'programada';
    const ESTADO_EN_PROCESO = 'en_proceso';
    const ESTADO_COMPLETADA = 'completada';
    const ESTADO_CANCELADA = 'cancelada';

    const TIPO_ORGANICO = 'organico';
    const TIPO_RECICLABLE = 'reciclable';
    const TIPO_PELIGROSO = 'peligroso';
    const TIPO_ELECTRONICO = 'electronico';

    protected $table = 'recolecciones';

    protected $fillable = [
        'user_id',
        'tipo_residuo',
        'fecha_programada',
        'hora_programada',
        'direccion',
        'instrucciones',
        'estado',
        'peso_kg',
        'puntos_ganados',
        'recolector_id',
        'fecha_recoleccion',
        'notas_recolector',
        'separacion_correcta',
    ];

    protected $casts = [
        'fecha_programada' => 'date',
        'fecha_recoleccion' => 'datetime',
        'peso_kg' => 'decimal:2',
        'puntos_ganados' => 'integer',
        'separacion_correcta' => 'boolean',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function recolector()
    {
        return $this->belongsTo(User::class, 'recolector_id');
    }

    public function scopePendientes($query)
    {
        return $query->where('estado', self::ESTADO_PENDIENTE);
    }

    public function scopeHoy($query)
    {
        return $query->whereDate('fecha_programada', Carbon::today());
    }

   public function completar(float $peso, bool $separacionCorrecta, ?string $notas = null)
{
    $this->peso_kg = $peso;
    $this->separacion_correcta = $separacionCorrecta;
    $this->notas_recolector = $notas;
    $this->fecha_recoleccion = now();
    $this->estado = self::ESTADO_COMPLETADA;

    $puntosPorKg = $this->calcularPuntosPorTipo();
    $puntosBase = $peso * $puntosPorKg;
    
    $this->puntos_ganados = $separacionCorrecta ? $puntosBase * 1.2 : $puntosBase;

    $this->save();

    if ($this->puntos_ganados > 0) {
        $this->usuario->agregarPuntos(
            $this->puntos_ganados,
            "Recolección de {$this->tipo_residuo} - {$peso}kg"
        );
    }

    return $this;
}

    private function calcularPuntosPorTipo(): int
    {
        return match($this->tipo_residuo) {
            self::TIPO_ORGANICO => 5,
            self::TIPO_RECICLABLE => 10,
            self::TIPO_ELECTRONICO => 15,
            self::TIPO_PELIGROSO => 20,
            default => 5,
        };
    }

    public function getEstadoBadgeColor(): string
    {
        return match($this->estado) {
            self::ESTADO_PENDIENTE => 'yellow',
            self::ESTADO_PROGRAMADA => 'blue',
            self::ESTADO_EN_PROCESO => 'purple',
            self::ESTADO_COMPLETADA => 'green',
            self::ESTADO_CANCELADA => 'red',
            default => 'gray',
        };
    }
}