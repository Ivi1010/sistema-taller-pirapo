<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoAtributoValorModel extends Model
{
    protected $table = 'producto_atributo_valor';
    protected $primaryKey = 'id_producto_atributo';

    protected $allowedFields = [
        'id_producto',
        'id_atributo',
        'valor'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;

    public function obtenerPorProducto(int $idProducto)
    {
        return $this->select(
                'producto_atributo_valor.*,
                 atributo_producto.nombre_atributo'
            )
            ->join(
                'atributo_producto',
                'atributo_producto.id_atributo = producto_atributo_valor.id_atributo'
            )
            ->where('producto_atributo_valor.id_producto', $idProducto)
            ->findAll();
    }
}
