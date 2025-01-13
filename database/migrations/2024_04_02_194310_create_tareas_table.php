<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tareas', function (Blueprint $table) {
            $table->id();
            $table->enum('estado', ['PENDIENTE', 'EN PROCESO', 'TERMINADA', 'DECLINADA']);
            $table->enum('prioridad', ['BAJA', 'MEDIA', 'ALTA']);
            $table->date('fecha_inicio')->nullable();
            $table->time('hora_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->time('hora_fin')->nullable();
            $table->string('observaciones')->nullable();
            $table->string('respuesta_cliente')->nullable();
            $table->unsignedBigInteger('instalacion_id')->nullable(); // La clave foránea opcional
            $table->foreign('instalacion_id')->references('id')->on('instalacions')->onDelete('set null'); // Relación con la tabla instalacion
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('tareas');
    }
};
