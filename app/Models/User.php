<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Foundation\Auth\User as Authenticatable; // <-- ¡Esta línea es la solución!
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Recoleccion; 
use App\Models\Punto;       
  
class User extends Authenticatable
{
	use HasApiTokens, HasFactory, Notifiable;

	  const ROLE_USUARIO = 'usuario';
    const ROLE_RECOLECTOR = 'recolector';
    const ROLE_ADMIN = 'admin';

	protected $fillable = [
		'name',
		'email',
		'password',
		'role',
		'puntos_totales',
		'telefono',
		'direccion',
];

	protected $hidden = [
		'password',
		'remember_token',
	];

	protected $casts = [
		'email_verified_at' => 'datetime',
		'password' => 'hashed',
		'puntos_totales' => 'integer',
	];

	public function recolecciones()
	{
			return $this->hasMany(Recoleccion::class);
	}

	public function puntos()
	{
		return $this->hasMany(Punto::class);
	}

	public function isAdmin(): bool
	{
		return $this->role === self::ROLE_ADMIN;
	}

    public function isRecolector(): bool
    {
			return $this->role === self::ROLE_RECOLECTOR;
    }

    public function isUsuario(): bool
    {
			return $this->role === self::ROLE_USUARIO;
    }

    public function agregarPuntos(int $puntos, string $descripcion)
    {
		$this->puntos_totales += $puntos;
		$this->save();

		return $this->puntos()->create([
			'puntos' => $puntos,
			'descripcion' => $descripcion,
			'tipo' => 'ganado',
		]);
    }

	public function canjearPuntos(int $puntos, string $descripcion)
	{
		if ($this->puntos_totales < $puntos) {
			throw new \Exception('Puntos insuficientes');
		}

		$this->puntos_totales -= $puntos;
		$this->save();

		// Se guarda con valor negativo para registrar el egreso
		return $this->puntos()->create([
			'puntos' => -$puntos, 
			'descripcion' => $descripcion,
			'tipo' => 'canjeado',
		]);
	}
}

