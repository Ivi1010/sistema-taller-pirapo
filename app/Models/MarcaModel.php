<?php

namespace App\Models;

use CodeIgniter\Model;

class MarcaModel extends Model
{
    protected $table = 'marca';
    protected $primaryKey = 'id_marca';

    protected $allowedFields = [
        'nombre_marca',
        'estado'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;

    public function obtenerActivas()
    {
        return $this->where('estado', 1)
            ->orderBy('nombre_marca', 'ASC')
            ->findAll();
    }
}
