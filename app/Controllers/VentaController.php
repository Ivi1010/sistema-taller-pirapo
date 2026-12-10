<?php

namespace App\Controllers;

use App\Libraries\InventarioService;
use App\Models\DetalleVentaModel;
use App\Models\PersonaModel;
use App\Models\PresentacionProductoModel;
use App\Models\ProductoModel;
use App\Models\VentaModel;

/**
 * Controlador del módulo de ventas de inventario.
 *
 * Gestiona el listado de ventas, el registro de nuevas ventas con control
 * de stock por variante en unidad base, la generación automática de cuentas
 * por cobrar para ventas a crédito y la consulta del detalle de cada venta.
 */
class VentaController extends BaseController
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
     * Determina el estado real de cobro de una venta: si posee cuenta por cobrar,
     * se calcula según su saldo pendiente; si no, utiliza `venta.estado_pago`.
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

    /**
     * Lista todas las ventas realizadas junto con su cliente y estado de cobro.
     */
    public function index()
    {
        $ventas = $this->ventaModel
            ->select("
                venta.*,
                CASE
                    WHEN persona.tipo_persona = 'Juridica' THEN persona.razon_social
                    ELSE CONCAT_WS(' ', persona.nombre, persona.apellido)
                END AS nombre_cliente,
                persona.nombre,
                persona.apellido,
                persona.cedula,
                persona.ruc,
                persona.tipo_persona,
                cuenta_cobrar.id_cuenta_cobrar,
                cuenta_cobrar.monto_total,
                cuenta_cobrar.saldo_pendiente
            ", false)
            ->join('persona', 'persona.id_persona = venta.id_persona')
            ->join('cuenta_cobrar', 'cuenta_cobrar.id_venta = venta.id_venta', 'left')
            ->orderBy('venta.fecha_venta', 'DESC')
            ->orderBy('venta.id_venta', 'DESC')
            ->findAll();

        foreach ($ventas as &$venta) {
            $venta['estado_pago'] = $this->estadoCobro($venta);
        }

        unset($venta);

        return view('inventario/ventas/index', [
            'titulo' => 'Ventas',
            'ventas' => $ventas,
        ]);
    }

    /**
     * Muestra el formulario para registrar una venta con las presentaciones activas
     * y el stock disponible por variante.
     */
    public function crear()
    {
        $personas = $this->personaModel
            ->orderBy('nombre', 'ASC')
            ->orderBy('razon_social', 'ASC')
            ->findAll();

        $productos = $this->productoModel
            ->select('
                producto.*,
                categoria_producto.nombre_categoria,
                unidad_medida.nombre_unidad,
                unidad_medida.abreviatura
            ')
            ->join('categoria_producto', 'categoria_producto.id_categoria = producto.id_categoria')
            ->join('unidad_medida', 'unidad_medida.id_unidad = producto.id_unidad_base', 'left')
            ->orderBy('producto.nombre_producto', 'ASC')
            ->findAll();

        $servicio = new InventarioService();
        $stockPorVariante = $servicio->stockPorVariante();

        $presentaciones = [];

        foreach ($servicio->presentaciones() as $presentacion) {
            $presentacion['stock'] = $stockPorVariante[$presentacion['id_variante']] ?? 0;
            $presentaciones[] = $presentacion;
        }

        $db = \Config\Database::connect();
        $reglasDescuento = $db->table('regla_descuento')
            ->select('id_regla, id_categoria, cantidad_minima_cm, porcentaje')
            ->where('estado', 1)
            ->orderBy('id_categoria', 'ASC')
            ->orderBy('cantidad_minima_cm', 'DESC')
            ->get()
            ->getResultArray();

        return view('inventario/ventas/crear', [
            'titulo'          => 'Registrar venta',
            'personas'        => $personas,
            'productos'       => $productos,
            'presentaciones'  => $presentaciones,
            'reglasDescuento' => $reglasDescuento,
        ]);
    }

    /**
     * Valida los datos de la venta, verifica existencias consolidadas por variante
     * y registra venta, detalles, salidas de inventario y cuenta por cobrar (si aplica).
     */
    public function guardar()
    {
        $db = \Config\Database::connect();

        $idPersona = $this->request->getPost('id_persona');
        $fecha = trim((string) $this->request->getPost('fecha_venta'));
        $estadoPago = $this->request->getPost('estado_pago');

        $productos = $this->request->getPost('id_producto');
        $presentaciones = $this->request->getPost('id_presentacion');
        $cantidades = $this->request->getPost('cantidad');

        if (
            empty($idPersona) ||
            !ctype_digit((string) $idPersona) ||
            !fecha_valida_ymd($fecha) ||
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

        if (!$this->personaModel->find((int) $idPersona)) {
            return redirect()->back()->withInput()
                ->with('error', 'La persona seleccionada no existe.');
        }

        $servicio = new InventarioService();
        $db->transBegin();

        try {
            // Reglas de descuento activas por categoría (mayor umbral primero)
            $reglasFilas = $db->table('regla_descuento')
                ->where('estado', 1)
                ->orderBy('cantidad_minima_cm', 'DESC')
                ->get()
                ->getResultArray();

            $reglasPorCategoria = [];
            foreach ($reglasFilas as $regla) {
                $reglasPorCategoria[(int) $regla['id_categoria']][] = $regla;
            }

            $detalles = [];
            $totalVenta = 0.0;
            $consumo = [];
            $cmPorCategoria = [];
            $nombresVariantes = [];

            foreach ($productos as $i => $idProducto) {
                $idPresentacion = $presentaciones[$i] ?? '';
                $cantidadParsed = parsear_numero_decimal($cantidades[$i] ?? null);

                if (
                    $cantidadParsed === null ||
                    $cantidadParsed <= 0 ||
                    !ctype_digit((string) $idProducto) ||
                    !ctype_digit((string) $idPresentacion)
                ) {
                    throw new \Exception('Hay productos con datos inválidos.');
                }

                $cantidad = (float) $cantidadParsed;
                $producto = $this->productoModel
                    ->select('producto.*, unidad_medida.abreviatura')
                    ->join('unidad_medida', 'unidad_medida.id_unidad = producto.id_unidad_base', 'left')
                    ->find((int) $idProducto);

                $presentacion = $this->presentacionModel
                    ->where('id_presentacion', (int) $idPresentacion)
                    ->where('id_producto', (int) $idProducto)
                    ->first();

                if (!$producto || !$presentacion) {
                    throw new \Exception('Uno de los productos o presentaciones no existe.');
                }

                $factor = (float) $presentacion['factor_conversion'];
                $precio = (float) $presentacion['precio_venta'];

                if ($factor <= 0 || $precio < 0) {
                    throw new \Exception('La presentación tiene datos de precio o conversión inválidos.');
                }

                // Resolver variante directamente desde la presentación registrada en BD
                $idVariante = $servicio->resolverVariante($presentacion);

                if ($idVariante === null) {
                    throw new \Exception(
                        'La presentación "' . $presentacion['nombre_presentacion'] .
                        '" de ' . $producto['nombre_producto'] .
                        ' no tiene una variante activa asignada. Editá el producto para asignarla.'
                    );
                }

                $cantidadBase = round($cantidad * $factor, 2);

                $consumo[$idVariante] = ($consumo[$idVariante] ?? 0.0) + $cantidadBase;
                $nombresVariantes[$idVariante] = $producto['nombre_producto'];

                // Acumular centímetros vendidos por categoría para evaluar reglas de descuento
                $idCategoria = (int) ($producto['id_categoria'] ?? 0);
                $abrev = strtolower((string) ($producto['abreviatura'] ?? ''));
                if ($abrev === 'cm') {
                    $cmPorCategoria[$idCategoria] = ($cmPorCategoria[$idCategoria] ?? 0.0) + $cantidadBase;
                } elseif ($abrev === 'm') {
                    $cmPorCategoria[$idCategoria] = ($cmPorCategoria[$idCategoria] ?? 0.0) + ($cantidadBase * 100.0);
                }

                $detalles[] = [
                    'id_producto'     => (int) $idProducto,
                    'id_categoria'    => $idCategoria,
                    'id_variante'     => $idVariante,
                    'id_presentacion' => (int) $idPresentacion,
                    'cantidad'        => $cantidad,
                    'precio'          => $precio,
                    'cantidad_base'   => $cantidadBase,
                ];
            }

            // Determinar el porcentaje de descuento aplicable a cada categoría
            $descuentoPorCategoria = [];
            foreach ($cmPorCategoria as $idCat => $totalCm) {
                $descuentoPorCategoria[$idCat] = 0.0;
                foreach ($reglasPorCategoria[$idCat] ?? [] as $regla) {
                    if ($totalCm >= (float) $regla['cantidad_minima_cm']) {
                        $descuentoPorCategoria[$idCat] = (float) $regla['porcentaje'];
                        break;
                    }
                }
            }

            foreach ($detalles as &$detalle) {
                $bruto = round($detalle['cantidad'] * $detalle['precio'], 2);
                $porcentaje = $descuentoPorCategoria[$detalle['id_categoria']] ?? 0.0;
                $montoDesc = $porcentaje > 0 ? round($bruto * ($porcentaje / 100.0), 2) : 0.0;
                $detalle['porcentaje_descuento'] = $porcentaje;
                $detalle['monto_descuento'] = $montoDesc;
                $totalVenta += ($bruto - $montoDesc);
            }
            unset($detalle);

            // Verificar stock suficiente por variante considerando todas las líneas juntas
            foreach ($consumo as $idVariante => $necesario) {
                $disponible = $servicio->stockDeVariante((int) $idVariante);

                if ($necesario > $disponible + 0.0001) {
                    throw new \Exception(
                        'Stock insuficiente para el producto: ' .
                        $nombresVariantes[$idVariante]
                    );
                }
            }

            $totalVenta = round($totalVenta, 2);

            $idVenta = $this->ventaModel->insert([
                'id_persona'  => (int) $idPersona,
                'fecha_venta' => $fecha,
                'total'       => $totalVenta,
                'estado_pago' => $estadoPago,
            ], true);

            if (!$idVenta) {
                throw new \Exception('No se pudo registrar la venta.');
            }

            foreach ($detalles as $detalle) {
                if (!$db->table('detalle_venta')->insert([
                    'id_venta'             => $idVenta,
                    'id_producto'          => $detalle['id_producto'],
                    'id_variante'          => $detalle['id_variante'],
                    'id_presentacion'      => $detalle['id_presentacion'],
                    'cantidad'             => $detalle['cantidad'],
                    'precio'               => $detalle['precio'],
                    'porcentaje_descuento' => $detalle['porcentaje_descuento'],
                    'monto_descuento'      => $detalle['monto_descuento'],
                    'cantidad_base'        => $detalle['cantidad_base'],
                ])) {
                    throw new \Exception('No se pudo registrar uno de los productos vendidos.');
                }

                $idDetalle = $db->insertID();

                if (!$db->table('movimiento_inventario')->insert([
                    'id_producto'       => $detalle['id_producto'],
                    'id_variante'       => $detalle['id_variante'],
                    'id_detalle_compra' => null,
                    'id_detalle_venta'  => $idDetalle,
                    'tipo_movimiento'   => 'Salida',
                    'cantidad'          => $detalle['cantidad_base'],
                    'fecha'             => $fecha,
                ])) {
                    throw new \Exception('No se pudo registrar la salida del inventario.');
                }
            }

            // Si la venta queda pendiente (crédito), crear la cuenta por cobrar
            if ($estadoPago === 'Pendiente') {
                if (!$db->table('cuenta_cobrar')->insert([
                    'id_venta'         => $idVenta,
                    'fecha_generacion' => $fecha,
                    'monto_total'      => $totalVenta,
                    'saldo_pendiente'  => $totalVenta,
                    'estado'           => 'Pendiente',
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

    /**
     * Muestra el detalle completo de una venta, su estado de cobro y sus líneas.
     */
    public function ver($id)
    {
        $venta = $this->ventaModel
            ->select("
                venta.*,
                CASE
                    WHEN persona.tipo_persona = 'Juridica' THEN persona.razon_social
                    ELSE CONCAT_WS(' ', persona.nombre, persona.apellido)
                END AS nombre_cliente,
                persona.nombre,
                persona.apellido,
                persona.cedula,
                persona.ruc,
                persona.tipo_persona,
                cuenta_cobrar.monto_total,
                cuenta_cobrar.saldo_pendiente
            ", false)
            ->join('persona', 'persona.id_persona = venta.id_persona')
            ->join('cuenta_cobrar', 'cuenta_cobrar.id_venta = venta.id_venta', 'left')
            ->find((int) $id);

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
            ->join('presentacion_producto', 'presentacion_producto.id_presentacion = detalle_venta.id_presentacion', 'left')
            ->join('producto_variante', 'producto_variante.id_variante = detalle_venta.id_variante', 'left')
            ->join('marca', 'marca.id_marca = producto_variante.id_marca', 'left')
            ->join('color', 'color.id_color = producto_variante.id_color', 'left')
            ->where('detalle_venta.id_venta', (int) $id)
            ->findAll();

        return view('inventario/ventas/ver', [
            'titulo'   => 'Detalle de venta',
            'venta'    => $venta,
            'detalles' => $detalles,
        ]);
    }
}
