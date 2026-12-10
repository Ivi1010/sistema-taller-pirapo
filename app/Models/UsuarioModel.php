<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Modelo de la tabla `usuario`.
 *
 * Administra las cuentas de acceso al sistema, sus credenciales cifradas,
 * su estado ('Activo' / 'Inactivo') y su rol de acceso en `rol_acceso`.
 */
class UsuarioModel extends Model
{
    protected $table         = 'usuario';
    protected $primaryKey    = 'id_usuario';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'nombre_usuario',
        'contrasena',
        'estado',
        'id_rol_acceso',
    ];
}
