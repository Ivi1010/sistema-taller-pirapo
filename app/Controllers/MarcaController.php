<?php

namespace App\Controllers;

use App\Models\MarcaModel;

class MarcaController extends BaseController
{
    protected $marcaModel;

    public function __construct()
    {
        $this->marcaModel = new MarcaModel();
    }

    // Listar marcas
    public function index()
    {
        $marcas = $this->marcaModel
            ->orderBy('nombre_marca', 'ASC')
            ->findAll();

        return view('inventario/marcas/index', [
            'titulo' => 'Marcas',
            'marcas' => $marcas
        ]);
    }

    // Mostrar formulario de creación
    public function crear()
    {
        return view('inventario/marcas/crear', [
            'titulo' => 'Registrar marca'
        ]);
    }

    // Guardar marca
    public function guardar()
    {
        $nombre = trim($this->request->getPost('nombre_marca'));

        if ($nombre === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El nombre de la marca es obligatorio.');
        }

        if (mb_strlen($nombre) > 80) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El nombre no puede superar los 80 caracteres.');
        }

        $duplicada = $this->marcaModel
            ->where('nombre_marca', $nombre)
            ->first();

        if ($duplicada) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Esta marca ya se encuentra registrada.');
        }

        $this->marcaModel->insert([
            'nombre_marca' => $nombre,
            'estado' => 1
        ]);

        return redirect()->to('inventario/marcas')
            ->with('success', 'Marca registrada correctamente.');
    }

    // Mostrar formulario de edición
    public function editar($id)
    {
        $marca = $this->marcaModel->find($id);

        if (!$marca) {
            return redirect()->to('inventario/marcas')
                ->with('error', 'La marca solicitada no existe.');
        }

        return view('inventario/marcas/editar', [
            'titulo' => 'Editar marca',
            'marca' => $marca
        ]);
    }

    // Actualizar marca
    public function actualizar($id)
    {
        $marca = $this->marcaModel->find($id);

        if (!$marca) {
            return redirect()->to('inventario/marcas')
                ->with('error', 'La marca solicitada no existe.');
        }

        $nombre = trim($this->request->getPost('nombre_marca'));

        if ($nombre === '' || mb_strlen($nombre) > 80) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ingresá un nombre válido de hasta 80 caracteres.');
        }

        $duplicada = $this->marcaModel
            ->where('nombre_marca', $nombre)
            ->where('id_marca !=', $id)
            ->first();

        if ($duplicada) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ya existe otra marca con ese nombre.');
        }

        $this->marcaModel->update($id, [
            'nombre_marca' => $nombre
        ]);

        return redirect()->to('inventario/marcas')
            ->with('success', 'Marca actualizada correctamente.');
    }

    // Activar o desactivar marca
    public function cambiarEstado($id)
    {
        $marca = $this->marcaModel->find($id);

        if (!$marca) {
            return redirect()->to('inventario/marcas')
                ->with('error', 'La marca solicitada no existe.');
        }

        $nuevoEstado = ((int) $marca['estado'] === 1) ? 0 : 1;

        $this->marcaModel->update($id, [
            'estado' => $nuevoEstado
        ]);

        return redirect()->to('inventario/marcas')
            ->with('success', 'Estado de la marca actualizado.');
    }
}
