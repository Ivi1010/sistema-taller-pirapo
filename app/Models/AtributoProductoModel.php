<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `atributo_producto`.
 *
 * Define las características técnicas disponibles para describir variantes
 * de productos (texto, número, fecha o booleano).
 */
class AtributoProductoModel extends Model
{
    protected $table         = 'atributo_producto';
    protected $primaryKey    = 'id_atributo';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'nombre_atributo',
        'tipo_dato',
        'nivel_aplicacion',
        'estado',
    ];

    /**
     * Obtiene todas las características activas ordenadas alfabéticamente.
     *
     * @return list<array<string, mixed>>
     */
    public function obtenerActivos(): array
    {
        return $this->where('estado', 1)
            ->orderBy('nombre_atributo', 'ASC')
            ->findAll();
    }

    /**
     * Obtiene las características activas vinculadas a una categoría mediante `categoria_atributo`.
     *
     * @param int $idCategoria Identificador de la categoría.
     *
     * @return list<array<string, mixed>>
     */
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
