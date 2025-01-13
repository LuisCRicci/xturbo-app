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
        Schema::create('coleccion__fotos', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo_atension', ['INSTALACIÓN' ,'AVERÍA','SOPORTE','MANTENIMIENTO']);
            $table->string('detalle')->nullable();
            $table->string('uri_testing_nap', 255)->nullable();
            $table->string('uri_testing_cli', 255)->nullable();
            $table->string('uri_router', 255)->nullable();
            $table->string('uri_prueba', 255)->nullable();
            $table->string('uri_adicional', 255)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('coleccion__fotos');
    }
};
