<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `unidad_medida`.
 *
 * Gestiona las unidades de control del inventario (metros, centímetros, unidades, etc.)
 * y su estado ('Activo' / 'Inactivo').
 */
class UnidadMedidaModel extends Model
{
    protected $table         = 'unidad_medida';
    protected $primaryKey    = 'id_unidad';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'nombre_unidad',
        'abreviatura',
        'estado',
    ];
}
