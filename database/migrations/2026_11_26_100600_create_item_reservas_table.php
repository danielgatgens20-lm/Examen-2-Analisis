<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Clase asociacion ItemReserva entre Reserva (0..*) y Salida (1..*):
        // tabla intermedia con atributos propios.
        Schema::create('item_reservas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('reserva_id')
                ->constrained('reservas')
                ->cascadeOnDelete();

            $table->foreignId('salida_id')
                ->constrained('salidas')
                ->cascadeOnDelete();

            $table->unsignedInteger('cantidad_personas');

            // Precio por persona VIGENTE del tour al momento de reservar (copia historica).
            $table->decimal('precio_unitario', 10, 2);

            $table->timestamps();

            // Una clase asociacion no se repite para el mismo par (reserva, salida).
            $table->unique(['reserva_id', 'salida_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_reservas');
    }
};
