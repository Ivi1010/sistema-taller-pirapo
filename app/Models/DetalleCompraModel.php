<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `detalle_compra`.
 *
 * Almacena cada línea de producto adquirido en una compra, incluyendo su
 * variante, presentación, cantidad comprada, cantidad convertida a unidad base
 * y precio unitario de compra.
 */
class DetalleCompraModel extends Model
{
    protected $table         = 'detalle_compra';
    protected $primaryKey    = 'id_detalle_compra';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_compra',
        'id_producto',
        'id_variante',
        'id_presentacion',
        'cantidad',
        'cantidad_base',
        'precio',
    ];

    /**
     * Obtiene los detalles de una compra con los nombres de producto, presentación y variante.
     *
     * @param int $idCompra Identificador de la compra.
     *
     * @return list<array<string, mixed>>
     */
    public function obtenerPorCompra(int $idCompra): array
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
