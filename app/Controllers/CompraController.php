<?php

namespace App\Controllers;

use App\Libraries\InventarioService;
use App\Models\CompraModel;
use App\Models\DetalleCompraModel;
use App\Models\ProductoModel;
use App\Models\PresentacionProductoModel;
use App\Models\PagoCompraModel;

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

    /*
    |--------------------------------------------------------------------------
    | LISTAR COMPRAS
    |--------------------------------------------------------------------------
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
            ->join(
                'persona p',
                'p.id_persona = c.id_persona',
                'left'
            )
            ->orderBy('c.fecha_compra', 'DESC')
            ->orderBy('c.id_compra', 'DESC')
            ->get()
            ->getResultArray();

        return view('inventario/compras/index', [
            'titulo' => 'Compras',
            'compras' => $compras
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULARIO PARA CREAR COMPRA
    |--------------------------------------------------------------------------
    */

    public function crear()
    {
        $db = \Config\Database::connect();

        // Cargar solamente personas con el rol Proveedor.
        $proveedores = $db->table('persona')
            ->select('persona.*')
            ->join(
                'persona_rol',
                'persona_rol.id_persona = persona.id_persona'
            )
            ->join(
                'rol',
                'rol.id_rol = persona_rol.id_rol'
            )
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
            ->join(
                'categoria_producto',
                'categoria_producto.id_categoria = producto.id_categoria'
            )
            ->join(
                'unidad_medida',
                'unidad_medida.id_unidad = producto.id_unidad_base'
            )
            ->orderBy('producto.nombre_producto', 'ASC')
            ->findAll();

        // Presentaciones con su variante ya resuelta (id_variante y variante).
        $servicio = new InventarioService();

        $presentacionesPorProducto = [];

        foreach ($servicio->presentaciones() as $presentacion) {
            $presentacionesPorProducto[$presentacion['id_producto']][] = $presentacion;
        }

        return view('inventario/compras/crear', [
            'titulo' => 'Registrar compra',
            'proveedores' => $proveedores,
            'productos' => $productos,
            'presentacionesPorProducto' => $presentacionesPorProducto
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | GUARDAR COMPRA
    |--------------------------------------------------------------------------
    */

    public function guardar()
    {
        $fechaCompra = $this->request->getPost('fecha_compra');
        $idPersona = $this->request->getPost('id_persona');
        $montoPagado = $this->request->getPost('monto_pagado');

        $productos = $this->request->getPost('id_producto');
        $presentaciones = $this->request->getPost('id_presentacion');
        $cantidades = $this->request->getPost('cantidad');
        $precios = $this->request->getPost('precio');

        // Validar fecha.
        if (
            empty($fechaCompra) ||
            !\DateTime::createFromFormat('Y-m-d', $fechaCompra)
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Debe seleccionar una fecha válida para la compra.');
        }

        // Validar proveedor.
        if (empty($idPersona)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Debe seleccionar un proveedor.');
        }

        $db = \Config\Database::connect();

        // Confirmar que la persona tenga el rol Proveedor.
        $proveedorValido = $db->table('persona_rol')
            ->join(
                'rol',
                'rol.id_rol = persona_rol.id_rol'
            )
            ->where('persona_rol.id_persona', $idPersona)
            ->where('rol.nombre_rol', 'Proveedor')
            ->countAllResults();

        if ($proveedorValido === 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'La persona seleccionada no está registrada como proveedor.');
        }

        // Validar arrays.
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
            return redirect()->back()
                ->withInput()
                ->with('error', 'Debe agregar al menos un material a la compra y completar todos sus datos.');
        }

        // Validar monto del pago inicial.
        if (
            $montoPagado === null ||
            $montoPagado === '' ||
            !is_numeric($montoPagado) ||
            (float) $montoPagado < 0
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El monto pagado debe ser igual o mayor que cero.');
        }

        $montoPagado = (float) $montoPagado;

        $servicio = new InventarioService();

        $db->transBegin();

        try {

            $totalCompra = 0;
            $detalles = [];

            /*
            |--------------------------------------------------------------------------
            | 1. VALIDAR Y PREPARAR LOS DETALLES
            |--------------------------------------------------------------------------
            */

            foreach ($productos as $i => $idProducto) {

                $idPresentacion = $presentaciones[$i] ?? '';
                $cantidad = $cantidades[$i] ?? '';
                $precio = $precios[$i] ?? '';

                if (empty($idProducto)) {
                    throw new \Exception(
                        'Debe seleccionar un material en todas las filas.'
                    );
                }

                if (empty($idPresentacion)) {
                    throw new \Exception(
                        'Debe seleccionar una presentación en todas las filas.'
                    );
                }

                if (
                    $cantidad === '' ||
                    !is_numeric($cantidad) ||
                    (float) $cantidad <= 0
                ) {
                    throw new \Exception(
                        'La cantidad debe ser mayor que cero.'
                    );
                }

                if (
                    $precio === '' ||
                    !is_numeric($precio) ||
                    (float) $precio < 0
                ) {
                    throw new \Exception(
                        'El precio de compra ingresado no es válido.'
                    );
                }

                $producto = $this->productoModel->find($idProducto);

                if (!$producto) {
                    throw new \Exception(
                        'Uno de los materiales seleccionados no existe.'
                    );
                }

                $presentacion = $this->presentacionModel
                    ->where('id_presentacion', $idPresentacion)
                    ->where('id_producto', $idProducto)
                    ->first();

                if (!$presentacion) {
                    throw new \Exception(
                        'La presentación seleccionada no pertenece al material indicado.'
                    );
                }

                $cantidad = (float) $cantidad;
                $precio = (float) $precio;
                $factor = (float) $presentacion['factor_conversion'];

                if ($factor <= 0) {
                    throw new \Exception(
                        'La presentación seleccionada tiene un factor de conversión inválido.'
                    );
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

                $totalCompra += $cantidad * $precio;

                $detalles[] = [
                    'id_producto' => $idProducto,
                    'id_variante' => $idVariante,
                    'id_presentacion' => $idPresentacion,
                    'cantidad' => $cantidad,
                    'precio' => $precio,
                    'cantidad_base' => $cantidad * $factor
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | 2. VALIDAR EL PAGO INICIAL CONTRA EL TOTAL
            |--------------------------------------------------------------------------
            */

            if ($montoPagado > $totalCompra) {
                throw new \Exception(
                    'El monto pagado no puede superar el total de la compra.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 3. REGISTRAR LA COMPRA
            |--------------------------------------------------------------------------
            */

            $idCompra = $this->compraModel->insert([
                'id_persona' => $idPersona,
                'fecha_compra' => $fechaCompra,
                'total' => $totalCompra
            ], true);

            if (!$idCompra) {
                throw new \Exception(
                    'No se pudo registrar la compra.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 4. REGISTRAR DETALLES Y ENTRADAS AL INVENTARIO (POR VARIANTE)
            |--------------------------------------------------------------------------
            */

            foreach ($detalles as $detalle) {

                if (!$db->table('detalle_compra')->insert([
                    'id_compra' => $idCompra,
                    'id_producto' => $detalle['id_producto'],
                    'id_variante' => $detalle['id_variante'],
                    'id_presentacion' => $detalle['id_presentacion'],
                    'cantidad' => $detalle['cantidad'],
                    'precio' => $detalle['precio'],
                    'cantidad_base' => $detalle['cantidad_base']
                ])) {
                    throw new \Exception(
                        'No se pudo registrar uno de los materiales comprados.'
                    );
                }

                $idDetalle = $db->insertID();

                if (!$db->table('movimiento_inventario')->insert([
                    'id_producto' => $detalle['id_producto'],
                    'id_variante' => $detalle['id_variante'],
                    'id_detalle_compra' => $idDetalle,
                    'id_detalle_venta' => null,
                    'tipo_movimiento' => 'Entrada',
                    'cantidad' => $detalle['cantidad_base'],
                    'fecha' => $fechaCompra
                ])) {
                    throw new \Exception(
                        'No se pudo registrar la entrada al inventario.'
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 5. REGISTRAR EL PAGO INICIAL, SI EXISTE
            |--------------------------------------------------------------------------
            */

            if ($montoPagado > 0) {

                $resultadoPago = $this->pagoCompraModel->insert([
                    'id_compra' => $idCompra,
                    'fecha_pago' => $fechaCompra,
                    'monto_pagado' => $montoPagado
                ]);

                if (!$resultadoPago) {
                    throw new \Exception(
                        'No se pudo registrar el pago inicial de la compra.'
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 6. CONFIRMAR TRANSACCIÓN
            |--------------------------------------------------------------------------
            */

            if ($db->transStatus() === false) {
                throw new \Exception(
                    'No se pudo completar la compra.'
                );
            }

            $db->transCommit();

        } catch (\Throwable $e) {

            $db->transRollback();

            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()->to('/compras')
            ->with(
                'success',
                'Compra registrada correctamente. Los materiales fueron agregados al inventario y el pago inicial fue registrado.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | VER DETALLE DE COMPRA
    |--------------------------------------------------------------------------
    */

    public function ver($id)
    {
        $db = \Config\Database::connect();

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
            ->join(
                'persona p',
                'p.id_persona = c.id_persona',
                'left'
            )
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
            ->join(
                'producto',
                'producto.id_producto = detalle_compra.id_producto'
            )
            ->join(
                'unidad_medida',
                'unidad_medida.id_unidad = producto.id_unidad_base'
            )
            ->join(
                'presentacion_producto',
                'presentacion_producto.id_presentacion = detalle_compra.id_presentacion',
                'left'
            )
            ->join(
                'producto_variante',
                'producto_variante.id_variante = detalle_compra.id_variante',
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
            ->where('detalle_compra.id_compra', $id)
            ->findAll();

        $pagos = $this->pagoCompraModel
            ->where('id_compra', $id)
            ->orderBy('fecha_pago', 'ASC')
            ->orderBy('id_pago_compra', 'ASC')
            ->findAll();

        $totalPagado = 0;

        foreach ($pagos as $pago) {
            $totalPagado += (float) $pago['monto_pagado'];
        }

        $saldoPendiente = max(
            0,
            (float) $compra['total'] - $totalPagado
        );

        return view('inventario/compras/ver', [
            'titulo' => 'Detalle de compra',
            'compra' => $compra,
            'detalles' => $detalles,
            'pagos' => $pagos,
            'totalPagado' => $totalPagado,
            'saldoPendiente' => $saldoPendiente
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULARIO PARA REGISTRAR UN PAGO POSTERIOR
    |--------------------------------------------------------------------------
    */

    public function crearPago($id)
    {
        $compra = $this->compraModel->find($id);

        if (!$compra) {
            return redirect()->to('/compras')
                ->with('error', 'La compra no existe.');
        }

        $totalPagado = $this->obtenerTotalPagado($id);

        $saldoPendiente = max(
            0,
            (float) $compra['total'] - $totalPagado
        );

        if ($saldoPendiente <= 0) {
            return redirect()->to('/compras/ver/' . $id)
                ->with('error', 'Esta compra ya está completamente pagada.');
        }

        return view('inventario/compras/pagar', [
            'titulo' => 'Registrar pago a proveedor',
            'compra' => $compra,
            'totalPagado' => $totalPagado,
            'saldoPendiente' => $saldoPendiente
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | GUARDAR PAGO POSTERIOR
    |--------------------------------------------------------------------------
    */

    public function guardarPago()
    {
        $idCompra = $this->request->getPost('id_compra');
        $fechaPago = $this->request->getPost('fecha_pago');
        $montoPagado = $this->request->getPost('monto_pagado');

        if (empty($idCompra)) {
            return redirect()->to('/compras')
                ->with('error', 'No se identificó la compra.');
        }

        $compra = $this->compraModel->find($idCompra);

        if (!$compra) {
            return redirect()->to('/compras')
                ->with('error', 'La compra no existe.');
        }

        if (
            empty($fechaPago) ||
            !\DateTime::createFromFormat('Y-m-d', $fechaPago)
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Debe seleccionar una fecha de pago válida.');
        }

        if (
            $montoPagado === null ||
            $montoPagado === '' ||
            !is_numeric($montoPagado) ||
            (float) $montoPagado <= 0
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El monto del pago debe ser mayor que cero.');
        }

        $montoPagado = (float) $montoPagado;

        $totalPagado = $this->obtenerTotalPagado($idCompra);

        $saldoPendiente = (float) $compra['total'] - $totalPagado;

        if ($montoPagado > $saldoPendiente) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'El pago no puede superar el saldo pendiente de G. ' .
                    number_format($saldoPendiente, 0, ',', '.')
                );
        }

        $db = \Config\Database::connect();

        $db->transBegin();

        try {

            $resultado = $this->pagoCompraModel->insert([
                'id_compra' => $idCompra,
                'fecha_pago' => $fechaPago,
                'monto_pagado' => $montoPagado
            ]);

            if (!$resultado) {
                throw new \Exception(
                    'No se pudo registrar el pago.'
                );
            }

            if ($db->transStatus() === false) {
                throw new \Exception(
                    'No se pudo completar el registro del pago.'
                );
            }

            $db->transCommit();

        } catch (\Throwable $e) {

            $db->transRollback();

            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()->to('/compras/ver/' . $idCompra)
            ->with('success', 'Pago registrado correctamente.');
    }

    /*
    |--------------------------------------------------------------------------
    | CALCULAR TOTAL PAGADO DE UNA COMPRA
    |--------------------------------------------------------------------------
    */

    private function obtenerTotalPagado($idCompra)
    {
        $resultado = $this->pagoCompraModel
            ->selectSum('monto_pagado', 'total_pagado')
            ->where('id_compra', $idCompra)
            ->first();

        return (float) ($resultado['total_pagado'] ?? 0);
    }
}