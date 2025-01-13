<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('naps', function (Blueprint $table) {
            $table->id();
            $table->string('codigo',36);
            $table->integer('numero_puertos')->nullable();
            $table->double('potencia',6,3)->nullable();
            $table->decimal('latitud', 21, 17)->nullable();
            $table->decimal('longitud', 21,17)->nullable();
            $table->foreignId('zona_id')->constrained('zonas')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('nodo_id')->constrained('nodos')->onUpdate('cascade')->onDelete('restrict');
            $table->enum('estado', ['ACTIVA', 'PROYECTADA']);
            $table->string('detalle',100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('naps');
    }
};


