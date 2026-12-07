<?php

namespace App\Models;

use CodeIgniter\Model;

class VarianteAtributoModel extends Model
{
    protected $table = 'variante_atributo';
    protected $primaryKey = 'id_variante_atributo';

    protected $allowedFields = [
        'id_variante',
        'id_atributo',
        'valor'
    ];

    protected $returnType = 'array';
}