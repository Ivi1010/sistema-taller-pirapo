<?php

namespace App\Models;

use CodeIgniter\Model;

class PersonaModel extends Model
{
    protected $table = 'persona';
    protected $primaryKey = 'id_persona';

    protected $allowedFields = [
        'tipo_persona',
        'cedula',
        'nombre',
        'apellido',
        'razon_social',
        'ruc',
        'telefono',
        'direccion'
    ];
}