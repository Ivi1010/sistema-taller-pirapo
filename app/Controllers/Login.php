<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Login extends BaseController
{
    public function index()
    {
        // Si ya inició sesión, ir al inicio
        if (session()->get('logueado') === true) {
            return redirect()->to('/inicio');
        }

        return view('login');
    }

    public function ingresar()
    {
        $usuario = trim($this->request->getPost('nombre_usuario'));
        $contrasena = $this->request->getPost('contrasena');

        $modelo = new UsuarioModel();

        // Buscar usuario y obtener su rol de acceso
        $usuarioEncontrado = $modelo
            ->select('usuario.*, rol_acceso.nombre_rol')
            ->join(
                'rol_acceso',
                'rol_acceso.id_rol_acceso = usuario.id_rol_acceso'
            )
                ->where("BINARY usuario.nombre_usuario = " . $modelo->db->escape($usuario), null, false)
                ->where('usuario.estado', 'Activo')
                ->first();

        if (
            $usuarioEncontrado &&
            password_verify(
                $contrasena,
                $usuarioEncontrado['contrasena']
            )
        ) {
            // Renovar identificador de sesión
            session()->regenerate(true);

            // Guardar datos del usuario y su rol
            session()->set([
                'id_usuario' => $usuarioEncontrado['id_usuario'],
                'nombre_usuario' => $usuarioEncontrado['nombre_usuario'],
                'id_rol_acceso' => $usuarioEncontrado['id_rol_acceso'],
                'rol' => $usuarioEncontrado['nombre_rol'],
                'logueado' => true
            ]);

            return redirect()->to('/inicio');
        }

        // Eliminar datos de autenticación anteriores
        session()->remove([
            'id_usuario',
            'nombre_usuario',
            'id_rol_acceso',
            'rol',
            'logueado'
        ]);

        return redirect()->to('/login')
            ->with('error', 'Usuario o contraseña incorrectos.');
    }

    public function salir()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
