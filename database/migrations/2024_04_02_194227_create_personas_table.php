<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personas', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_documento', 50);
            $table->string('numero_documento', 20);
            $table->string('nombre_completo',300 );
            $table->string('representante',300 )->nullable();
            $table->string('nacionalidad', 50);
            $table->string('telefonop', 20);
            $table->string('email', 100)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
