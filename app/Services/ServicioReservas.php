<?php

namespace App\Services;

use App\Exceptions\CuposInsuficientesException;
use App\Models\Cliente;
use App\Models\Reserva;
use App\Models\Salida;
use Illuminate\Support\Facades\DB;

/**
 * CLASE DE CONTROL del caso de uso "Registrar reserva".
 *
 * Concentra la logica del negocio para que el controlador solo valide y delegue:
 *  - crea la reserva y sus items,
 *  - copia el precio por persona VIGENTE del tour en cada item,
 *  - descuenta los cupos de cada salida,
 *  - calcula el total,
 *  - y garantiza "todo o nada" si alguna salida no tiene cupos.
 */
class ServicioReservas
{
    /**
     * @param  array<int, array{salida_id: int, cantidad_personas: int}>  $items
     *
     * @throws CuposInsuficientesException
     */
    public function reservar(int $clienteId, array $items): Reserva
    {
        // Una sola transaccion: o se confirma todo o no queda nada en la base.
        return DB::transaction(function () use ($clienteId, $items) {

            $cliente = Cliente::findOrFail($clienteId);

            $reserva = Reserva::create([
                'cliente_id' => $cliente->id,
                'fecha' => now(),
                'total' => 0,
            ]);

            $total = 0.0;

            // Si la misma salida viene repetida en la peticion se suma una sola vez,
            // asi la validacion de cupos se hace contra la cantidad real pedida.
            foreach ($this->agruparPorSalida($items) as $salidaId => $cantidad) {

                // Bloqueo pesimista: deja la fila de la salida tomada hasta el
                // commit, para que una transaccion concurrente no lea los mismos
                // cupos "libres" y los venda dos veces.
                $salida = Salida::whereKey($salidaId)->lockForUpdate()->firstOrFail();

                // Precio vigente del tour en el momento de reservar (se congela).
                $precioUnitario = (float) $salida->tour->precio_por_persona;

                // Descuento CONDICIONAL y atomico: un unico UPDATE ... WHERE
                // cupos_disponibles >= cantidad. Si otra transaccion se adelanto,
                // afecta 0 filas y sabemos que ya no hay campo.
                $filasAfectadas = Salida::whereKey($salida->id)
                    ->where('cupos_disponibles', '>=', $cantidad)
                    ->decrement('cupos_disponibles', $cantidad);

                if ($filasAfectadas === 0) {
                    // Sale de la transaccion -> rollback -> no se registra nada.
                    throw new CuposInsuficientesException(
                        salidaId: $salida->id,
                        solicitados: $cantidad,
                        disponibles: (int) $salida->cupos_disponibles,
                    );
                }

                $reserva->items()->create([
                    'salida_id' => $salida->id,
                    'cantidad_personas' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                ]);

                $total += $cantidad * $precioUnitario;
            }

            $reserva->update(['total' => $total]);

            return $reserva->load(['cliente', 'items.salida']);
        });
    }

    /**
     * @param  array<int, array{salida_id: int, cantidad_personas: int}>  $items
     * @return array<int, int>  salida_id => cantidad total de personas
     */
    private function agruparPorSalida(array $items): array
    {
        $agrupados = [];

        foreach ($items as $item) {
            $salidaId = (int) $item['salida_id'];
            $agrupados[$salidaId] = ($agrupados[$salidaId] ?? 0) + (int) $item['cantidad_personas'];
        }

        return $agrupados;
    }
}
