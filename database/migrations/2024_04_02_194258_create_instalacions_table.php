<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instalacions', function (Blueprint $table) {
            $table->id();
            $table->string('cid', 36);
            $table->enum('estado_cliente', ['NUEVO','ACTIVO', 'SUSPENDIDO', 'INACTIVO','DEUDOR', 'REACTIVACION']);
            $table->string('telefono_add',26);
            $table->enum('tipo_instalacion', ['MENOR A 3 PISOS AEREA', 'MENOR A 3 PISOS ENTUBADA', 'MAYOR A 3 PISOS']);
            $table->double('costo_adicional',8, 3);
            $table->double('descuento',8, 3);
            $table->date('fecha_pactada');
            $table->time('hora_pactada');
            $table->integer('distancia_nap')->nullable();
            $table->foreignId('residencia_id')->constrained('residencias')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('plan_id')->constrained('plans')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('nap_id')->constrained('naps')->onUpdate('cascade')->onDelete('restrict');
            $table->string('observacion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instalacions');
    }
};
