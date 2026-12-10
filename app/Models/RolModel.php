<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `rol`.
 *
 * Define los roles funcionales que puede cumplir una persona dentro del taller
 * (Alumna, Cliente, Proveedor).
 */
class RolModel extends Model
{
    protected $table         = 'rol';
    protected $primaryKey    = 'id_rol';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'nombre_rol',
    ];
}
