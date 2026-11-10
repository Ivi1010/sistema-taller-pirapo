<?php

namespace App\Controllers;

use App\Models\MovimientoInventarioModel;
use App\Models\ProductoModel;

class MovimientoInventarioController extends BaseController
{
    protected $movimientoModel;
    protected $productoModel;

    public function __construct()
    {
        $this->movimientoModel = new MovimientoInventarioModel();
        $this->productoModel = new ProductoModel();
    }

    /**
     * Lista de movimientos
     */
    public function index()
    {
        $movimientos = $this->movimientoModel
            ->select('
                movimiento_inventario.*,
                producto.nombre_producto,
                unidad_medida.nombre_unidad,
                unidad_medida.abreviatura
            ')
            ->join(
                'producto',
                'producto.id_producto = movimiento_inventario.id_producto'
            )
            ->join(
                'unidad_medida',
                'unidad_medida.id_unidad = producto.id_unidad_base'
            )
            ->orderBy('fecha', 'DESC')
            ->orderBy('id_movimiento', 'DESC')
            ->findAll();

        return view('inventario/movimientos/index', [
            'titulo' => 'Movimientos de inventario',
            'movimientos' => $movimientos
        ]);
    }

    /**
     * Formulario para registrar una entrada
     */
    public function crearEntrada()
    {
        $productos = $this->productoModel
            ->select('
                producto.id_producto,
                producto.nombre_producto,
                unidad_medida.nombre_unidad,
                unidad_medida.abreviatura
            ')
            ->join(
                'unidad_medida',
                'unidad_medida.id_unidad = producto.id_unidad_base'
            )
            ->orderBy('producto.nombre_producto', 'ASC')
            ->findAll();

        return view('inventario/movimientos/entrada', [
            'titulo' => 'Registrar entrada de inventario',
            'productos' => $productos
        ]);
    }

    /**
     * Guarda una entrada de inventario
     */
    public function guardarEntrada()
    {
        $idProducto = $this->request->getPost('id_producto');
        $cantidad = $this->request->getPost('cantidad');
        $fecha = $this->request->getPost('fecha');

        if (empty($idProducto)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Debe seleccionar un producto.');
        }

        if (!is_numeric($cantidad) || (float) $cantidad <= 0) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'La cantidad debe ser mayor que cero.');
        }

        if (empty($fecha)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Debe indicar la fecha.');
        }

        $producto = $this->productoModel->find($idProducto);

        if (!$producto) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'El producto seleccionado no existe.');
        }

        $guardado = $this->movimientoModel->insert([
            'id_producto' => $idProducto,
            'id_detalle_compra' => null,
            'id_detalle_venta' => null,
            'tipo_movimiento' => 'Entrada',
            'cantidad' => (float) $cantidad,
            'fecha' => $fecha
        ]);

        if (!$guardado) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'No se pudo registrar la entrada.');
        }

        return redirect()
            ->to('/inventario/movimientos')
            ->with(
                'success',
                'Entrada de inventario registrada correctamente.'
            );
    }
}