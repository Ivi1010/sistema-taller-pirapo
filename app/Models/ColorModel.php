<?php

namespace App\Models;

use CodeIgniter\Model;

class ColorModel extends Model
{
    protected $table = 'color';
    protected $primaryKey = 'id_color';

    protected $allowedFields = [
        'nombre_color',
        'codigo_hex',
        'estado'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;

    public function obtenerActivos()
    {
        return $this->where('estado', 1)
            ->orderBy('nombre_color', 'ASC')
            ->findAll();
    }
}
