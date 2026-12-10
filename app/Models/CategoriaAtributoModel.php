<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `categoria_atributo`.
 *
 * Relaciona cada categoría de producto con las características (atributos)
 * que aplican a sus variantes y su orden de visualización.
 */
class CategoriaAtributoModel extends Model
{
    protected $table         = 'categoria_atributo';
    protected $primaryKey    = 'id_categoria';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_categoria',
        'id_atributo',
        'obligatorio',
        'orden',
    ];

    /**
     * Obtiene las características activas asociadas directamente a una categoría.
     *
     * @param int $idCategoria Identificador de la categoría.
     *
     * @return list<array<string, mixed>>
     */
    public function obtenerPorCategoria(int $idCategoria): array
    {
        return $this->db->table('categoria_atributo ca')
            ->select(
                'ap.id_atributo,
                 ap.nombre_atributo,
                 ap.tipo_dato,
                 ap.nivel_aplicacion,
                 ca.obligatorio,
                 ca.orden'
            )
            ->join(
                'atributo_producto ap',
                'ap.id_atributo = ca.id_atributo'
            )
            ->where('ca.id_categoria', $idCategoria)
            ->where('ap.estado', 1)
            ->orderBy('ca.orden', 'ASC')
            ->orderBy('ap.nombre_atributo', 'ASC')
            ->get()
            ->getResultArray();
    }
}
