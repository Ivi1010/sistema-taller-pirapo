<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

/**
 * Controlador de autenticación de usuarios.
 *
 * Gestiona el formulario de inicio de sesión, la verificación de credenciales
 * con hash seguro (`password_verify`), la creación de la sesión y el cierre de sesión.
 */
class Login extends BaseController
{
    /**
     * Muestra la pantalla de inicio de sesión o redirige al panel principal
     * si la usuaria ya cuenta con una sesión activa.
     */
    public function index()
    {
        if (session()->get('logueado') === true) {
            return redirect()->to('/inicio');
        }

        return view('login');
    }

    /**
     * Procesa el formulario de ingreso validando usuario activo,
     * coincidencia exacta (sensible a mayúsculas/minúsculas) y contraseña cifrada.
     */
    public function ingresar()
    {
        $usuario = trim((string) $this->request->getPost('nombre_usuario'));
        $contrasena = (string) $this->request->getPost('contrasena');

        if ($usuario === '' || $contrasena === '') {
            return redirect()->to('/login')
                ->withInput()
                ->with('error', 'Ingresá tu nombre de usuario y contraseña.');
        }

        $modelo = new UsuarioModel();

        // Buscar cuenta activa junto con su rol de acceso
        $usuarioEncontrado = $modelo
            ->select('usuario.*, rol_acceso.nombre_rol')
            ->join(
                'rol_acceso',
                'rol_acceso.id_rol_acceso = usuario.id_rol_acceso'
            )
            ->where('BINARY usuario.nombre_usuario = ' . $modelo->db->escape($usuario), null, false)
            ->where('usuario.estado', 'Activo')
            ->first();

        if (
            $usuarioEncontrado &&
            password_verify($contrasena, $usuarioEncontrado['contrasena'])
        ) {
            // Renovar el ID de sesión para prevenir fijación de sesión
            session()->regenerate(true);

            session()->set([
                'id_usuario'     => $usuarioEncontrado['id_usuario'],
                'nombre_usuario' => $usuarioEncontrado['nombre_usuario'],
                'id_rol_acceso'  => $usuarioEncontrado['id_rol_acceso'],
                'rol'            => $usuarioEncontrado['nombre_rol'],
                'logueado'       => true,
            ]);

            return redirect()->to('/inicio');
        }

        // Limpiar cualquier dato previo de autenticación ante un intento fallido
        session()->remove([
            'id_usuario',
            'nombre_usuario',
            'id_rol_acceso',
            'rol',
            'logueado',
        ]);

        return redirect()->to('/login')
            ->withInput()
            ->with('error', 'Usuario o contraseña incorrectos.');
    }

    /**
     * Cierra la sesión actual destruyendo todos los datos de sesión y redirige al login.
     */
    public function salir()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
