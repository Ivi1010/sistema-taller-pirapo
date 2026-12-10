<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `categoria_producto`.
 *
 * Administra las categorías en las que se agrupan los materiales e insumos del taller.
 */
class CategoriaProductoModel extends Model
{
    protected $table         = 'categoria_producto';
    protected $primaryKey    = 'id_categoria';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'nombre_categoria',
    ];

    /**
     * Retorna todas las categorías ordenadas alfabéticamente.
     *
     * @return list<array<string, mixed>>
     */
    public function obtenerTodas(): array
    {
        return $this->orderBy('nombre_categoria', 'ASC')
            ->findAll();
    }

    /**
     * Busca una categoría por su identificador.
     *
     * @param int $idCategoria Identificador de la categoría.
     *
     * @return array<string, mixed>|null
     */
    public function obtenerPorId(int $idCategoria): ?array
    {
        return $this->find($idCategoria);
    }
}
