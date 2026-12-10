<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `curso`.
 *
 * Gestiona los cursos de capacitación y confección ofrecidos por el taller municipal.
 */
class CursoModel extends Model
{
    protected $table         = 'curso';
    protected $primaryKey    = 'id_curso';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'nombre_curso',
        'descripcion',
    ];
}
