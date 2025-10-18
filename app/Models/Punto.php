<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Punto extends Model
{
    use HasFactory;

    const TIPO_GANADO = 'ganado';
    const TIPO_CANJEADO = 'canjeado';

    protected $fillable = [
        'user_id',
        'puntos',
        'descripcion',
        'tipo',
    ];

    protected $casts = [
        'puntos' => 'integer',
        'created_at' => 'datetime',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeGanados($query)
    {
        return $query->where('tipo', self::TIPO_GANADO);
    }

    public function scopeCanjeados($query)
    {
        return $query->where('tipo', self::TIPO_CANJEADO);
    }
}