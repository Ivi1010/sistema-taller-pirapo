<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `persona`.
 *
 * Representa tanto a personas físicas (alumnas, clientes, proveedores)
 * como a personas jurídicas (empresas proveedoras o clientes).
 */
class PersonaModel extends Model
{
    protected $table         = 'persona';
    protected $primaryKey    = 'id_persona';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'tipo_persona',
        'cedula',
        'nombre',
        'apellido',
        'razon_social',
        'ruc',
        'telefono',
        'direccion',
    ];
}
