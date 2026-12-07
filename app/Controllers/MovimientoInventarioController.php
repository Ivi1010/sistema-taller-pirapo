<?php

namespace App\Controllers;

use App\Libraries\InventarioService;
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
     * Lista de movimientos (con la variante de cada uno)
     */
    public function index()
    {
        $movimientos = $this->movimientoModel
            ->select('
                movimiento_inventario.*,
                producto.nombre_producto,
                unidad_medida.nombre_unidad,
                unidad_medida.abreviatura,
                producto_variante.codigo_variante,
                marca.nombre_marca,
                color.nombre_color
            ')
            ->join(
                'producto',
                'producto.id_producto = movimiento_inventario.id_producto'
            )
            ->join(
                'unidad_medida',
                'unidad_medida.id_unidad = producto.id_unidad_base'
            )
            ->join(
                'producto_variante',
                'producto_variante.id_variante = movimiento_inventario.id_variante',
                'left'
            )
            ->join(
                'marca',
                'marca.id_marca = producto_variante.id_marca',
                'left'
            )
            ->join(
                'color',
                'color.id_color = producto_variante.id_color',
                'left'
            )
            ->orderBy('movimiento_inventario.fecha', 'DESC')
            ->orderBy('movimiento_inventario.id_movimiento', 'DESC')
            ->findAll();

        return view('inventario/movimientos/index', [
            'titulo' => 'Movimientos de inventario',
            'movimientos' => $movimientos
        ]);
    }

    /**
     * Formulario para registrar una entrada manual (ej.: stock inicial)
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

        // Variantes activas de cada producto: [id_producto => [{id, texto}]]
        $servicio = new InventarioService();
        $variantesPorProducto = [];

        foreach ($servicio->variantesPorProducto() as $idProducto => $variantes) {
            foreach ($variantes as $variante) {
                $variantesPorProducto[$idProducto][] = [
                    'id' => (int) $variante['id_variante'],
                    'texto' => $variante['etiqueta']
                ];
            }
        }

        return view('inventario/movimientos/entrada', [
            'titulo' => 'Registrar entrada de inventario',
            'productos' => $productos,
            'variantesPorProducto' => $variantesPorProducto
        ]);
    }

    /**
     * Guarda una entrada de inventario (siempre asociada a una variante)
     */
    public function guardarEntrada()
    {
        $idProducto = $this->request->getPost('id_producto');
        $idVariante = $this->request->getPost('id_variante');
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

        if (empty($fecha) || !\DateTime::createFromFormat('Y-m-d', $fecha)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Debe indicar una fecha válida.');
        }

        $producto = $this->productoModel->find($idProducto);

        if (!$producto) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'El producto seleccionado no existe.');
        }

        // Variantes activas del producto.
        $servicio = new InventarioService();
        $variantes = $servicio->variantesPorProducto()[(int) $idProducto] ?? [];

        if (empty($variantes)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'El producto no tiene variantes activas. Editalo para agregar una.');
        }

        // Si el producto tiene una sola variante, se usa esa automáticamente.
        if (empty($idVariante) && count($variantes) === 1) {
            $idVariante = $variantes[0]['id_variante'];
        }

        if (empty($idVariante)) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Debe seleccionar la variante.');
        }

        $idVarianteValida = false;

        foreach ($variantes as $variante) {
            if ((int) $variante['id_variante'] === (int) $idVariante) {
                $idVarianteValida = true;
            }
        }

        if (!$idVarianteValida) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'La variante seleccionada no pertenece al producto.');
        }

        $db = \Config\Database::connect();

        $guardado = $db->table('movimiento_inventario')->insert([
            'id_producto' => $idProducto,
            'id_variante' => (int) $idVariante,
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