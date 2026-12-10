<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `color`.
 *
 * Almacena el catálogo de colores (y su código hexadecimal opcional) para las variantes.
 */
class ColorModel extends Model
{
    protected $table         = 'color';
    protected $primaryKey    = 'id_color';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'nombre_color',
        'codigo_hex',
        'estado',
    ];

    /**
     * Retorna únicamente los colores activos ordenados por nombre.
     *
     * @return list<array<string, mixed>>
     */
    public function obtenerActivos(): array
    {
        return $this->where('estado', 1)
            ->orderBy('nombre_color', 'ASC')
            ->findAll();
    }
}
