<?php

namespace App\Controllers;

/**
 * Controlador de la portada del módulo de inventario.
 *
 * Presenta los accesos directos a productos, catálogos, compras, ventas
 * y movimientos de inventario.
 */
class InventarioController extends BaseController
{
    /**
     * Muestra la vista resumen de opciones del módulo de inventario.
     */
    public function index()
    {
        if (!session()->get('logueado')) {
            return redirect()->to('/login');
        }

        return view('inventario/index');
    }
}
