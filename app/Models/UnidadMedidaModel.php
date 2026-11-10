<?php

namespace App\Models;

use CodeIgniter\Model;

class UnidadMedidaModel extends Model
{
    protected $table = 'unidad_medida';
    protected $primaryKey = 'id_unidad';

    protected $allowedFields = [
        'nombre_unidad',
        'abreviatura',
        'estado'
    ];

    protected $returnType = 'array';
}