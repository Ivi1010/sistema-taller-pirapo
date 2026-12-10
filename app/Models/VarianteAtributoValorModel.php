<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `variante_atributo_valor`.
 *
 * Almacena los valores de las características personalizadas asignadas
 * a cada variante de producto (por ejemplo: composición, grosor, tamaño).
 */
class VarianteAtributoValorModel extends Model
{
    protected $table         = 'variante_atributo_valor';
    protected $primaryKey    = 'id_variante_atributo';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_variante',
        'id_atributo',
        'valor',
    ];

    /**
     * Obtiene los atributos y sus valores para una variante específica,
     * incluyendo el nombre y tipo de dato definidos en `atributo_producto`.
     *
     * @param int $idVariante Identificador de la variante.
     *
     * @return list<array<string, mixed>>
     */
    public function obtenerPorVariante(int $idVariante): array
    {
        return $this->select(
                'variante_atributo_valor.*,
                 atributo_producto.nombre_atributo,
                 atributo_producto.tipo_dato'
            )
            ->join(
                'atributo_producto',
                'atributo_producto.id_atributo = variante_atributo_valor.id_atributo'
            )
            ->where('variante_atributo_valor.id_variante', $idVariante)
            ->findAll();
    }
}
