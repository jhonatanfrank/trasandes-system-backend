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
        Schema::create('vehicles', function (Blueprint $table) {

            $table->id();

            $table->string('placa', 10)->unique();
            $table->string('tipo');
            $table->string('marca')->nullable();
            $table->string('modelo')->nullable();
            $table->year('anio')->nullable();
            $table->boolean('gps')->nullable();
            $table->unsignedTinyInteger('numero_ejes')->nullable();
            $table->unsignedInteger('capacidad_carga')->nullable();
            $table->unsignedInteger('peso_seco')->nullable();
            $table->enum('estado_vehiculo', ['Activo', 'Inactivo']);
            $table->text('observaciones')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
