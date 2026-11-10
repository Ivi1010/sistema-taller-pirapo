<?php

namespace App\Controllers;

class InventarioController extends BaseController
{
    public function index()
    {
        if (!session()->get('logueado')) {
            return redirect()->to('/login');
        }

        return view('inventario/index');
    }
}