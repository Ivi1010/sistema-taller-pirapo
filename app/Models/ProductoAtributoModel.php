<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoAtributoModel extends Model
{
    protected $table = 'producto_atributo';
    protected $primaryKey = 'id_producto_atributo';

    protected $allowedFields = [
        'id_producto',
        'id_atributo',
        'valor'
    ];

    protected $returnType = 'array';
}