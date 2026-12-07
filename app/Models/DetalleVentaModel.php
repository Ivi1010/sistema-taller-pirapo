<?php

namespace App\Models;

use CodeIgniter\Model;

class DetalleVentaModel extends Model
{
    protected $table = 'detalle_venta';
    protected $primaryKey = 'id_detalle_venta';

    protected $allowedFields = [
        'id_venta',
        'id_producto',
        'id_variante',
        'id_presentacion',
        'cantidad',
        'cantidad_base',
        'precio',
        'porcentaje_descuento',
        'monto_descuento'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;

    /**
     * Obtiene los detalles de una venta.
     */
    public function obtenerPorVenta(int $idVenta)
    {
        return $this->select(
                'detalle_venta.*,
                 producto.nombre_producto,
                 presentacion_producto.nombre_presentacion,
                 producto_variante.codigo_variante'
            )
            ->join(
                'producto',
                'producto.id_producto = detalle_venta.id_producto'
            )
            ->join(
                'presentacion_producto',
                'presentacion_producto.id_presentacion = detalle_venta.id_presentacion',
                'left'
            )
            ->join(
                'producto_variante',
                'producto_variante.id_variante = detalle_venta.id_variante',
                'left'
            )
            ->where('detalle_venta.id_venta', $idVenta)
            ->findAll();
    }
}
