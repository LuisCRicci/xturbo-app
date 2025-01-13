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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->double('costo',12, 3);
            $table->double('descuento',12, 3);  //  modificar la vistas para esta columna
            $table->enum('estado', ['VIGENTE', 'CADUCADO', 'BLOQUEADO']);
            $table->string('detalle')->max(400);
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};


