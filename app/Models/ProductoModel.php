<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `producto`.
 *
 * Gestiona los materiales e insumos generales del taller junto con su categoría
 * y su unidad base de control de inventario.
 */
class ProductoModel extends Model
{
    protected $table         = 'producto';
    protected $primaryKey    = 'id_producto';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_categoria',
        'id_unidad_base',
        'nombre_producto',
    ];

    /**
     * Obtiene todos los productos con el nombre de su categoría y unidad de medida base.
     *
     * @return list<array<string, mixed>>
     */
    public function obtenerProductos(): array
    {
        return $this->select(
                'producto.*,
                 categoria_producto.nombre_categoria,
                 unidad_medida.nombre_unidad,
                 unidad_medida.abreviatura'
            )
            ->join(
                'categoria_producto',
                'categoria_producto.id_categoria = producto.id_categoria'
            )
            ->join(
                'unidad_medida',
                'unidad_medida.id_unidad = producto.id_unidad_base'
            )
            ->orderBy('producto.nombre_producto', 'ASC')
            ->findAll();
    }

    /**
     * Obtiene un producto específico con su categoría y unidad base.
     *
     * @param int $id Identificador del producto.
     *
     * @return array<string, mixed>|null
     */
    public function obtenerPorId(int $id): ?array
    {
        return $this->select(
                'producto.*,
                 categoria_producto.nombre_categoria,
                 unidad_medida.nombre_unidad,
                 unidad_medida.abreviatura'
            )
            ->join(
                'categoria_producto',
                'categoria_producto.id_categoria = producto.id_categoria'
            )
            ->join(
                'unidad_medida',
                'unidad_medida.id_unidad = producto.id_unidad_base'
            )
            ->where('producto.id_producto', $id)
            ->first();
    }
}
