<?php

namespace App\Models;

use CodeIgniter\Model;

class DetalleCompraModel extends Model
{
    protected $table = 'detalle_compra';
    protected $primaryKey = 'id_detalle_compra';

    protected $allowedFields = [
        'id_compra',
        'id_producto',
        'id_variante',
        'id_presentacion',
        'cantidad',
        'cantidad_base',
        'precio'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;

    /**
     * Obtiene los detalles de una compra.
     */
    public function obtenerPorCompra(int $idCompra)
    {
        return $this->select(
                'detalle_compra.*,
                 producto.nombre_producto,
                 presentacion_producto.nombre_presentacion,
                 producto_variante.codigo_variante'
            )
            ->join(
                'producto',
                'producto.id_producto = detalle_compra.id_producto'
            )
            ->join(
                'presentacion_producto',
                'presentacion_producto.id_presentacion = detalle_compra.id_presentacion',
                'left'
            )
            ->join(
                'producto_variante',
                'producto_variante.id_variante = detalle_compra.id_variante',
                'left'
            )
            ->where('detalle_compra.id_compra', $idCompra)
            ->findAll();
    }
}
