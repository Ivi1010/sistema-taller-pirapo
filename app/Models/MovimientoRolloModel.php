<?php

namespace App\Models;

use CodeIgniter\Model;

class MovimientoRolloModel extends Model
{
    protected $table = 'movimiento_rollo';
    protected $primaryKey = 'id_movimiento_rollo';

    protected $allowedFields = [
        'id_rollo',
        'id_detalle_venta',
        'tipo_movimiento',
        'cantidad_cm',
        'fecha_movimiento',
        'observacion'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;

    /**
     * Obtiene los movimientos de un rollo.
     */
    public function obtenerPorRollo(int $idRollo)
    {
        return $this->where('id_rollo', $idRollo)
            ->orderBy('fecha_movimiento', 'DESC')
            ->findAll();
    }

    /**
     * Obtiene el historial de movimientos de todos los rollos.
     */
    public function obtenerHistorial()
    {
        return $this->select(
                'movimiento_rollo.*,
                 rollo_tela.codigo_rollo'
            )
            ->join(
                'rollo_tela',
                'rollo_tela.id_rollo = movimiento_rollo.id_rollo'
            )
            ->orderBy('movimiento_rollo.fecha_movimiento', 'DESC')
            ->findAll();
    }
}
