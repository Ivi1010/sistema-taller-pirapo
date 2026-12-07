<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoVarianteModel extends Model
{
    protected $table = 'producto_variante';
    protected $primaryKey = 'id_variante';

    protected $allowedFields = [
        'id_producto',
        'id_marca',
        'id_color',
        'codigo_variante',
        'descripcion_variante',
        'estado'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;

    public function obtenerPorProducto(int $idProducto)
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

    public function obtenerActivasPorProducto(int $idProducto)
    {
        return $this->where('id_producto', $idProducto)
            ->where('estado', 1)
            ->findAll();
    }
}
