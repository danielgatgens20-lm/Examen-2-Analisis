<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Se lanza cuando una salida no tiene cupos suficientes.
 * Al viajar hacia arriba provoca el rollback de la transaccion en ServicioReservas,
 * de modo que "no se registra nada".
 */
class CuposInsuficientesException extends RuntimeException
{
    public function __construct(
        public readonly int $salidaId,
        public readonly int $solicitados,
        public readonly int $disponibles
    ) {
        parent::__construct(
            "La salida {$salidaId} no tiene cupos suficientes: se solicitaron {$solicitados} y hay {$disponibles}."
        );
    }
}
