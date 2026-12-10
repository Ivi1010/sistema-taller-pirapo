<?php

namespace App\Controllers;

use App\Libraries\InventarioService;
use App\Models\CompraModel;
use App\Models\DetalleCompraModel;
use App\Models\PagoCompraModel;
use App\Models\PresentacionProductoModel;
use App\Models\ProductoModel;

/**
 * Controlador del módulo de compras a proveedores.
 *
 * Permite listar compras con su saldo pendiente, registrar nuevas compras
 * (sumando stock automáticamente al inventario en unidad base y registrando
 * un pago inicial opcional), ver su detalle y registrar pagos posteriores.
 */
class CompraController extends BaseController
{
    protected $compraModel;
    protected $detalleModel;
    protected $productoModel;
    protected $presentacionModel;
    protected $pagoCompraModel;

    public function __construct()
    {
        $this->compraModel = new CompraModel();
        $this->detalleModel = new DetalleCompraModel();
        $this->productoModel = new ProductoModel();
        $this->presentacionModel = new PresentacionProductoModel();
        $this->pagoCompraModel = new PagoCompraModel();
    }

    /**
     * Lista todas las compras ordenadas por fecha descendente junto con su estado de pago.
     */
    public function index()
    {
        $db = \Config\Database::connect();

        $compras = $db->table('compra c')
            ->select("
                c.*,
                CASE
                    WHEN p.tipo_persona = 'Juridica'
                        THEN p.razon_social
                    ELSE CONCAT_WS(' ', p.nombre, p.apellido)
                END AS proveedor,
                COALESCE(
                    (SELECT SUM(pc.monto_pagado)
                     FROM pago_compra pc
                     WHERE pc.id_compra = c.id_compra),
                    0
                ) AS monto_pagado,
                (
                    c.total - COALESCE(
                        (SELECT SUM(pc.monto_pagado)
                         FROM pago_compra pc
                         WHERE pc.id_compra = c.id_compra),
                        0
                    )
                ) AS saldo_pendiente,
                CASE
                    WHEN COALESCE(
                        (SELECT SUM(pc.monto_pagado)
                         FROM pago_compra pc
                         WHERE pc.id_compra = c.id_compra),
                        0
                    ) >= c.total THEN 'Pagada'
                    WHEN COALESCE(
                        (SELECT SUM(pc.monto_pagado)
                         FROM pago_compra pc
                         WHERE pc.id_compra = c.id_compra),
                        0
                    ) > 0 THEN 'Parcial'
                    ELSE 'Pendiente'
                END AS estado_pago
            ")
            ->join('persona p', 'p.id_persona = c.id_persona', 'left')
            ->orderBy('c.fecha_compra', 'DESC')
            ->orderBy('c.id_compra', 'DESC')
            ->get()
            ->getResultArray();

        return view('inventario/compras/index', [
            'titulo'  => 'Compras',
            'compras' => $compras,
        ]);
    }

    /**
     * Muestra el formulario para registrar una compra cargando proveedores y presentaciones activas.
     */
    public function crear()
    {
        $db = \Config\Database::connect();

        $proveedores = $db->table('persona')
            ->select('persona.*')
            ->join('persona_rol', 'persona_rol.id_persona = persona.id_persona')
            ->join('rol', 'rol.id_rol = persona_rol.id_rol')
            ->where('rol.nombre_rol', 'Proveedor')
            ->orderBy('persona.tipo_persona', 'ASC')
            ->orderBy('persona.nombre', 'ASC')
            ->orderBy('persona.razon_social', 'ASC')
            ->get()
            ->getResultArray();

        $productos = $this->productoModel
            ->select('
                producto.*,
                categoria_producto.nombre_categoria,
                unidad_medida.nombre_unidad,
                unidad_medida.abreviatura
            ')
            ->join('categoria_producto', 'categoria_producto.id_categoria = producto.id_categoria')
            ->join('unidad_medida', 'unidad_medida.id_unidad = producto.id_unidad_base')
            ->orderBy('producto.nombre_producto', 'ASC')
            ->findAll();

        $servicio = new InventarioService();
        $presentacionesPorProducto = [];

        foreach ($servicio->presentaciones() as $presentacion) {
            $presentacionesPorProducto[$presentacion['id_producto']][] = $presentacion;
        }

        return view('inventario/compras/crear', [
            'titulo'                    => 'Registrar compra',
            'proveedores'               => $proveedores,
            'productos'                 => $productos,
            'presentacionesPorProducto' => $presentacionesPorProducto,
        ]);
    }

    /**
     * Valida la compra (incluyendo precios y pago inicial en formato guaraníes),
     * registra cabecera, detalles, entradas de inventario y pago inicial de forma atómica.
     */
    public function guardar()
    {
        $fechaCompra = trim((string) $this->request->getPost('fecha_compra'));
        $idPersona = $this->request->getPost('id_persona');
        $montoPagadoRaw = $this->request->getPost('monto_pagado');

        $productos = $this->request->getPost('id_producto');
        $presentaciones = $this->request->getPost('id_presentacion');
        $cantidades = $this->request->getPost('cantidad');
        $precios = $this->request->getPost('precio');

        if (!fecha_valida_ymd($fechaCompra)) {
            return redirect()->back()->withInput()
                ->with('error', 'Debés seleccionar una fecha válida para la compra.');
        }

        if (empty($idPersona) || !ctype_digit((string) $idPersona)) {
            return redirect()->back()->withInput()
                ->with('error', 'Debés seleccionar un proveedor.');
        }

        $db = \Config\Database::connect();

        $proveedorValido = $db->table('persona_rol')
            ->join('rol', 'rol.id_rol = persona_rol.id_rol')
            ->where('persona_rol.id_persona', (int) $idPersona)
            ->where('rol.nombre_rol', 'Proveedor')
            ->countAllResults();

        if ($proveedorValido === 0) {
            return redirect()->back()->withInput()
                ->with('error', 'La persona seleccionada no está registrada como proveedor.');
        }

        if (
            !is_array($productos) ||
            !is_array($presentaciones) ||
            !is_array($cantidades) ||
            !is_array($precios) ||
            count($productos) === 0 ||
            count($productos) !== count($presentaciones) ||
            count($productos) !== count($cantidades) ||
            count($productos) !== count($precios)
        ) {
            return redirect()->back()->withInput()
                ->with('error', 'Debés agregar al menos un material a la compra y completar todos sus datos.');
        }

        $montoPagado = ($montoPagadoRaw === null || trim((string) $montoPagadoRaw) === '')
            ? 0.0
            : parsear_monto_gs($montoPagadoRaw);

        if ($montoPagado === null || $montoPagado < 0) {
            return redirect()->back()->withInput()
                ->with('error', 'El monto pagado debe ser un importe válido igual o mayor que cero.');
        }

        $montoPagado = round($montoPagado, 2);
        $servicio = new InventarioService();

        $db->transBegin();

        try {
            $totalCompra = 0.0;
            $detalles = [];

            foreach ($productos as $i => $idProducto) {
                $idPresentacion = $presentaciones[$i] ?? '';
                $cantidad = parsear_numero_decimal($cantidades[$i] ?? null);
                $precio = parsear_monto_gs($precios[$i] ?? null);

                if (empty($idProducto) || !ctype_digit((string) $idProducto)) {
                    throw new \Exception('Debés seleccionar un material en todas las filas.');
                }

                if (empty($idPresentacion) || !ctype_digit((string) $idPresentacion)) {
                    throw new \Exception('Debés seleccionar una presentación en todas las filas.');
                }

                if ($cantidad === null || $cantidad <= 0) {
                    throw new \Exception('La cantidad debe ser mayor que cero.');
                }

                if ($precio === null || $precio < 0) {
                    throw new \Exception('El precio de compra ingresado no es válido.');
                }

                $producto = $this->productoModel->find((int) $idProducto);

                if (!$producto) {
                    throw new \Exception('Uno de los materiales seleccionados no existe.');
                }

                $presentacion = $this->presentacionModel
                    ->where('id_presentacion', (int) $idPresentacion)
                    ->where('id_producto', (int) $idProducto)
                    ->first();

                if (!$presentacion) {
                    throw new \Exception('La presentación seleccionada no pertenece al material indicado.');
                }

                $factor = (float) $presentacion['factor_conversion'];

                if ($factor <= 0) {
                    throw new \Exception('La presentación seleccionada tiene un factor de conversión inválido.');
                }

                $idVariante = $servicio->resolverVariante($presentacion);

                if ($idVariante === null) {
                    throw new \Exception(
                        'La presentación "' . $presentacion['nombre_presentacion'] .
                        '" de ' . $producto['nombre_producto'] .
                        ' no tiene una variante activa asignada. Editá el producto para asignarla.'
                    );
                }

                $subtotalLinea = round($cantidad * $precio, 2);
                $totalCompra += $subtotalLinea;

                $detalles[] = [
                    'id_producto'     => (int) $idProducto,
                    'id_variante'     => $idVariante,
                    'id_presentacion' => (int) $idPresentacion,
                    'cantidad'        => $cantidad,
                    'precio'          => round($precio, 2),
                    'cantidad_base'   => round($cantidad * $factor, 2),
                ];
            }

            $totalCompra = round($totalCompra, 2);

            if ($montoPagado > $totalCompra) {
                throw new \Exception('El monto pagado no puede superar el total de la compra.');
            }

            $idCompra = $this->compraModel->insert([
                'id_persona'   => (int) $idPersona,
                'fecha_compra' => $fechaCompra,
                'total'        => $totalCompra,
            ], true);

            if (!$idCompra) {
                throw new \Exception('No se pudo registrar la compra.');
            }

            foreach ($detalles as $detalle) {
                if (!$db->table('detalle_compra')->insert([
                    'id_compra'       => $idCompra,
                    'id_producto'     => $detalle['id_producto'],
                    'id_variante'     => $detalle['id_variante'],
                    'id_presentacion' => $detalle['id_presentacion'],
                    'cantidad'        => $detalle['cantidad'],
                    'precio'          => $detalle['precio'],
                    'cantidad_base'   => $detalle['cantidad_base'],
                ])) {
                    throw new \Exception('No se pudo registrar uno de los materiales comprados.');
                }

                $idDetalle = $db->insertID();

                if (!$db->table('movimiento_inventario')->insert([
                    'id_producto'       => $detalle['id_producto'],
                    'id_variante'       => $detalle['id_variante'],
                    'id_detalle_compra' => $idDetalle,
                    'id_detalle_venta'  => null,
                    'tipo_movimiento'   => 'Entrada',
                    'cantidad'          => $detalle['cantidad_base'],
                    'fecha'             => $fechaCompra,
                ])) {
                    throw new \Exception('No se pudo registrar la entrada al inventario.');
                }
            }

            if ($montoPagado > 0) {
                $resultadoPago = $this->pagoCompraModel->insert([
                    'id_compra'    => $idCompra,
                    'fecha_pago'   => $fechaCompra,
                    'monto_pagado' => $montoPagado,
                ]);

                if (!$resultadoPago) {
                    throw new \Exception('No se pudo registrar el pago inicial de la compra.');
                }
            }

            if ($db->transStatus() === false) {
                throw new \Exception('No se pudo completar la compra.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->back()->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()->to('/compras')
            ->with(
                'success',
                'Compra registrada correctamente. Los materiales fueron agregados al inventario y el pago inicial fue registrado.'
            );
    }

    /**
     * Muestra el detalle completo de una compra, sus materiales e historial de pagos.
     */
    public function ver($id)
    {
        $db = \Config\Database::connect();
        $id = (int) $id;

        $compra = $db->table('compra c')
            ->select("
                c.*,
                CASE
                    WHEN p.tipo_persona = 'Juridica'
                        THEN p.razon_social
                    ELSE CONCAT_WS(' ', p.nombre, p.apellido)
                END AS proveedor,
                p.tipo_persona,
                p.cedula,
                p.ruc,
                p.telefono,
                p.direccion
            ")
            ->join('persona p', 'p.id_persona = c.id_persona', 'left')
            ->where('c.id_compra', $id)
            ->get()
            ->getRowArray();

        if (!$compra) {
            return redirect()->to('/compras')
                ->with('error', 'La compra no existe.');
        }

        $detalles = $this->detalleModel
            ->select('
                detalle_compra.*,
                producto.nombre_producto,
                unidad_medida.nombre_unidad,
                unidad_medida.abreviatura,
                presentacion_producto.nombre_presentacion,
                presentacion_producto.factor_conversion,
                producto_variante.codigo_variante,
                marca.nombre_marca,
                color.nombre_color
            ')
            ->join('producto', 'producto.id_producto = detalle_compra.id_producto')
            ->join('unidad_medida', 'unidad_medida.id_unidad = producto.id_unidad_base')
            ->join('presentacion_producto', 'presentacion_producto.id_presentacion = detalle_compra.id_presentacion', 'left')
            ->join('producto_variante', 'producto_variante.id_variante = detalle_compra.id_variante', 'left')
            ->join('marca', 'marca.id_marca = producto_variante.id_marca', 'left')
            ->join('color', 'color.id_color = producto_variante.id_color', 'left')
            ->where('detalle_compra.id_compra', $id)
            ->findAll();

        $pagos = $this->pagoCompraModel
            ->where('id_compra', $id)
            ->orderBy('fecha_pago', 'ASC')
            ->orderBy('id_pago_compra', 'ASC')
            ->findAll();

        $totalPagado = 0.0;

        foreach ($pagos as $pago) {
            $totalPagado += (float) $pago['monto_pagado'];
        }

        $saldoPendiente = max(0.0, round((float) $compra['total'] - $totalPagado, 2));

        return view('inventario/compras/ver', [
            'titulo'         => 'Detalle de compra',
            'compra'         => $compra,
            'detalles'       => $detalles,
            'pagos'          => $pagos,
            'totalPagado'    => $totalPagado,
            'saldoPendiente' => $saldoPendiente,
        ]);
    }

    /**
     * Muestra el formulario para registrar un pago posterior a una compra con saldo pendiente.
     */
    public function crearPago($id)
    {
        $id = (int) $id;
        $db = \Config\Database::connect();

        $compra = $db->table('compra c')
            ->select("
                c.*,
                CASE
                    WHEN p.tipo_persona = 'Juridica' THEN p.razon_social
                    ELSE CONCAT_WS(' ', p.nombre, p.apellido)
                END AS proveedor
            ", false)
            ->join('persona p', 'p.id_persona = c.id_persona', 'left')
            ->where('c.id_compra', $id)
            ->get()
            ->getRowArray();

        if (!$compra) {
            return redirect()->to('/compras')
                ->with('error', 'La compra no existe.');
        }

        $totalPagado = $this->obtenerTotalPagado($id);
        $saldoPendiente = max(0.0, round((float) $compra['total'] - $totalPagado, 2));

        if ($saldoPendiente <= 0) {
            return redirect()->to('/compras/ver/' . $id)
                ->with('error', 'Esta compra ya está completamente pagada.');
        }

        return view('inventario/compras/pagar', [
            'titulo'         => 'Registrar pago a proveedor',
            'compra'         => $compra,
            'totalPagado'    => $totalPagado,
            'saldoPendiente' => $saldoPendiente,
        ]);
    }

    /**
     * Registra un abono posterior sobre una compra verificando el saldo pendiente dentro de una transacción.
     */
    public function guardarPago()
    {
        $idCompra = (int) $this->request->getPost('id_compra');
        $fechaPago = trim((string) $this->request->getPost('fecha_pago'));
        $montoPagado = parsear_monto_gs($this->request->getPost('monto_pagado'));

        if ($idCompra <= 0) {
            return redirect()->to('/compras')
                ->with('error', 'No se identificó la compra.');
        }

        if (!fecha_valida_ymd($fechaPago)) {
            return redirect()->back()->withInput()
                ->with('error', 'Debés seleccionar una fecha de pago válida.');
        }

        if ($montoPagado === null || $montoPagado <= 0) {
            return redirect()->back()->withInput()
                ->with('error', 'El monto del pago debe ser un importe válido mayor que cero.');
        }

        $montoPagado = round($montoPagado, 2);
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Bloquear la compra durante la verificación del saldo
            $compra = $db->query(
                'SELECT * FROM compra WHERE id_compra = ? FOR UPDATE',
                [$idCompra]
            )->getRowArray();

            if (!$compra) {
                $db->transRollback();

                return redirect()->to('/compras')
                    ->with('error', 'La compra no existe.');
            }

            $totalPagado = $this->obtenerTotalPagado($idCompra);
            $saldoPendiente = round((float) $compra['total'] - $totalPagado, 2);

            if ($saldoPendiente <= 0) {
                throw new \Exception('Esta compra ya está completamente pagada.');
            }

            if ($montoPagado > $saldoPendiente) {
                throw new \Exception(
                    'El pago no puede superar el saldo pendiente de ' . formatear_gs($saldoPendiente) . '.'
                );
            }

            $resultado = $this->pagoCompraModel->insert([
                'id_compra'    => $idCompra,
                'fecha_pago'   => $fechaPago,
                'monto_pagado' => $montoPagado,
            ]);

            if (!$resultado || $db->transStatus() === false) {
                throw new \Exception('No se pudo registrar el pago.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->back()->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()->to('/compras/ver/' . $idCompra)
            ->with('success', 'Pago registrado correctamente.');
    }

    /**
     * Calcula la suma total pagada hasta el momento para una compra.
     */
    private function obtenerTotalPagado(int $idCompra): float
    {
        $resultado = $this->pagoCompraModel
            ->selectSum('monto_pagado', 'total_pagado')
            ->where('id_compra', $idCompra)
            ->first();

        return (float) ($resultado['total_pagado'] ?? 0);
    }
}
