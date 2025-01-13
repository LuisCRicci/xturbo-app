<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('residencias', function (Blueprint $table) {
            $table->id();
            $table->string('departamento');
            $table->string('provincia');
            $table->string('distrito');
            $table->string('zona');
            $table->string('direccion', 400);
            $table->string('referencia', 400);
            $table->string('detalle_plan', 100);
            $table->enum('tipo', ['PROPIA', 'ALQUILADA', 'PRESTADA']);
            $table->decimal('latitud', 20, 17);
            $table->decimal('longitud', 20, 17);
            $table->foreignId('persona_id')->constrained('personas')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('medio_venta_id')->constrained('medio__ventas')->onUpdate('cascade')->onDelete('restrict');
            $table->string('uri_foto_doc_frente')->nullable();
            $table->string('uri_foto_doc_dorso')->nullable();
            $table->string('uri_foto_recibo')->nullable();
            $table->string('uri_foto_fachada')->nullable();

            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('residencias');
    }
};
