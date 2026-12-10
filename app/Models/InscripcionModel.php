<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `inscripcion`.
 *
 * Registra la vinculación de una alumna con un curso, su fecha de inscripción
 * y su estado ('Activa' o 'Inactiva').
 */
class InscripcionModel extends Model
{
    protected $table         = 'inscripcion';
    protected $primaryKey    = 'id_inscripcion';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_persona',
        'id_curso',
        'fecha_inscripcion',
        'estado',
    ];
}
