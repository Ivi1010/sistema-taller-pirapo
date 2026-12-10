<?php

namespace App\Controllers;

use App\Libraries\InventarioService;
use App\Models\MovimientoInventarioModel;
use App\Models\ProductoModel;

/**
 * Controlador de movimientos de inventario.
 *
 * Muestra el historial de entradas y salidas en la unidad de control de cada
 * producto y permite registrar entradas manuales (por ejemplo, stock inicial).
 */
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
     * Lista todos los movimientos de inventario con su producto, variante y unidad.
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
            'titulo'      => 'Movimientos de inventario',
            'movimientos' => $movimientos,
        ]);
    }

    /**
     * Muestra el formulario para registrar una entrada manual de stock.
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
                    'id'    => (int) $variante['id_variante'],
                    'texto' => $variante['etiqueta'],
                ];
            }
        }

        return view('inventario/movimientos/entrada', [
            'titulo'               => 'Registrar entrada de inventario',
            'productos'            => $productos,
            'variantesPorProducto' => $variantesPorProducto,
        ]);
    }

    /**
     * Valida y guarda una entrada manual de inventario asociada a una variante activa.
     */
    public function guardarEntrada()
    {
        $idProducto = $this->request->getPost('id_producto');
        $idVariante = $this->request->getPost('id_variante');
        $cantidad = parsear_numero_decimal($this->request->getPost('cantidad'));
        $fecha = trim((string) $this->request->getPost('fecha'));

        if (empty($idProducto) || !ctype_digit((string) $idProducto)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Debés seleccionar un producto válido.');
        }

        if ($cantidad === null || $cantidad <= 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'La cantidad debe ser mayor que cero.');
        }

        if (!fecha_valida_ymd($fecha)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Debés indicar una fecha válida.');
        }

        $producto = $this->productoModel->find((int) $idProducto);

        if (!$producto) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El producto seleccionado no existe.');
        }

        $servicio = new InventarioService();
        $variantes = $servicio->variantesPorProducto()[(int) $idProducto] ?? [];

        if (empty($variantes)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El producto no tiene variantes activas. Editá el producto para agregar una.');
        }

        // Si el producto tiene una sola variante activa, se asigna automáticamente
        if (empty($idVariante) && count($variantes) === 1) {
            $idVariante = $variantes[0]['id_variante'];
        }

        if (empty($idVariante) || !ctype_digit((string) $idVariante)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Debés seleccionar la variante correspondiente.');
        }

        $idVarianteValida = false;

        foreach ($variantes as $variante) {
            if ((int) $variante['id_variante'] === (int) $idVariante) {
                $idVarianteValida = true;
                break;
            }
        }

        if (!$idVarianteValida) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'La variante seleccionada no pertenece al producto.');
        }

        $db = \Config\Database::connect();
        $guardado = $db->table('movimiento_inventario')->insert([
            'id_producto'       => (int) $idProducto,
            'id_variante'       => (int) $idVariante,
            'id_detalle_compra' => null,
            'id_detalle_venta'  => null,
            'tipo_movimiento'   => 'Entrada',
            'cantidad'          => round($cantidad, 2),
            'fecha'             => $fecha,
        ]);

        if (!$guardado) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'No se pudo registrar la entrada.');
        }

        return redirect()->to('/inventario/movimientos')
            ->with('success', 'Entrada de inventario registrada correctamente.');
    }
}
