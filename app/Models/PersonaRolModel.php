<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla intermedia `persona_rol`.
 *
 * Vincula a cada persona con uno o más roles funcionales dentro del sistema.
 */
class PersonaRolModel extends Model
{
    protected $table         = 'persona_rol';
    protected $primaryKey    = 'id_persona_rol';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_persona',
        'id_rol',
    ];
}
