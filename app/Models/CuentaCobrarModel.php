<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `cuenta_cobrar`.
 *
 * Controla las deudas generadas por ventas a crédito, manteniendo el monto total,
 * el saldo pendiente de cobro y el estado ('Pendiente' / 'Pagada').
 */
class CuentaCobrarModel extends Model
{
    protected $table         = 'cuenta_cobrar';
    protected $primaryKey    = 'id_cuenta_cobrar';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_venta',
        'fecha_generacion',
        'monto_total',
        'saldo_pendiente',
        'estado',
    ];
}
