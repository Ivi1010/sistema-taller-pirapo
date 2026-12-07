<?php

namespace App\Models;

use CodeIgniter\Model;

class PresentacionProductoModel extends Model
{
    protected $table = 'presentacion_producto';
    protected $primaryKey = 'id_presentacion';

    protected $allowedFields = [
        'id_producto',
        'id_variante',
        'nombre_presentacion',
        'factor_conversion',
        'precio_venta',
        'permite_contenido_variable'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;

    /**
     * Obtiene las presentaciones de un producto.
     */
    public function obtenerPorProducto(int $idProducto)
    {
        return $this->where('id_producto', $idProducto)
            ->orderBy('nombre_presentacion', 'ASC')
            ->findAll();
    }

    /**
     * Obtiene las presentaciones de una variante.
     */
    public function obtenerPorVariante(int $idVariante)
    {
        return $this->where('id_variante', $idVariante)
            ->orderBy('nombre_presentacion', 'ASC')
            ->findAll();
    }

    /**
     * Obtiene una presentación con los datos de su producto.
     */
    public function obtenerDetalle(int $idPresentacion)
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
