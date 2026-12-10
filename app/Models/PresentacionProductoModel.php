<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `presentacion_producto`.
 *
 * Define las presentaciones comerciales de compra y venta de un producto o variante
 * (por ejemplo: Metro, Centímetro, Unidad, Paquete), su factor de conversión hacia
 * la unidad de control y su precio de venta en guaraníes.
 */
class PresentacionProductoModel extends Model
{
    protected $table         = 'presentacion_producto';
    protected $primaryKey    = 'id_presentacion';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_producto',
        'id_variante',
        'nombre_presentacion',
        'factor_conversion',
        'precio_venta',
        'permite_contenido_variable',
    ];

    /**
     * Obtiene todas las presentaciones de un producto.
     *
     * @param int $idProducto Identificador del producto.
     *
     * @return list<array<string, mixed>>
     */
    public function obtenerPorProducto(int $idProducto): array
    {
        return $this->where('id_producto', $idProducto)
            ->orderBy('nombre_presentacion', 'ASC')
            ->findAll();
    }

    /**
     * Obtiene las presentaciones asociadas a una variante específica.
     *
     * @param int $idVariante Identificador de la variante.
     *
     * @return list<array<string, mixed>>
     */
    public function obtenerPorVariante(int $idVariante): array
    {
        return $this->where('id_variante', $idVariante)
            ->orderBy('nombre_presentacion', 'ASC')
            ->findAll();
    }

    /**
     * Obtiene una presentación junto con los datos principales de su producto.
     *
     * @param int $idPresentacion Identificador de la presentación.
     *
     * @return array<string, mixed>|null
     */
    public function obtenerDetalle(int $idPresentacion): ?array
    {
        return $this->select(
                'presentacion_producto.*,
                 producto.nombre_producto,
                 producto.id_categoria'
            )
            ->join(
                'producto',
                'producto.id_producto = presentacion_producto.id_producto'
            )
            ->where('presentacion_producto.id_presentacion', $idPresentacion)
            ->first();
    }
}
