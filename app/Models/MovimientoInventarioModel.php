<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `movimiento_inventario`.
 *
 * Registra el historial de entradas y salidas de stock en la unidad de control
 * de cada producto y variante (compras, ventas y entradas manuales).
 */
class MovimientoInventarioModel extends Model
{
    protected $table         = 'movimiento_inventario';
    protected $primaryKey    = 'id_movimiento';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_producto',
        'id_variante',
        'id_detalle_compra',
        'id_detalle_venta',
        'tipo_movimiento',
        'cantidad',
        'fecha',
    ];
}
