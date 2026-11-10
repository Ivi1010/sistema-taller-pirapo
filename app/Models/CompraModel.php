<?php

namespace App\Models;

use CodeIgniter\Model;

class CompraModel extends Model
{
    protected $table = 'compra';
    protected $primaryKey = 'id_compra';

    protected $allowedFields = [
        'id_persona',
        'fecha_compra',
        'total'
    ];

    protected $returnType = 'array';
}
