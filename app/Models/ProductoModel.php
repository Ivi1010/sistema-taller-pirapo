<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoModel extends Model
{
    protected $table = 'producto';
    protected $primaryKey = 'id_producto';

    protected $allowedFields = [
        'id_categoria',
        'id_unidad_base',
        'nombre_producto'
    ];

    protected $returnType = 'array';
}