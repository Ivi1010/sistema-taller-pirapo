<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `venta`.
 *
 * Registra la cabecera de cada venta realizada a clientes,
 * su fecha, monto total y estado inicial de pago ('Pagado' o 'Pendiente').
 */
class VentaModel extends Model
{
    protected $table         = 'venta';
    protected $primaryKey    = 'id_venta';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_persona',
        'fecha_venta',
        'total',
        'estado_pago',
    ];
}
