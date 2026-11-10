<?php

namespace App\Models;

use CodeIgniter\Model;

class DetalleCompraModel extends Model
{
    protected $table = 'detalle_compra';

    protected $primaryKey = 'id_detalle_compra';

    protected $allowedFields = [
        'id_compra',
        'id_producto',
        'id_presentacion',
        'cantidad',
        'precio'
    ];

    protected $returnType = 'array';
}
