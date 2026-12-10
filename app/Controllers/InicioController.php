<?php

namespace App\Controllers;

/**
 * Controlador del panel principal (Dashboard de bienvenida).
 *
 * Muestra la vista inicial con los accesos a los módulos habilitados
 * según el rol de acceso de la usuaria autenticada.
 */
class InicioController extends BaseController
{
    /**
     * Renderiza la pantalla principal del sistema.
     */
    public function index()
    {
        if (!session()->get('logueado')) {
            return redirect()->to('/login');
        }

        return view('inicio');
    }
}
