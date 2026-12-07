<?php

namespace App\Models;

use CodeIgniter\Model;

class RolloTelaModel extends Model
{
    protected $table = 'rollo_tela';
    protected $primaryKey = 'id_rollo';

    protected $allowedFields = [
        'id_variante',
        'id_detalle_compra',
        'codigo_rollo',
        'longitud_inicial_cm',
        'longitud_disponible_cm',
        'estado',
        'fecha_ingreso',
        'costo_total',
        'costo_por_cm'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;

    /**
     * Obtiene todos los rollos de una variante.
     */
    public function obtenerPorVariante(int $idVariante)
    {
        return $this->where('id_variante', $idVariante)
            ->orderBy('fecha_ingreso', 'ASC')
            ->findAll();
    }

    /**
     * Obtiene los rollos que todavía tienen tela disponible.
     */
    public function obtenerDisponibles(int $idVariante)
    {
        return $this->where('id_variante', $idVariante)
            ->where('longitud_disponible_cm >', 0)
            ->where('estado', 'Disponible')
            ->orderBy('fecha_ingreso', 'ASC')
            ->findAll();
    }

    /**
     * Calcula la cantidad total disponible de una variante.
     */
    public function calcularStockDisponible(int $idVariante): float
    {
        return (float) $this->selectSum('longitud_disponible_cm', 'total')
            ->where('id_variante', $idVariante)
            ->where('estado', 'Disponible')
            ->first()['total'];
    }
}
