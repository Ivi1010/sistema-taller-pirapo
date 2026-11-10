<?php

namespace App\Models;

use CodeIgniter\Model;

class PresentacionProductoModel extends Model
{
    protected $table = 'presentacion_producto';

    protected $primaryKey = 'id_presentacion';

    protected $allowedFields = [
        'id_producto',
        'nombre_presentacion',
        'factor_conversion',
        'precio_venta',
        'permite_contenido_variable'
    ];

    protected $returnType = 'array';
}