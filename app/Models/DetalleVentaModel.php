<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `detalle_venta`.
 *
 * Almacena cada línea de producto vendido, su variante, presentación,
 * cantidad vendida, cantidad descontada en unidad base y precio aplicado.
 */
class DetalleVentaModel extends Model
{
    protected $table         = 'detalle_venta';
    protected $primaryKey    = 'id_detalle_venta';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_venta',
        'id_producto',
        'id_variante',
        'id_presentacion',
        'cantidad',
        'cantidad_base',
        'precio',
        'porcentaje_descuento',
        'monto_descuento',
    ];

    /**
     * Obtiene los detalles de una venta con su producto, presentación y variante.
     *
     * @param int $idVenta Identificador de la venta.
     *
     * @return list<array<string, mixed>>
     */
    public function obtenerPorVenta(int $idVenta): array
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
