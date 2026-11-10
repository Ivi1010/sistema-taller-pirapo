<?php

namespace App\Models;

use CodeIgniter\Model;

class CuentaCobrarModel extends Model
{
    protected $table = 'cuenta_cobrar';
    protected $primaryKey = 'id_cuenta_cobrar';

    protected $allowedFields = [
        'id_venta',
        'fecha_generacion',
        'monto_total',
        'saldo_pendiente',
        'estado'
    ];

    protected $returnType = 'array';
}
