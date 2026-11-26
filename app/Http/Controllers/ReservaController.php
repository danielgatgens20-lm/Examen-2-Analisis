<?php

namespace App\Http\Controllers;

use App\Exceptions\CuposInsuficientesException;
use App\Services\ServicioReservas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    /**
     * POST /reservas
     *
     * El controlador SOLO valida la entrada y delega en la clase de control.
     * No contiene reglas de negocio (ni cupos, ni precios, ni totales).
     */
    public function store(Request $request, ServicioReservas $servicioReservas): JsonResponse
    {
        $datos = $request->validate([
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.salida_id' => ['required', 'integer', 'exists:salidas,id'],
            'items.*.cantidad_personas' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $reserva = $servicioReservas->reservar($datos['cliente_id'], $datos['items']);
        } catch (CuposInsuficientesException $e) {
            return response()->json([
                'mensaje' => $e->getMessage(),
                'salida_id' => $e->salidaId,
            ], 422);
        }

        return response()->json([
            'id' => $reserva->id,
            'cliente_id' => $reserva->cliente_id,
            'fecha' => $reserva->fecha->toDateTimeString(),
            'total' => $reserva->total,
            'items' => $reserva->items->map(fn ($item) => [
                'salida_id' => $item->salida_id,
                'cantidad_personas' => $item->cantidad_personas,
                'precio_unitario' => $item->precio_unitario,
                'subtotal' => $item->subtotal(),
            ]),
        ], 201);
    }
}
