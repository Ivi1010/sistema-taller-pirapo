<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `producto_variante`.
 *
 * Representa las versiones concretas de un producto (marca, color, código y descripción)
 * sobre las cuales se controla el stock real en inventario.
 */
class ProductoVarianteModel extends Model
{
    protected $table         = 'producto_variante';
    protected $primaryKey    = 'id_variante';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_producto',
        'id_marca',
        'id_color',
        'codigo_variante',
        'descripcion_variante',
        'estado',
    ];

    /**
     * Obtiene todas las variantes de un producto con el nombre de su marca y color.
     *
     * @param int $idProducto Identificador del producto.
     *
     * @return list<array<string, mixed>>
     */
    public function obtenerPorProducto(int $idProducto): array
    {
        return $this->select(
                'producto_variante.*,
                 marca.nombre_marca,
                 color.nombre_color'
            )
            ->join(
                'marca',
                'marca.id_marca = producto_variante.id_marca',
                'left'
            )
            ->join(
                'color',
                'color.id_color = producto_variante.id_color',
                'left'
            )
            ->where('producto_variante.id_producto', $idProducto)
            ->orderBy('producto_variante.id_variante', 'ASC')
            ->findAll();
    }

    /**
     * Obtiene únicamente las variantes activas de un producto.
     *
     * @param int $idProducto Identificador del producto.
     *
     * @return list<array<string, mixed>>
     */
    public function obtenerActivasPorProducto(int $idProducto): array
    {
        return $this->where('id_producto', $idProducto)
            ->where('estado', 1)
            ->findAll();
    }
}
