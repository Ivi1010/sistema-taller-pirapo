<?php

namespace App\Models;

use CodeIgniter\Model;

class DetalleVentaRolloModel extends Model
{
    protected $table = 'detalle_venta_rollo';
    protected $primaryKey = 'id_detalle_venta_rollo';

    protected $allowedFields = [
        'id_detalle_venta',
        'id_rollo',
        'cantidad_cm'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;

    /**
     * Obtiene los rollos utilizados en un detalle de venta.
     */
    public function obtenerPorDetalleVenta(int $idDetalleVenta)
    {
        return $this->select(
                'detalle_venta_rollo.*,
                 rollo_tela.codigo_rollo'
            )
            ->join(
                'rollo_tela',
                'rollo_tela.id_rollo = detalle_venta_rollo.id_rollo'
            )
            ->where(
                'detalle_venta_rollo.id_detalle_venta',
                $idDetalleVenta
            )
            ->findAll();
    }
}
