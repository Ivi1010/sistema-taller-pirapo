<?php

namespace App\Models;

use CodeIgniter\Model;

class AtributoInventarioModel extends Model
{
    protected $table = 'atributo_inventario';
    protected $primaryKey = 'id_atributo';

    protected $allowedFields = [
        'nombre_atributo',
        'tipo_dato',
        'aplica_a',
        'estado'
    ];

    protected $returnType = 'array';
}
