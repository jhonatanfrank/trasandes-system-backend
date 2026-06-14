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
        Schema::create('trips', function (Blueprint $table) {
            $table->id();

            // Datos del cliente
            $table->string('factura')->nullable();
            $table->string('guia')->nullable();
            $table->date('fecha_carga')->nullable();
            $table->string('empresa')->nullable();
            $table->string('contacto')->nullable();
            $table->string('telefono')->nullable();
            $table->string('ruc')->nullable();
            $table->string('destino')->nullable();
            $table->string('carga')->nullable();

            // Relaciones
            $table->foreignId('conductor_id')->nullable()->constrained('drivers')->cascadeOnDelete();
            $table->foreignId('vehiculo_id')->nullable()->constrained('vehicles')->cascadeOnDelete();
            $table->foreignId('carroceria_id')->nullable()->constrained('car_bodies')->cascadeOnDelete();

            // Detalles adicionales
            $table->text('detalles')->nullable();
            $table->text('permisos')->nullable();

            $table->date('fecha_estimada_entrega')->nullable();
            $table->decimal('monto_cobrar', 12, 2)->nullable();
            $table->string('estado_pago')->nullable();
            $table->date('fecha_pago')->nullable();
            $table->enum('estado_viaje', ['EnRuta', 'Finalizado', 'Retrasado'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
