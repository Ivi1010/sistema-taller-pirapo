<?php

namespace App\Models;

use CodeIgniter\Model;

class VarianteAtributoValorModel extends Model
{
    protected $table = 'variante_atributo_valor';
    protected $primaryKey = 'id_variante_atributo';

    protected $allowedFields = [
        'id_variante',
        'id_atributo',
        'valor'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;

    public function obtenerPorVariante(int $idVariante)
    {
        return $this->select(
                'variante_atributo_valor.*,
                 atributo_producto.nombre_atributo'
            )
            ->join(
                'atributo_producto',
                'atributo_producto.id_atributo = variante_atributo_valor.id_atributo'
            )
            ->where('variante_atributo_valor.id_variante', $idVariante)
            ->findAll();
    }
}
