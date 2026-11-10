<?php

namespace App\Controllers;

class InicioController extends BaseController
{
    public function index()
    {
        // Verificar que la encargada haya iniciado sesión
        if (!session()->get('logueado')) {
            return redirect()->to('/login');
        }

        return view('inicio');
    }
}