<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `pago_mensualidad`.
 *
 * Registra los pagos efectuados sobre cada mensualidad y conserva el historial
 * de anulaciones con su motivo y fecha correspondiente.
 */
class PagoMensualidadModel extends Model
{
    protected $table         = 'pago_mensualidad';
    protected $primaryKey    = 'id_pago';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_mensualidad',
        'fecha_pago',
        'monto_pagado',
        'estado',
        'motivo_anulacion',
        'fecha_anulacion',
    ];
}
