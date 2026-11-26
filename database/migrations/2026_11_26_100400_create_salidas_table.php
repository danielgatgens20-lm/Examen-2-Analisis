<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salidas', function (Blueprint $table) {
            $table->id();

            // Composicion Tour (1) <>-- (0..*) Salida:
            // la salida no existe sin su tour -> NOT NULL + borrado en cascada.
            $table->foreignId('tour_id')
                ->constrained('tours')
                ->cascadeOnDelete();

            // Asociacion unidireccional Salida (0..*) --> Guia (0..1):
            // opcional, y si se borra el guia la salida sobrevive sin guia.
            $table->foreignId('guia_id')
                ->nullable()
                ->constrained('guias')
                ->nullOnDelete();

            $table->date('fecha');
            $table->unsignedInteger('cupos_disponibles');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salidas');
    }
};
