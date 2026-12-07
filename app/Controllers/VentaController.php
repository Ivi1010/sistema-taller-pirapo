<?php

namespace App\Controllers;

use App\Libraries\InventarioService;
use App\Models\VentaModel;
use App\Models\DetalleVentaModel;
use App\Models\PersonaModel;
use App\Models\ProductoModel;
use App\Models\PresentacionProductoModel;
use CodeIgniter\Controller;

class VentaController extends Controller
{
    protected $ventaModel;
    protected $detalleVentaModel;
    protected $personaModel;
    protected $productoModel;
    protected $presentacionModel;

    public function __construct()
    {
        $this->ventaModel = new VentaModel();
        $this->detalleVentaModel = new DetalleVentaModel();
        $this->personaModel = new PersonaModel();
        $this->productoModel = new ProductoModel();
        $this->presentacionModel = new PresentacionProductoModel();
    }

    /**
     * Estado de cobro real de una venta: si tiene cuenta por cobrar, se
     * calcula con su saldo (así no depende de que venta.estado_pago esté al día).
     */
    private function estadoCobro(array $fila): string
    {
        if (!isset($fila['saldo_pendiente']) || $fila['saldo_pendiente'] === null) {
            return $fila['estado_pago'] ?? 'Pendiente';
        }

        $saldo = (float) $fila['saldo_pendiente'];
        $montoTotal = (float) ($fila['monto_total'] ?? $fila['total'] ?? 0);

        if ($saldo <= 0) {
            return 'Pagado';
        }

        return $saldo < $montoTotal ? 'Parcial' : 'Pendiente';
    }

    // =====================================================
    // LISTADO DE VENTAS
    // =====================================================

    public function index()
    {
        $ventas = $this->ventaModel
            ->select('
                venta.*,
                persona.nombre,
                persona.apellido,
                persona.cedula,
                cuenta_cobrar.id_cuenta_cobrar,
                cuenta_cobrar.monto_total,
                cuenta_cobrar.saldo_pendiente
            ')
            ->join('persona', 'persona.id_persona = venta.id_persona')
            ->join(
                'cuenta_cobrar',
                'cuenta_cobrar.id_venta = venta.id_venta',
                'left'
            )
            ->orderBy('venta.fecha_venta', 'DESC')
            ->orderBy('venta.id_venta', 'DESC')
            ->findAll();

        foreach ($ventas as &$venta) {
            $venta['estado_pago'] = $this->estadoCobro($venta);
        }

        unset($venta);

        return view('inventario/ventas/index', [
            'titulo' => 'Ventas',
            'ventas' => $ventas
        ]);
    }

    // =====================================================
    // FORMULARIO PARA REGISTRAR UNA VENTA
    // =====================================================

    public function crear()
    {
        $personas = $this->personaModel
            ->orderBy('nombre', 'ASC')
            ->findAll();

        $productos = $this->productoModel
            ->select('
                producto.*,
                categoria_producto.nombre_categoria,
                unidad_medida.nombre_unidad,
                unidad_medida.abreviatura
            ')
            ->join(
                'categoria_producto',
                'categoria_producto.id_categoria = producto.id_categoria'
            )
            ->join(
                'unidad_medida',
                'unidad_medida.id_unidad = producto.id_unidad_base',
                'left'
            )
            ->orderBy('producto.nombre_producto', 'ASC')
            ->findAll();

        // Presentaciones con su variante y el stock disponible de esa variante
        // (en la unidad de control del producto).
        $servicio = new InventarioService();
        $stockPorVariante = $servicio->stockPorVariante();

        $presentaciones = [];

        foreach ($servicio->presentaciones() as $presentacion) {
            $presentacion['stock'] = $stockPorVariante[$presentacion['id_variante']] ?? 0;
            $presentaciones[] = $presentacion;
        }

        return view('inventario/ventas/crear', [
            'titulo' => 'Registrar venta',
            'personas' => $personas,
            'productos' => $productos,
            'presentaciones' => $presentaciones
        ]);
    }

    // =====================================================
    // GUARDAR UNA VENTA
    // =====================================================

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
            !\DateTime::createFromFormat('Y-m-d', $fecha) ||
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

        $servicio = new InventarioService();

        $db->transBegin();

        try {
            $detalles = [];
            $totalVenta = 0;

            // Cantidad que se descontará de cada variante en toda la venta.
            $consumo = [];
            $nombresVariantes = [];

            foreach ($productos as $i => $idProducto) {
                $idPresentacion = $presentaciones[$i];

                if (
                    !is_numeric($cantidades[$i]) ||
                    (float) $cantidades[$i] <= 0 ||
                    !ctype_digit((string) $idProducto) ||
                    !ctype_digit((string) $idPresentacion)
                ) {
                    throw new \Exception('Hay productos con datos inválidos.');
                }

                $cantidad = (float) $cantidades[$i];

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

                // La variante se toma de la presentación (no del formulario).
                $idVariante = $servicio->resolverVariante($presentacion);

                if ($idVariante === null) {
                    throw new \Exception(
                        'La presentación "' . $presentacion['nombre_presentacion'] .
                        '" de ' . $producto['nombre_producto'] .
                        ' no tiene una variante activa asignada. Editá el producto para asignarla.'
                    );
                }

                $cantidadBase = $cantidad * $factor;

                $consumo[$idVariante] = ($consumo[$idVariante] ?? 0) + $cantidadBase;
                $nombresVariantes[$idVariante] = $producto['nombre_producto'];

                $totalVenta += round($cantidad * $precio, 2);

                $detalles[] = [
                    'id_producto' => $idProducto,
                    'id_variante' => $idVariante,
                    'id_presentacion' => $idPresentacion,
                    'cantidad' => $cantidad,
                    'precio' => $precio,
                    'cantidad_base' => $cantidadBase
                ];
            }

            // Controlar el stock de cada variante con el total de la venta.
            foreach ($consumo as $idVariante => $necesario) {
                $disponible = $servicio->stockDeVariante((int) $idVariante);

                if ($necesario > $disponible + 0.0001) {
                    throw new \Exception(
                        'Stock insuficiente para el producto: ' .
                        $nombresVariantes[$idVariante]
                    );
                }
            }

            $idVenta = $this->ventaModel->insert([
                'id_persona' => $idPersona,
                'fecha_venta' => $fecha,
                'total' => $totalVenta,
                'estado_pago' => $estadoPago
            ], true);

            if (!$idVenta) {
                throw new \Exception('No se pudo registrar la venta.');
            }

            foreach ($detalles as $detalle) {
                if (!$db->table('detalle_venta')->insert([
                    'id_venta' => $idVenta,
                    'id_producto' => $detalle['id_producto'],
                    'id_variante' => $detalle['id_variante'],
                    'id_presentacion' => $detalle['id_presentacion'],
                    'cantidad' => $detalle['cantidad'],
                    'precio' => $detalle['precio'],
                    'cantidad_base' => $detalle['cantidad_base']
                ])) {
                    throw new \Exception('No se pudo registrar uno de los productos vendidos.');
                }

                $idDetalle = $db->insertID();

                if (!$db->table('movimiento_inventario')->insert([
                    'id_producto' => $detalle['id_producto'],
                    'id_variante' => $detalle['id_variante'],
                    'id_detalle_compra' => null,
                    'id_detalle_venta' => $idDetalle,
                    'tipo_movimiento' => 'Salida',
                    'cantidad' => $detalle['cantidad_base'],
                    'fecha' => $fecha
                ])) {
                    throw new \Exception('No se pudo registrar la salida del inventario.');
                }
            }

            // Si la venta es a crédito, generar la cuenta por cobrar.
            if ($estadoPago === 'Pendiente') {
                if (!$db->table('cuenta_cobrar')->insert([
                    'id_venta' => $idVenta,
                    'fecha_generacion' => $fecha,
                    'monto_total' => $totalVenta,
                    'saldo_pendiente' => $totalVenta,
                    'estado' => 'Pendiente'
                ])) {
                    throw new \Exception('No se pudo generar la cuenta por cobrar.');
                }
            }

            if ($db->transStatus() === false) {
                throw new \Exception('No se pudo guardar la venta.');
            }

            $db->transCommit();

            return redirect()->to(base_url('ventas'))
                ->with('mensaje', 'La venta se registró correctamente.');

        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->back()->withInput()
                ->with('error', $e->getMessage());
        }
    }

    // =====================================================
    // VER DETALLE DE UNA VENTA
    // =====================================================

    public function ver($id)
    {
        $venta = $this->ventaModel
            ->select('
                venta.*,
                persona.nombre,
                persona.apellido,
                persona.cedula,
                cuenta_cobrar.monto_total,
                cuenta_cobrar.saldo_pendiente
            ')
            ->join('persona', 'persona.id_persona = venta.id_persona')
            ->join(
                'cuenta_cobrar',
                'cuenta_cobrar.id_venta = venta.id_venta',
                'left'
            )
            ->find($id);

        if (!$venta) {
            return redirect()->to(base_url('ventas'))
                ->with('error', 'La venta solicitada no existe.');
        }

        $venta['estado_pago'] = $this->estadoCobro($venta);

        $detalles = $this->detalleVentaModel
            ->select('
                detalle_venta.*,
                producto.nombre_producto,
                presentacion_producto.nombre_presentacion,
                producto_variante.codigo_variante,
                marca.nombre_marca,
                color.nombre_color
            ')
            ->join('producto', 'producto.id_producto = detalle_venta.id_producto')
            ->join(
                'presentacion_producto',
                'presentacion_producto.id_presentacion = detalle_venta.id_presentacion',
                'left'
            )
            ->join(
                'producto_variante',
                'producto_variante.id_variante = detalle_venta.id_variante',
                'left'
            )
            ->join('marca', 'marca.id_marca = producto_variante.id_marca', 'left')
            ->join('color', 'color.id_color = producto_variante.id_color', 'left')
            ->where('detalle_venta.id_venta', $id)
            ->findAll();

        return view('inventario/ventas/ver', [
            'titulo' => 'Detalle de venta',
            'venta' => $venta,
            'detalles' => $detalles
        ]);
    }
}