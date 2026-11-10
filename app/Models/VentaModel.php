<?php

namespace App\Models;

use CodeIgniter\Model;

class VentaModel extends Model
{
    protected $table = 'venta';
    protected $primaryKey = 'id_venta';

    protected $allowedFields = [
        'id_persona',
        'fecha_venta',
        'total',
        'estado_pago'
    ];

    protected $returnType = 'array';
}