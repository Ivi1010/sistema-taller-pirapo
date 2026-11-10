<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Login extends BaseController
{
    public function index()
    {
        // Si ya inició sesión, ir directamente al inicio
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

        $usuarioEncontrado = $modelo
            ->where('nombre_usuario', $usuario)
            ->where('estado', 'Activo')
            ->first();

        if (
            $usuarioEncontrado &&
            password_verify($contrasena, $usuarioEncontrado['contrasena'])
        ) {
            // Renovar el identificador de sesión
            session()->regenerate(true);

            // Guardar los datos de la sesión
            session()->set([
                'id_usuario' => $usuarioEncontrado['id_usuario'],
                'nombre_usuario' => $usuarioEncontrado['nombre_usuario'],
                'logueado' => true
            ]);

            return redirect()->to('/inicio');
        }

        // Eliminar cualquier sesión de autenticación anterior
        session()->remove([
            'id_usuario',
            'nombre_usuario',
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