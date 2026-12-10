<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `compra`.
 *
 * Registra la cabecera de cada compra realizada a proveedores,
 * su fecha y el monto total en guaraníes.
 */
class CompraModel extends Model
{
    protected $table         = 'compra';
    protected $primaryKey    = 'id_compra';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_persona',
        'fecha_compra',
        'total',
    ];
}
