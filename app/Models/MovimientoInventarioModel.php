<?php

namespace App\Models;

use CodeIgniter\Model;

class MovimientoInventarioModel extends Model
{
    protected $table = 'movimiento_inventario';

    protected $primaryKey = 'id_movimiento';

    protected $allowedFields = [
        'id_producto',
        'id_variante',
        'id_detalle_compra',
        'id_detalle_venta',
        'tipo_movimiento',
        'cantidad',
        'fecha'
    ];

    protected $returnType = 'array';
}
