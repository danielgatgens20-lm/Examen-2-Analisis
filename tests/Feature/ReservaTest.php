<?php

use App\Models\Cliente;
use App\Models\ItemReserva;
use App\Models\Reserva;
use App\Models\Salida;
use App\Models\Tour;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('registra una reserva valida con dos salidas y descuenta los cupos', function () {
    $cliente = Cliente::factory()->create();

    $tourA = Tour::factory()->create(['precio_por_persona' => 50.00]);
    $tourB = Tour::factory()->create(['precio_por_persona' => 30.00]);

    $salidaA = Salida::factory()->create(['tour_id' => $tourA->id, 'cupos_disponibles' => 10]);
    $salidaB = Salida::factory()->create(['tour_id' => $tourB->id, 'cupos_disponibles' => 5]);

    $respuesta = $this->postJson('/reservas', [
        'cliente_id' => $cliente->id,
        'items' => [
            ['salida_id' => $salidaA->id, 'cantidad_personas' => 3],
            ['salida_id' => $salidaB->id, 'cantidad_personas' => 2],
        ],
    ]);

    // 3 x 50 + 2 x 30 = 210
    $respuesta->assertCreated()
        ->assertJsonPath('cliente_id', $cliente->id)
        ->assertJsonPath('total', '210.00');

    $this->assertDatabaseCount('reservas', 1);
    $this->assertDatabaseCount('item_reservas', 2);

    $reserva = Reserva::first();

    $this->assertDatabaseHas('item_reservas', [
        'reserva_id' => $reserva->id,
        'salida_id' => $salidaA->id,
        'cantidad_personas' => 3,
        'precio_unitario' => '50.00',
    ]);

    $this->assertDatabaseHas('item_reservas', [
        'reserva_id' => $reserva->id,
        'salida_id' => $salidaB->id,
        'cantidad_personas' => 2,
        'precio_unitario' => '30.00',
    ]);

    // Los cupos se descontaron en cada salida.
    expect($salidaA->fresh()->cupos_disponibles)->toBe(7)
        ->and($salidaB->fresh()->cupos_disponibles)->toBe(3);
});

it('no registra nada ni toca los cupos de la primera salida si la segunda no tiene cupos', function () {
    $cliente = Cliente::factory()->create();

    $salidaA = Salida::factory()->create(['cupos_disponibles' => 10]);
    $salidaB = Salida::factory()->create(['cupos_disponibles' => 1]);

    $respuesta = $this->postJson('/reservas', [
        'cliente_id' => $cliente->id,
        'items' => [
            ['salida_id' => $salidaA->id, 'cantidad_personas' => 2],
            ['salida_id' => $salidaB->id, 'cantidad_personas' => 4], // solo hay 1
        ],
    ]);

    $respuesta->assertStatus(422)
        ->assertJsonPath('salida_id', $salidaB->id);

    // "Si alguna salida no tiene cupos suficientes, no se registra nada".
    expect(Reserva::count())->toBe(0)
        ->and(ItemReserva::count())->toBe(0);

    // Y el descuento de la primera salida se revierte con la transaccion.
    expect($salidaA->fresh()->cupos_disponibles)->toBe(10)
        ->and($salidaB->fresh()->cupos_disponibles)->toBe(1);
});
