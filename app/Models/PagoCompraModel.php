<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `pago_compra`.
 *
 * Registra los pagos iniciales o abonos posteriores efectuados a proveedores
 * por las compras registradas.
 */
class PagoCompraModel extends Model
{
    protected $table         = 'pago_compra';
    protected $primaryKey    = 'id_pago_compra';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_compra',
        'fecha_pago',
        'monto_pagado',
    ];
}
