<?php

namespace App\Models;

use CodeIgniter\Model;

class PagoCompraModel extends Model
{
    protected $table = 'pago_compra';
    protected $primaryKey = 'id_pago_compra';

    protected $allowedFields = [
        'id_compra',
        'fecha_pago',
        'monto_pagado'
    ];

    protected $returnType = 'array';
}
