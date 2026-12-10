<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `mensualidad`.
 *
 * Almacena las cuotas mensuales generadas para cada inscripción (febrero a noviembre),
 * junto con su año, monto, fecha de vencimiento y estado ('Pagada', 'Pendiente', 'Vencida').
 */
class MensualidadModel extends Model
{
    protected $table         = 'mensualidad';
    protected $primaryKey    = 'id_mensualidad';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_inscripcion',
        'mes',
        'anio',
        'monto',
        'fecha_vencimiento',
        'estado',
    ];
}
