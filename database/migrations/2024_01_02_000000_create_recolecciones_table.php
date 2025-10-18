<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recolecciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('tipo_residuo', ['organico', 'reciclable', 'peligroso', 'electronico']);
            $table->date('fecha_programada');
            $table->time('hora_programada')->nullable();
            $table->text('direccion');
            $table->text('instrucciones')->nullable();
            $table->enum('estado', ['pendiente', 'programada', 'en_proceso', 'completada', 'cancelada'])->default('pendiente');
            $table->decimal('peso_kg', 8, 2)->nullable();
            $table->integer('puntos_ganados')->default(0);
            $table->foreignId('recolector_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('fecha_recoleccion')->nullable();
            $table->text('notas_recolector')->nullable();
            $table->boolean('separacion_correcta')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'estado']);
            $table->index('fecha_programada');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recolecciones');
    }
};