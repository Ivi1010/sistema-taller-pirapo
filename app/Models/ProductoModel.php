<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoModel extends Model
{
    protected $table = 'producto';
    protected $primaryKey = 'id_producto';

    protected $allowedFields = [
        'id_categoria',
        'id_unidad_base',
        'nombre_producto'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;

    public function obtenerProductos()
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

    public function obtenerPorId(int $id)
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
