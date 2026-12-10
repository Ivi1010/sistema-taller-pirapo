<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `marca`.
 *
 * Almacena el catálogo de marcas disponibles para asociar a las variantes de productos.
 */
class MarcaModel extends Model
{
    protected $table         = 'marca';
    protected $primaryKey    = 'id_marca';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'nombre_marca',
        'estado',
    ];

    /**
     * Retorna únicamente las marcas activas ordenadas por nombre.
     *
     * @return list<array<string, mixed>>
     */
    public function obtenerActivas(): array
    {
        return $this->where('estado', 1)
            ->orderBy('nombre_marca', 'ASC')
            ->findAll();
    }
}
