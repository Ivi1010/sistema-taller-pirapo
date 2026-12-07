<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoriaAtributoModel extends Model
{
    protected $table = 'categoria_atributo';
    protected $primaryKey = 'id_categoria';

    protected $allowedFields = [
        'id_categoria',
        'id_atributo'
    ];

    protected $returnType = 'array';
    protected $useTimestamps = false;

    /**
     * Obtiene los atributos correspondientes al perfil
     * asignado a una categoría.
     */
    public function obtenerPorCategoria(int $idCategoria)
    {
        return $this->db->table('categoria_perfil cp')
            ->select(
                'ap.id_atributo,
                 ap.nombre_atributo,
                 ap.tipo_dato,
                 ap.nivel_aplicacion'
            )
            ->join(
                'perfil_atributo pa',
                'pa.id_perfil = cp.id_perfil'
            )
            ->join(
                'atributo_producto ap',
                'ap.id_atributo = pa.id_atributo'
            )
            ->where('cp.id_categoria', $idCategoria)
            ->where('ap.estado', 1)
            ->orderBy('ap.nombre_atributo', 'ASC')
            ->get()
            ->getResultArray();
    }
}
