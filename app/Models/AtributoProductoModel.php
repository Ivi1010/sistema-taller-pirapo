<?php

namespace App\Models;

use CodeIgniter\Model;

class AtributoProductoModel extends Model
{
    protected $table = 'atributo_producto';
    protected $primaryKey = 'id_atributo';

    protected $allowedFields = [
        'nombre_atributo',
        'tipo_dato',
        'nivel_aplicacion',
        'estado'
    ];

    protected $returnType = 'array';
    protected $useTimestamps = false;

    /**
     * Obtiene todos los atributos activos.
     */
    public function obtenerActivos()
    {
        return $this->where('estado', 1)
            ->orderBy('nombre_atributo', 'ASC')
            ->findAll();
    }
public function obtenerPorCategoria(int $idCategoria): array
{
    return $this->db->table('categoria_atributo ca')
        ->select('ap.id_atributo, ap.nombre_atributo, ap.tipo_dato, ap.nivel_aplicacion, ap.estado, ca.obligatorio, ca.orden')
        ->join('atributo_producto ap', 'ap.id_atributo = ca.id_atributo')
        ->where('ca.id_categoria', $idCategoria)
        ->where('ap.estado', 1)
        ->orderBy('ca.orden', 'ASC')
        ->orderBy('ap.nombre_atributo', 'ASC')
        ->get()
        ->getResultArray();
}
}
