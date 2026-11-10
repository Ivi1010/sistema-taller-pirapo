<?php

namespace App\Controllers;

use App\Models\VentaModel;
use App\Models\DetalleVentaModel;
use App\Models\PersonaModel;
use App\Models\ProductoModel;
use App\Models\PresentacionProductoModel;
use App\Models\MovimientoInventarioModel;
use CodeIgniter\Controller;

class VentaController extends Controller
{
    protected $ventaModel;
    protected $detalleVentaModel;
    protected $personaModel;
    protected $productoModel;
    protected $presentacionModel;
    protected $movimientoModel;

    public function __construct()
    {
        $this->ventaModel = new VentaModel();
        $this->detalleVentaModel = new DetalleVentaModel();
        $this->personaModel = new PersonaModel();
        $this->productoModel = new ProductoModel();
        $this->presentacionModel = new PresentacionProductoModel();
        $this->movimientoModel = new MovimientoInventarioModel();
    }

    // Listado de ventas
    public function index()
    {
        $ventas = $this->ventaModel
            ->select('venta.*, persona.nombre, persona.apellido, persona.cedula')
            ->join('persona', 'persona.id_persona = venta.id_persona')
            ->orderBy('venta.fecha_venta', 'DESC')
            ->findAll();

        return view('inventario/ventas/index', [
            'titulo' => 'Ventas',
            'ventas' => $ventas
        ]);
    }

    // Formulario para registrar una venta
    public function crear()
    {
        $personas = $this->personaModel
            ->orderBy('nombre', 'ASC')
            ->findAll();

        $productos = $this->productoModel
            ->select('producto.*, categoria_producto.nombre_categoria')
            ->join(
                'categoria_producto',
                'categoria_producto.id_categoria = producto.id_categoria'
            )
            ->orderBy('producto.nombre_producto', 'ASC')
            ->findAll();

        $presentaciones = $this->presentacionModel->findAll();

        $db = \Config\Database::connect();

        $movimientos = $db->table('movimiento_inventario')
            ->select('id_producto, tipo_movimiento, SUM(cantidad) AS total')
            ->groupBy(['id_producto', 'tipo_movimiento'])
            ->get()
            ->getResultArray();

        $stock = [];

        foreach ($movimientos as $movimiento) {
            $id = $movimiento['id_producto'];

            if (!isset($stock[$id])) {
                $stock[$id] = 0;
            }

            if (strtolower($movimiento['tipo_movimiento']) === 'entrada') {
                $stock[$id] += (float) $movimiento['total'];
            } elseif (strtolower($movimiento['tipo_movimiento']) === 'salida') {
                $stock[$id] -= (float) $movimiento['total'];
            }
        }

        return view('inventario/ventas/crear', [
            'titulo' => 'Registrar venta',
            'personas' => $personas,
            'productos' => $productos,
            'presentaciones' => $presentaciones,
            'stock' => $stock
        ]);
    }

    // Guardar una venta
    public function guardar()
    {
        $db = \Config\Database::connect();

        $idPersona = $this->request->getPost('id_persona');
        $fecha = $this->request->getPost('fecha_venta');
        $estadoPago = $this->request->getPost('estado_pago');

        $productos = $this->request->getPost('id_producto');
        $presentaciones = $this->request->getPost('id_presentacion');
        $cantidades = $this->request->getPost('cantidad');

        if (
            empty($idPersona) ||
            empty($fecha) ||
            !in_array($estadoPago, ['Pagado', 'Pendiente'], true) ||
            !is_array($productos) ||
            !is_array($presentaciones) ||
            !is_array($cantidades) ||
            count($productos) === 0 ||
            count($productos) !== count($presentaciones) ||
            count($productos) !== count($cantidades)
        ) {
            return redirect()->back()->withInput()
                ->with('error', 'Completá correctamente los datos de la venta.');
        }

        if (!$this->personaModel->find($idPersona)) {
            return redirect()->back()->withInput()
                ->with('error', 'La persona seleccionada no existe.');
        }

        $db->transBegin();

        try {
            $detalles = [];
            $totalVenta = 0;

            foreach ($productos as $i => $idProducto) {
                $idPresentacion = $presentaciones[$i];
                $cantidad = (float) $cantidades[$i];

                if (
                    !is_numeric($cantidades[$i]) ||
                    $cantidad <= 0 ||
                    !ctype_digit((string) $idProducto) ||
                    !ctype_digit((string) $idPresentacion)
                ) {
                    throw new \Exception('Hay productos con datos inválidos.');
                }

                $producto = $this->productoModel->find($idProducto);

                $presentacion = $this->presentacionModel
                    ->where('id_presentacion', $idPresentacion)
                    ->where('id_producto', $idProducto)
                    ->first();

                if (!$producto || !$presentacion) {
                    throw new \Exception('Uno de los productos o presentaciones no existe.');
                }

                $factor = (float) $presentacion['factor_conversion'];
                $precio = (float) $presentacion['precio_venta'];

                if ($factor <= 0 || $precio < 0) {
                    throw new \Exception('La presentación tiene datos de precio o conversión inválidos.');
                }

                $cantidadBase = $cantidad * $factor;

                $movimientos = $db->table('movimiento_inventario')
                    ->select('tipo_movimiento, SUM(cantidad) AS total')
                    ->where('id_producto', $idProducto)
                    ->groupBy('tipo_movimiento')
                    ->get()
                    ->getResultArray();

                $stockActual = 0;

                foreach ($movimientos as $movimiento) {
                    if (strtolower($movimiento['tipo_movimiento']) === 'entrada') {
                        $stockActual += (float) $movimiento['total'];
                    } elseif (strtolower($movimiento['tipo_movimiento']) === 'salida') {
                        $stockActual -= (float) $movimiento['total'];
                    }
                }

                if ($cantidadBase > $stockActual) {
                    throw new \Exception(
                        'Stock insuficiente para el producto: ' .
                        $producto['nombre_producto']
                    );
                }

                $subtotal = round($cantidad * $precio, 2);
                $totalVenta += $subtotal;

                $detalles[] = [
                    'id_producto' => $idProducto,
                    'id_presentacion' => $idPresentacion,
                    'cantidad' => $cantidad,
                    'precio' => $precio,
                    'cantidad_base' => $cantidadBase
                ];
            }

            $this->ventaModel->insert([
                'id_persona' => $idPersona,
                'fecha_venta' => $fecha,
                'total' => $totalVenta,
                'estado_pago' => $estadoPago
            ]);

            $idVenta = $this->ventaModel->getInsertID();

            foreach ($detalles as $detalle) {
                $this->detalleVentaModel->insert([
                    'id_venta' => $idVenta,
                    'id_producto' => $detalle['id_producto'],
                    'id_presentacion' => $detalle['id_presentacion'],
                    'cantidad' => $detalle['cantidad'],
                    'precio' => $detalle['precio']
                ]);

                $idDetalle = $this->detalleVentaModel->getInsertID();

                $this->movimientoModel->insert([
                    'id_producto' => $detalle['id_producto'],
                    'id_detalle_compra' => null,
                    'id_detalle_venta' => $idDetalle,
                    'tipo_movimiento' => 'Salida',
                    'cantidad' => $detalle['cantidad_base'],
                    'fecha' => $fecha
                ]);
            }

            // Si la venta es a crédito, generar la cuenta por cobrar.
            if ($estadoPago === 'Pendiente') {
                $db->table('cuenta_cobrar')->insert([
                    'id_venta' => $idVenta,
                    'fecha_generacion' => $fecha,
                    'monto_total' => $totalVenta,
                    'saldo_pendiente' => $totalVenta,
                    'estado' => 'Pendiente'
                ]);
            }

            if ($db->transStatus() === false) {
                throw new \Exception('No se pudo guardar la venta.');
            }

            $db->transCommit();

            return redirect()->to(base_url('inventario/ventas'))
                ->with('mensaje', 'La venta se registró correctamente.');

        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->back()->withInput()
                ->with('error', $e->getMessage());
        }
    }

    // Ver detalle de una venta
   public function ver($id)
{
    $venta = $this->ventaModel
        ->select('venta.*, persona.nombre, persona.apellido, persona.cedula')
        ->join('persona', 'persona.id_persona = venta.id_persona')
        ->find($id);

    if (!$venta) {
        return redirect()->to(base_url('inventario/ventas'))
            ->with('error', 'La venta solicitada no existe.');
    }

    $detalles = $this->detalleVentaModel
        ->select('detalle_venta.*, producto.nombre_producto, presentacion_producto.nombre_presentacion')
        ->join('producto', 'producto.id_producto = detalle_venta.id_producto')
        ->join(
            'presentacion_producto',
            'presentacion_producto.id_presentacion = detalle_venta.id_presentacion',
            'left'
        )
        ->where('detalle_venta.id_venta', $id)
        ->findAll();

    return view('inventario/ventas/ver', [
        'titulo' => 'Detalle de venta',
        'venta' => $venta,
        'detalles' => $detalles
    ]);
}
}
