<?php

namespace App\Controllers;

use App\Models\CategoriaProductoModel;

class CategoriaProductoController extends BaseController
{
    protected $categoriaModel;

    public function __construct()
    {
        $this->categoriaModel = new CategoriaProductoModel();
    }

    public function index()
    {
        $data = [
            'titulo' => 'Categorías de productos',
            'categorias' => $this->categoriaModel
                ->orderBy('nombre_categoria', 'ASC')
                ->findAll()
        ];

        return view('inventario/categorias/index', $data);
    }

    public function crear()
    {
        return view('inventario/categorias/crear', [
            'titulo' => 'Registrar categoría'
        ]);
    }

    public function guardar()
    {
        $nombre = trim($this->request->getPost('nombre_categoria'));

        if ($nombre === '') {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'El nombre de la categoría es obligatorio.');
        }

        $existe = $this->categoriaModel
            ->where('nombre_categoria', $nombre)
            ->first();

        if ($existe) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'La categoría ya existe.');
        }

        $this->categoriaModel->insert([
            'nombre_categoria' => $nombre
        ]);

        return redirect()
            ->to('/inventario/categorias')
            ->with('success', 'Categoría registrada correctamente.');
    }
}