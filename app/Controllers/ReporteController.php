<?php

namespace App\Controllers;

/**
 * Controlador del centro de reportes del sistema.
 *
 * Genera reportes consolidados con filtros y gráficos por módulo:
 * personas/alumnas, mensualidades, inventario valorizado, compras y ventas.
 */
class ReporteController extends BaseController
{
    /**
     * Obtiene un filtro GET como texto, evitando conversiones
     * incorrectas cuando se recibe un parámetro inesperado.
     */
    private function obtenerFiltro(string $nombre): string
    {
        $valor = $this->request->getGet($nombre);

        return is_scalar($valor)
            ? trim((string) $valor)
            : '';
    }

    /**
     * Comprueba que una fecha tenga el formato real Y-m-d.
     */
    private function fechaValida(string $fecha): bool
    {
        if ($fecha === '') {
            return false;
        }

        $formato = \DateTime::createFromFormat('!Y-m-d', $fecha);

        return $formato !== false
            && $formato->format('Y-m-d') === $fecha;
    }

    /**
     * Página principal de reportes.
     */
    public function index()
    {
        $rolUsuario = (string) (session()->get('rol') ?? '');

        $todosLosTipos = [
            'personas'      => 'Personas y alumnas',
            'mensualidades' => 'Mensualidades',
            'inventario'    => 'Inventario',
            'compras'       => 'Compras',
            'ventas'        => 'Ventas'
        ];

        if ($rolUsuario === 'Encargada de Alumnas') {
            $tiposReportes = [
                'personas'      => 'Alumnas e inscripciones',
                'mensualidades' => 'Mensualidades',
            ];
        } elseif ($rolUsuario === 'Encargada de Ventas') {
            $tiposReportes = [
                'ventas'     => 'Ventas',
                'inventario' => 'Inventario',
            ];
        } else {
            $tiposReportes = $todosLosTipos;
        }

        $tipo = $this->obtenerFiltro('tipo');

        if ($tipo !== '' && !array_key_exists($tipo, $tiposReportes)) {
            if (array_key_exists($tipo, $todosLosTipos)) {
                return redirect()->to('/reportes')
                    ->with('error', 'No tenés permiso para consultar ese tipo de reporte.');
            }
            $tipo = '';
        }

        $datosReporte = [];

        switch ($tipo) {
            case 'personas':
                $datosReporte = $this->datosPersonas();
                break;

            case 'mensualidades':
                $datosReporte = $this->datosMensualidades();
                break;

            case 'inventario':
                $datosReporte = $this->datosInventario();
                break;

            case 'compras':
                $datosReporte = $this->datosCompras();
                break;

            case 'ventas':
                $datosReporte = $this->datosVentas();
                break;
        }

        return view('reportes/index', [
            'tiposReportes' => $tiposReportes,
            'tipoReporte'   => $tipo,
            'tituloReporte' => $tipo !== ''
                ? $tiposReportes[$tipo]
                : 'Seleccione un reporte',
            'datosReporte'  => $datosReporte
        ]);
    }

    /**
     * Redirección segura cuando se accede a /reportes/personas directamente.
     */
    public function personas()
    {
        return redirect()->to(base_url('reportes?tipo=personas'));
    }

    /**
     * Redirección segura cuando se accede a /reportes/mensualidades directamente.
     */
    public function mensualidades()
    {
        return redirect()->to(base_url('reportes?tipo=mensualidades'));
    }

    /**
     * Redirección segura cuando se accede a /reportes/inventario directamente.
     */
    public function inventario()
    {
        return redirect()->to(base_url('reportes?tipo=inventario'));
    }

    /**
     * Redirección segura cuando se accede a /reportes/compras directamente.
     */
    public function compras()
    {
        return redirect()->to(base_url('reportes?tipo=compras'));
    }

    /**
     * Redirección segura cuando se accede a /reportes/ventas directamente.
     */
    public function ventas()
    {
        return redirect()->to(base_url('reportes?tipo=ventas'));
    }

    /**
     * Redirige la ruta de reporte de cuentas por cobrar al módulo de consulta correspondiente.
     */
    public function cuentasPorCobrar()
    {
        return redirect()->to(base_url('finanzas/cuentas-por-cobrar'));
    }

    // =========================================================
    // REPORTE DE PERSONAS
    // =========================================================

    private function datosPersonas(): array
    {
        $db = \Config\Database::connect();

        // -----------------------------------------------------
        // 1. CATÁLOGOS PARA LOS FILTROS
        // -----------------------------------------------------

        $roles = $db->table('rol')
            ->orderBy('nombre_rol', 'ASC')
            ->get()
            ->getResultArray();

        $cursos = $db->table('curso')
            ->orderBy('nombre_curso', 'ASC')
            ->get()
            ->getResultArray();

        $estados = $db->table('inscripcion')
            ->select('estado')
            ->distinct()
            ->orderBy('estado', 'ASC')
            ->get()
            ->getResultArray();

        // -----------------------------------------------------
        // 2. VALIDAR FILTROS
        // -----------------------------------------------------

        $buscar = $this->obtenerFiltro('buscar');
        $rol = $this->obtenerFiltro('rol');
        $curso = $this->obtenerFiltro('curso');
        $estado = $this->obtenerFiltro('estado');

        $idsRoles = array_map(
            'intval',
            array_column($roles, 'id_rol')
        );

        $idsCursos = array_map(
            'intval',
            array_column($cursos, 'id_curso')
        );

        $estadosDisponibles = array_column($estados, 'estado');

        if (
            $rol !== ''
            && (
                !ctype_digit($rol)
                || !in_array((int) $rol, $idsRoles, true)
            )
        ) {
            $rol = '';
        }

        if (
            $curso !== ''
            && (
                !ctype_digit($curso)
                || !in_array((int) $curso, $idsCursos, true)
            )
        ) {
            $curso = '';
        }

        if (
            $estado !== ''
            && !in_array($estado, $estadosDisponibles, true)
        ) {
            $estado = '';
        }

        // -----------------------------------------------------
        // 3. INDICADORES GENERALES
        // -----------------------------------------------------

        $totalPersonas = $db->table('persona')
            ->countAllResults();

        $contarPorRol = function (string $nombreRol) use ($db) {

            $resultado = $db->table('persona p')
                ->select('COUNT(DISTINCT p.id_persona) AS total')
                ->join(
                    'persona_rol pr',
                    'pr.id_persona = p.id_persona'
                )
                ->join(
                    'rol r',
                    'r.id_rol = pr.id_rol'
                )
                ->where('r.nombre_rol', $nombreRol)
                ->get()
                ->getRowArray();

            return (int) ($resultado['total'] ?? 0);
        };

        $totalAlumnas = $contarPorRol('Alumna');
        $totalClientes = $contarPorRol('Cliente');
        $totalProveedores = $contarPorRol('Proveedor');

        // -----------------------------------------------------
        // 4. DISTRIBUCIÓN DE ALUMNAS POR CURSO
        // -----------------------------------------------------

        $alumnasPorCurso = $db->table('curso c')
            ->select("
                c.id_curso,
                c.nombre_curso,

                COUNT(DISTINCT i.id_persona) AS total_alumnas,

                COUNT(DISTINCT CASE
                    WHEN i.estado = 'Activa'
                    THEN i.id_persona
                END) AS alumnas_activas
            ")
            ->join(
                'inscripcion i',
                'i.id_curso = c.id_curso',
                'left'
            )
            ->join(
                'persona_rol pr',
                'pr.id_persona = i.id_persona',
                'left'
            )
            ->join(
                'rol r',
                "r.id_rol = pr.id_rol
                 AND r.nombre_rol = 'Alumna'",
                'left'
            )
            ->where('r.id_rol IS NOT NULL')
            ->groupBy([
                'c.id_curso',
                'c.nombre_curso'
            ])
            ->orderBy('c.nombre_curso', 'ASC')
            ->get()
            ->getResultArray();

        // -----------------------------------------------------
        // 5. DETALLE DE PERSONAS
        // -----------------------------------------------------

        $builder = $db->table('persona p');

        $builder->select("
            p.id_persona,
            p.cedula,
            p.nombre,
            p.apellido,
            p.telefono,
            p.direccion,
            p.tipo_persona,
            p.razon_social,
            p.ruc,

            GROUP_CONCAT(
                DISTINCT r.nombre_rol
                ORDER BY r.nombre_rol
                SEPARATOR ', '
            ) AS roles,

            GROUP_CONCAT(
                DISTINCT c.nombre_curso
                ORDER BY c.nombre_curso
                SEPARATOR ', '
            ) AS cursos,

            GROUP_CONCAT(
                DISTINCT i.estado
                ORDER BY i.estado
                SEPARATOR ', '
            ) AS estados_inscripcion
        ");

        $builder->join(
            'persona_rol pr',
            'pr.id_persona = p.id_persona',
            'left'
        );

        $builder->join(
            'rol r',
            'r.id_rol = pr.id_rol',
            'left'
        );

        $builder->join(
            'inscripcion i',
            'i.id_persona = p.id_persona',
            'left'
        );

        $builder->join(
            'curso c',
            'c.id_curso = i.id_curso',
            'left'
        );

        if ($buscar !== '') {
            $builder->groupStart()
                ->like('p.cedula', $buscar)
                ->orLike('p.nombre', $buscar)
                ->orLike('p.apellido', $buscar)
                ->orLike('p.telefono', $buscar)
                ->orLike('p.razon_social', $buscar)
                ->orLike('p.ruc', $buscar)
                ->groupEnd();
        }

        if ($rol !== '') {
            $builder->where('pr.id_rol', (int) $rol);
        }

        if ($curso !== '') {
            $builder->where('i.id_curso', (int) $curso);
        }

        if ($estado !== '') {
            $builder->where('i.estado', $estado);
        }

        $builder->groupBy([
            'p.id_persona',
            'p.cedula',
            'p.nombre',
            'p.apellido',
            'p.telefono',
            'p.direccion',
            'p.tipo_persona',
            'p.razon_social',
            'p.ruc'
        ]);

        $builder->orderBy('p.apellido', 'ASC');
        $builder->orderBy('p.nombre', 'ASC');

        $personas = $builder
            ->get()
            ->getResultArray();

        return [
            'personas' => $personas,
            'roles' => $roles,
            'cursos' => $cursos,
            'estados' => $estados,

            'totalPersonas' => $totalPersonas,
            'totalAlumnas' => $totalAlumnas,
            'totalClientes' => $totalClientes,
            'totalProveedores' => $totalProveedores,

            'alumnasPorCurso' => $alumnasPorCurso,

            'buscar' => $buscar,
            'rolSeleccionado' => $rol,
            'cursoSeleccionado' => $curso,
            'estadoSeleccionado' => $estado
        ];
    }

    // =========================================================
    // REPORTE DE MENSUALIDADES
    // =========================================================

    private function datosMensualidades(): array
    {
        $db = \Config\Database::connect();

        // -----------------------------------------------------
        // 1. FILTROS
        // -----------------------------------------------------

        $anio = $this->obtenerFiltro('anio');
        $mes = $this->obtenerFiltro('mes');
        $estado = $this->obtenerFiltro('estado');
        $buscar = $this->obtenerFiltro('buscar');

        if (
            $anio !== ''
            && (!ctype_digit($anio) || (int) $anio < 1)
        ) {
            $anio = '';
        }

        if (
            $mes !== ''
            && (
                !ctype_digit($mes)
                || (int) $mes < 1
                || (int) $mes > 12
            )
        ) {
            $mes = '';
        }

        if (
            !in_array(
                $estado,
                ['Pagada', 'Pendiente', 'Vencida'],
                true
            )
        ) {
            $estado = '';
        }

        $meses = [
            1 => 'Enero',
            2 => 'Febrero',
            3 => 'Marzo',
            4 => 'Abril',
            5 => 'Mayo',
            6 => 'Junio',
            7 => 'Julio',
            8 => 'Agosto',
            9 => 'Septiembre',
            10 => 'Octubre',
            11 => 'Noviembre',
            12 => 'Diciembre'
        ];

        // -----------------------------------------------------
        // 2. AÑOS DISPONIBLES
        // -----------------------------------------------------

$aniosResultado = $db->table('mensualidad')
    ->select('anio')
    ->distinct()
    ->where('anio IS NOT NULL')
    ->orderBy('anio', 'DESC')
    ->get()
    ->getResultArray();

$anios = array_column($aniosResultado, 'anio');

        // -----------------------------------------------------
        // 3. CONSULTA BASE
        // -----------------------------------------------------

        $builder = $db->table('mensualidad m');

        $builder->join(
            'inscripcion i',
            'i.id_inscripcion = m.id_inscripcion'
        );

        $builder->join(
            'persona p',
            'p.id_persona = i.id_persona'
        );

        $builder->join(
            'curso c',
            'c.id_curso = i.id_curso'
        );

        // Solo se suman pagos que no fueron anulados.
        $builder->join(
            "(SELECT
                id_mensualidad,
                SUM(monto_pagado) AS total_pagado
              FROM pago_mensualidad
              WHERE estado = 'Pagado'
              GROUP BY id_mensualidad) pg",
            'pg.id_mensualidad = m.id_mensualidad',
            'left',
            false
        );

        if ($anio !== '') {
            $builder->where('m.anio', (int) $anio);
        }

        if ($mes !== '') {
            $builder->where('m.mes', (int) $mes);
        }

        // -----------------------------------------------------
        // 4. FUNCIÓN PARA APLICAR FILTROS DE DETALLE
        // -----------------------------------------------------

        $aplicarFiltros = function ($consulta) use ($estado, $buscar) {

            if ($estado !== '') {
                $consulta->where('m.estado', $estado);
            }

            if ($buscar !== '') {
                $consulta->groupStart()
                    ->like('p.nombre', $buscar)
                    ->orLike('p.apellido', $buscar)
                    ->orLike(
                        "CONCAT_WS(' ', p.nombre, p.apellido)",
                        $buscar,
                        'both',
                        false
                    )
                    ->groupEnd();
            }

            return $consulta;
        };

        // -----------------------------------------------------
        // 5. RESUMEN
        // -----------------------------------------------------

        $resumenBuilder = clone $builder;

        $aplicarFiltros($resumenBuilder);

        $resumenBuilder->select("
            COUNT(m.id_mensualidad) AS total_cuotas,

            COALESCE(
                SUM(m.monto),
                0
            ) AS monto_total,

            COALESCE(
                SUM(COALESCE(pg.total_pagado, 0)),
                0
            ) AS total_recaudado,

            COALESCE(
                SUM(
                    GREATEST(
                        m.monto - COALESCE(pg.total_pagado, 0),
                        0
                    )
                ),
                0
            ) AS saldo_pendiente,

            COALESCE(
                SUM(
                    CASE
                        WHEN m.estado = 'Pagada' THEN 1
                        ELSE 0
                    END
                ),
                0
            ) AS cuotas_pagadas,

            COALESCE(
                SUM(
                    CASE
                        WHEN m.estado = 'Pendiente' THEN 1
                        ELSE 0
                    END
                ),
                0
            ) AS cuotas_pendientes,

            COALESCE(
                SUM(
                    CASE
                        WHEN m.estado = 'Vencida' THEN 1
                        ELSE 0
                    END
                ),
                0
            ) AS cuotas_vencidas
        ", false);

        $resumen = $resumenBuilder
            ->get()
            ->getRowArray();

        // -----------------------------------------------------
        // 6. DETALLE DE MENSUALIDADES
        // -----------------------------------------------------

        $detalleBuilder = clone $builder;

        $detalleBuilder->select("
            m.id_mensualidad,
            m.mes,
            m.anio,
            m.monto,
            m.fecha_vencimiento,
            m.estado,

            p.nombre,
            p.apellido,

            c.nombre_curso,

            COALESCE(
                pg.total_pagado,
                0
            ) AS total_pagado
        ", false);

        $aplicarFiltros($detalleBuilder);

        $detalleBuilder->orderBy('m.anio', 'DESC');
        $detalleBuilder->orderBy('m.mes', 'ASC');
        $detalleBuilder->orderBy('p.apellido', 'ASC');
        $detalleBuilder->orderBy('p.nombre', 'ASC');

        $mensualidades = $detalleBuilder
            ->get()
            ->getResultArray();

        foreach ($mensualidades as &$fila) {
            $numeroMes = (int) $fila['mes'];
            $fila['mes'] = $meses[$numeroMes] ?? 'No definido';
        }

        unset($fila);

        // -----------------------------------------------------
        // 7. RECAUDACIÓN POR MES
        // -----------------------------------------------------

        $recaudacionBuilder = $db->table('mensualidad m');

        $recaudacionBuilder->join(
            'pago_mensualidad pm',
            "pm.id_mensualidad = m.id_mensualidad
             AND pm.estado = 'Pagado'",
            'inner',
            false
        );

        $recaudacionBuilder->join(
            'inscripcion i',
            'i.id_inscripcion = m.id_inscripcion'
        );

        $recaudacionBuilder->join(
            'persona p',
            'p.id_persona = i.id_persona'
        );

        $recaudacionBuilder->select("
            m.mes,
            SUM(pm.monto_pagado) AS total_recaudado
        ", false);

        if ($anio !== '') {
            $recaudacionBuilder->where('m.anio', (int) $anio);
        }

        if ($mes !== '') {
            $recaudacionBuilder->where('m.mes', (int) $mes);
        }

        if ($estado !== '') {
            $recaudacionBuilder->where('m.estado', $estado);
        }

        if ($buscar !== '') {
            $recaudacionBuilder->groupStart()
                ->like('p.nombre', $buscar)
                ->orLike('p.apellido', $buscar)
                ->orLike(
                    "CONCAT_WS(' ', p.nombre, p.apellido)",
                    $buscar,
                    'both',
                    false
                )
                ->groupEnd();
        }

        $recaudacionBuilder->groupBy('m.mes');
        $recaudacionBuilder->orderBy('m.mes', 'ASC');

        $recaudacion = $recaudacionBuilder
            ->get()
            ->getResultArray();

        foreach ($recaudacion as &$fila) {
            $numeroMes = (int) $fila['mes'];
            $fila['mes'] = $meses[$numeroMes] ?? 'No definido';
        }

        unset($fila);

        return [
            'anios' => $anios,
            'meses' => $meses,

            'anioSeleccionado' => $anio,
            'mesSeleccionado' => $mes,
            'estadoSeleccionado' => $estado,
            'buscar' => $buscar,

            'resumen' => $resumen,
            'mensualidades' => $mensualidades,
            'recaudacion' => $recaudacion
        ];
    }

    // =========================================================
    // REPORTE DE INVENTARIO
    // =========================================================

    private function datosInventario(): array
    {
        $db = \Config\Database::connect();

        // -----------------------------------------------------
        // 1. FILTROS
        // -----------------------------------------------------

        $buscar = $this->obtenerFiltro('buscar');
        $categoria = $this->obtenerFiltro('categoria');
        $estado = $this->obtenerFiltro('estado');

        $categorias = $db->table('categoria_producto')
            ->orderBy('nombre_categoria', 'ASC')
            ->get()
            ->getResultArray();

        $idsCategorias = array_map(
            'intval',
            array_column($categorias, 'id_categoria')
        );

        if (
            $categoria !== ''
            && (
                !ctype_digit($categoria)
                || !in_array(
                    (int) $categoria,
                    $idsCategorias,
                    true
                )
            )
        ) {
            $categoria = '';
        }

        if (
            !in_array(
                $estado,
                ['Disponible', 'Stock bajo', 'Sin stock'],
                true
            )
        ) {
            $estado = '';
        }

        // -----------------------------------------------------
        // 2. STOCK ACTUAL
        // -----------------------------------------------------

        $stockSubconsulta = "
            (
                SELECT
                    id_producto,

                    SUM(
                        CASE
                            WHEN tipo_movimiento = 'Entrada'
                                THEN cantidad

                            WHEN tipo_movimiento = 'Salida'
                                THEN -cantidad

                            ELSE 0
                        END
                    ) AS stock_actual

                FROM movimiento_inventario

                GROUP BY id_producto
            ) stock
        ";

        // -----------------------------------------------------
        // 3. COSTO PROMEDIO REAL POR UNIDAD BASE
        // -----------------------------------------------------

        /*
         * Se utiliza el movimiento asociado a cada detalle
         * de compra para conocer la cantidad realmente ingresada.
         *
         * Esto permite incluir compras antiguas que no tienen
         * id_presentacion, pero sí tienen movimiento de entrada.
         *
         * Cuando no existe movimiento asociado, se utiliza
         * la cantidad de compra multiplicada por el factor
         * de conversión de la presentación.
         */

        $movimientosCompraSubconsulta = "
            (
                SELECT
                    id_detalle_compra,
                    SUM(cantidad) AS cantidad_ingresada

                FROM movimiento_inventario

                WHERE tipo_movimiento = 'Entrada'
                  AND id_detalle_compra IS NOT NULL

                GROUP BY id_detalle_compra
            ) mi
        ";

        $costoSubconsulta = "
            (
                SELECT
                    dc.id_producto,

                    SUM(dc.cantidad * dc.precio)
                    /
                    NULLIF(
                        SUM(
                            COALESCE(
                                NULLIF(mi.cantidad_ingresada, 0),

                                dc.cantidad *
                                COALESCE(pp.factor_conversion, 1)
                            )
                        ),
                        0
                    ) AS costo_promedio,

                    SUM(
                        dc.cantidad * dc.precio
                    ) AS costo_total_compras,

                    SUM(
                        COALESCE(
                            NULLIF(mi.cantidad_ingresada, 0),

                            dc.cantidad *
                            COALESCE(pp.factor_conversion, 1)
                        )
                    ) AS cantidad_comprada

                FROM detalle_compra dc

                LEFT JOIN presentacion_producto pp
                    ON pp.id_presentacion = dc.id_presentacion
                    AND pp.id_producto = dc.id_producto

                LEFT JOIN $movimientosCompraSubconsulta
                    ON mi.id_detalle_compra = dc.id_detalle_compra

                WHERE dc.cantidad > 0

                GROUP BY dc.id_producto
            ) costo
        ";

        // -----------------------------------------------------
        // 4. CONSULTA BASE DE PRODUCTOS
        // -----------------------------------------------------

        $builder = $db->table('producto p');

        $builder->select("
            p.id_producto,
            p.nombre_producto,

            cp.nombre_categoria,

            um.nombre_unidad,
            um.abreviatura,

            COALESCE(
                stock.stock_actual,
                0
            ) AS stock_actual,

            costo.costo_promedio,

            COALESCE(
                costo.costo_total_compras,
                0
            ) AS costo_total_compras,

            COALESCE(
                costo.cantidad_comprada,
                0
            ) AS cantidad_comprada,

            CASE
                WHEN COALESCE(stock.stock_actual, 0) <= 0
                    THEN 'Sin stock'

                WHEN stock.stock_actual <= 5
                    THEN 'Stock bajo'

                ELSE 'Disponible'
            END AS estado_stock,

            CASE
                WHEN COALESCE(stock.stock_actual, 0) > 0
                    AND costo.costo_promedio IS NOT NULL
                    THEN stock.stock_actual * costo.costo_promedio

                ELSE 0
            END AS valor_inventario
        ", false);

        $builder->join(
            'categoria_producto cp',
            'cp.id_categoria = p.id_categoria'
        );

        $builder->join(
            'unidad_medida um',
            'um.id_unidad = p.id_unidad_base',
            'left'
        );

        $builder->join(
            $stockSubconsulta,
            'stock.id_producto = p.id_producto',
            'left',
            false
        );

        $builder->join(
            $costoSubconsulta,
            'costo.id_producto = p.id_producto',
            'left',
            false
        );

        // -----------------------------------------------------
        // 5. APLICAR FILTROS
        // -----------------------------------------------------

        if ($categoria !== '') {
            $builder->where('p.id_categoria', (int) $categoria);
        }

        if ($buscar !== '') {
            $builder->groupStart()
                ->like('p.nombre_producto', $buscar)
                ->orLike('cp.nombre_categoria', $buscar)
                ->orLike('um.nombre_unidad', $buscar)
                ->groupEnd();
        }

        if ($estado === 'Sin stock') {
            $builder->where(
                'COALESCE(stock.stock_actual, 0) <=',
                0
            );
        } elseif ($estado === 'Stock bajo') {
            $builder->where(
                'stock.stock_actual >',
                0
            );

            $builder->where(
                'stock.stock_actual <=',
                5
            );
        } elseif ($estado === 'Disponible') {
            $builder->where(
                'stock.stock_actual >',
                5
            );
        }

        // -----------------------------------------------------
        // 6. RESUMEN
        // -----------------------------------------------------

        $resumenBuilder = clone $builder;

        $resumenBuilder->select("
            COUNT(p.id_producto) AS total_productos,

            COALESCE(
                SUM(
                    CASE
                        WHEN stock.stock_actual > 5
                            THEN 1
                        ELSE 0
                    END
                ),
                0
            ) AS productos_disponibles,

            COALESCE(
                SUM(
                    CASE
                        WHEN stock.stock_actual > 0
                         AND stock.stock_actual <= 5
                            THEN 1
                        ELSE 0
                    END
                ),
                0
            ) AS productos_stock_bajo,

            COALESCE(
                SUM(
                    CASE
                        WHEN COALESCE(stock.stock_actual, 0) <= 0
                            THEN 1
                        ELSE 0
                    END
                ),
                0
            ) AS productos_sin_stock,

            COALESCE(
                SUM(
                    CASE
                        WHEN stock.stock_actual > 0
                         AND costo.costo_promedio IS NOT NULL
                            THEN stock.stock_actual * costo.costo_promedio
                        ELSE 0
                    END
                ),
                0
            ) AS valor_total_inventario,

            COALESCE(
                SUM(
                    CASE
                        WHEN stock.stock_actual > 0
                         AND costo.costo_promedio IS NULL
                            THEN 1
                        ELSE 0
                    END
                ),
                0
            ) AS productos_sin_costo
        ", false);

        $resumen = $resumenBuilder
            ->get()
            ->getRowArray();

        // -----------------------------------------------------
        // 7. DETALLE DE PRODUCTOS
        // -----------------------------------------------------

        $detalleBuilder = clone $builder;

        $detalleBuilder->orderBy('cp.nombre_categoria', 'ASC');
        $detalleBuilder->orderBy('p.nombre_producto', 'ASC');

        $productos = $detalleBuilder
            ->get()
            ->getResultArray();

        // -----------------------------------------------------
        // 8. VALOR POR CATEGORÍA
        // -----------------------------------------------------

        $categoriaBuilder = clone $builder;

        $categoriaBuilder->select("
            cp.nombre_categoria,

            COUNT(p.id_producto) AS total_productos,

            COALESCE(
                SUM(
                    CASE
                        WHEN stock.stock_actual > 0
                         AND costo.costo_promedio IS NOT NULL
                            THEN stock.stock_actual * costo.costo_promedio
                        ELSE 0
                    END
                ),
                0
            ) AS valor_inventario
        ", false);

        $categoriaBuilder->groupBy([
            'cp.id_categoria',
            'cp.nombre_categoria'
        ]);

        $categoriaBuilder->orderBy(
            'valor_inventario',
            'DESC'
        );

        $valorPorCategoria = $categoriaBuilder
            ->get()
            ->getResultArray();

        return [
            'categorias' => $categorias,
            'productos' => $productos,
            'resumen' => $resumen,
            'valorPorCategoria' => $valorPorCategoria,

            'buscar' => $buscar,
            'categoriaSeleccionada' => $categoria,
            'estadoSeleccionado' => $estado
        ];
    }

    // =========================================================
    // REPORTE DE COMPRAS
    // =========================================================

   
private function datosCompras(): array
{
    $db = \Config\Database::connect();

    // 1. FILTROS
    $desde = $this->obtenerFiltro('desde');
    $hasta = $this->obtenerFiltro('hasta');
    $estado = $this->obtenerFiltro('estado');
    $buscar = $this->obtenerFiltro('buscar');

    if (!$this->fechaValida($desde)) {
        $desde = '';
    }

    if (!$this->fechaValida($hasta)) {
        $hasta = '';
    }

    if (!in_array($estado, ['Pagada', 'Parcial', 'Pendiente'], true)) {
        $estado = '';
    }

    // Evitar un rango de fechas invertido.
    if ($desde !== '' && $hasta !== '' && $desde > $hasta) {
        $desde = '';
        $hasta = '';
    }

    // 2. CONSULTA BASE
    $builder = $db->table('compra c');

    $builder->join(
        'persona p',
        'p.id_persona = c.id_persona',
        'left'
    );

    $builder->join(
        "(SELECT
            id_compra,
            SUM(monto_pagado) AS total_pagado
          FROM pago_compra
          GROUP BY id_compra) pg",
        'pg.id_compra = c.id_compra',
        'left',
        false
    );

    if ($desde !== '') {
        $builder->where('c.fecha_compra >=', $desde);
    }

    if ($hasta !== '') {
        $builder->where('c.fecha_compra <=', $hasta);
    }

    // 3. APLICAR FILTROS DE ESTADO Y BÚSQUEDA
    $aplicarFiltros = function ($consulta) use ($estado, $buscar) {

        if ($estado === 'Pagada') {
            $consulta->where(
                'COALESCE(pg.total_pagado, 0) >= c.total',
                null,
                false
            );
        } elseif ($estado === 'Parcial') {
            $consulta->where(
                'COALESCE(pg.total_pagado, 0) > 0',
                null,
                false
            );

            $consulta->where(
                'COALESCE(pg.total_pagado, 0) < c.total',
                null,
                false
            );
        } elseif ($estado === 'Pendiente') {
            $consulta->where(
                'COALESCE(pg.total_pagado, 0) <= 0',
                null,
                false
            );
        }

        if ($buscar !== '') {
            $consulta->groupStart()
                ->like('p.nombre', $buscar)
                ->orLike('p.apellido', $buscar)
                ->orLike('p.razon_social', $buscar)
                ->orLike('p.ruc', $buscar)
                ->groupEnd();
        }

        return $consulta;
    };

    // 4. RESUMEN
    $resumenBuilder = clone $builder;

    $aplicarFiltros($resumenBuilder);

    $resumenBuilder->select("
        COUNT(c.id_compra) AS total_compras,

        COALESCE(SUM(c.total), 0) AS monto_total,

        COALESCE(
            SUM(COALESCE(pg.total_pagado, 0)),
            0
        ) AS total_pagado,

        COALESCE(
            SUM(
                GREATEST(
                    c.total - COALESCE(pg.total_pagado, 0),
                    0
                )
            ),
            0
        ) AS saldo_pendiente,

        COALESCE(
            SUM(
                CASE
                    WHEN COALESCE(pg.total_pagado, 0) >= c.total
                        THEN 1
                    ELSE 0
                END
            ),
            0
        ) AS compras_pagadas,

        COALESCE(
            SUM(
                CASE
                    WHEN COALESCE(pg.total_pagado, 0) > 0
                     AND COALESCE(pg.total_pagado, 0) < c.total
                        THEN 1
                    ELSE 0
                END
            ),
            0
        ) AS compras_parciales,

        COALESCE(
            SUM(
                CASE
                    WHEN COALESCE(pg.total_pagado, 0) <= 0
                        THEN 1
                    ELSE 0
                END
            ),
            0
        ) AS compras_pendientes
    ", false);

    $resumen = $resumenBuilder
        ->get()
        ->getRowArray();

    // 5. DETALLE DE COMPRAS
    $detalleBuilder = clone $builder;

    $detalleBuilder->select("
        c.id_compra,
        c.fecha_compra,
        c.total,

        COALESCE(
            (
                SELECT GROUP_CONCAT(
                    DISTINCT pr.nombre_producto
                    ORDER BY pr.nombre_producto
                    SEPARATOR ', '
                )
                FROM detalle_compra dc
                INNER JOIN producto pr
                    ON pr.id_producto = dc.id_producto
                WHERE dc.id_compra = c.id_compra
            ),
            'Sin productos registrados'
        ) AS productos_comprados,

        CASE
            WHEN p.id_persona IS NULL
                THEN 'Sin proveedor'

            WHEN p.tipo_persona = 'Juridica'
                THEN p.razon_social

            ELSE CONCAT_WS(' ', p.nombre, p.apellido)
        END AS proveedor,

        COALESCE(
            pg.total_pagado,
            0
        ) AS total_pagado,

        GREATEST(
            c.total - COALESCE(pg.total_pagado, 0),
            0
        ) AS saldo_pendiente,

        CASE
            WHEN COALESCE(pg.total_pagado, 0) >= c.total
                THEN 'Pagada'

            WHEN COALESCE(pg.total_pagado, 0) > 0
                THEN 'Parcial'

            ELSE 'Pendiente'
        END AS estado_pago
    ", false);

    $aplicarFiltros($detalleBuilder);

    $detalleBuilder->orderBy('c.fecha_compra', 'DESC');
    $detalleBuilder->orderBy('c.id_compra', 'DESC');

    $compras = $detalleBuilder
        ->get()
        ->getResultArray();

    return [
        'compras' => $compras,
        'resumen' => $resumen,
        'desde' => $desde,
        'hasta' => $hasta,
        'estadoSeleccionado' => $estado,
        'buscar' => $buscar
    ];
}


    // =========================================================
    // REPORTE DE VENTAS
    // =========================================================

    
private function datosVentas(): array
{
    $db = \Config\Database::connect();

    // -----------------------------------------------------
    // 1. FILTROS
    // -----------------------------------------------------

    $desde = $this->obtenerFiltro('desde');
    $hasta = $this->obtenerFiltro('hasta');
    $estado = $this->obtenerFiltro('estado');
    $buscar = $this->obtenerFiltro('buscar');

    if (!$this->fechaValida($desde)) {
        $desde = '';
    }

    if (!$this->fechaValida($hasta)) {
        $hasta = '';
    }

    if (!in_array($estado, ['Pagada', 'Parcial', 'Pendiente'], true)) {
        $estado = '';
    }

    if ($desde !== '' && $hasta !== '' && $desde > $hasta) {
        $desde = '';
        $hasta = '';
    }

    // -----------------------------------------------------
    // 2. CONSULTA BASE
    // -----------------------------------------------------

    $builder = $db->table('venta v');

    $builder->join(
        'persona p',
        'p.id_persona = v.id_persona'
    );

    $builder->join(
        'cuenta_cobrar cc',
        'cc.id_venta = v.id_venta',
        'left'
    );

    $builder->join(
        "(SELECT
            id_cuenta_cobrar,
            SUM(monto_pagado) AS total_pagado
          FROM pago_cuenta
          GROUP BY id_cuenta_cobrar) pg",
        'pg.id_cuenta_cobrar = cc.id_cuenta_cobrar',
        'left',
        false
    );

    if ($desde !== '') {
        $builder->where('v.fecha_venta >=', $desde);
    }

    if ($hasta !== '') {
        $builder->where('v.fecha_venta <=', $hasta);
    }

    // -----------------------------------------------------
    // 3. ESTADO REAL DE LA VENTA
    // -----------------------------------------------------

    $estadoRealSQL = "
        CASE
            WHEN cc.id_cuenta_cobrar IS NOT NULL
                AND cc.saldo_pendiente <= 0
                THEN 'Pagada'

            WHEN cc.id_cuenta_cobrar IS NOT NULL
                AND COALESCE(pg.total_pagado, 0) > 0
                AND cc.saldo_pendiente > 0
                THEN 'Parcial'

            WHEN cc.id_cuenta_cobrar IS NOT NULL
                THEN 'Pendiente'

            WHEN v.estado_pago = 'Pagado'
                THEN 'Pagada'

            ELSE 'Pendiente'
        END
    ";

    // -----------------------------------------------------
    // 4. APLICAR FILTROS
    // -----------------------------------------------------

    $aplicarFiltros = function ($consulta) use (
        $estado,
        $buscar,
        $estadoRealSQL,
        $db
    ) {

        if ($estado !== '') {
            $consulta->where(
                "($estadoRealSQL) = " . $db->escape($estado),
                null,
                false
            );
        }

        if ($buscar !== '') {
            $consulta->groupStart()
                ->like('p.nombre', $buscar)
                ->orLike('p.apellido', $buscar)
                ->orLike('p.cedula', $buscar)
                ->orLike(
                    "CONCAT_WS(' ', p.nombre, p.apellido)",
                    $buscar,
                    'both',
                    false
                )
                ->groupEnd();
        }

        return $consulta;
    };

    // -----------------------------------------------------
    // 5. RESUMEN
    // -----------------------------------------------------

    $resumenBuilder = clone $builder;

    $aplicarFiltros($resumenBuilder);

    $resumenBuilder->select("
        COUNT(v.id_venta) AS total_ventas,

        COALESCE(
            SUM(v.total),
            0
        ) AS monto_total,

        COALESCE(
            SUM(
                CASE
                    WHEN cc.id_cuenta_cobrar IS NOT NULL
                        THEN COALESCE(pg.total_pagado, 0)

                    WHEN v.estado_pago = 'Pagado'
                        THEN v.total

                    ELSE 0
                END
            ),
            0
        ) AS total_cobrado,

        COALESCE(
            SUM(
                CASE
                    WHEN cc.id_cuenta_cobrar IS NOT NULL
                        THEN GREATEST(cc.saldo_pendiente, 0)

                    WHEN v.estado_pago = 'Pagado'
                        THEN 0

                    ELSE v.total
                END
            ),
            0
        ) AS saldo_pendiente,

        COALESCE(
            SUM(
                CASE
                    WHEN ($estadoRealSQL) = 'Pagada'
                        THEN 1
                    ELSE 0
                END
            ),
            0
        ) AS ventas_pagadas,

        COALESCE(
            SUM(
                CASE
                    WHEN ($estadoRealSQL) = 'Parcial'
                        THEN 1
                    ELSE 0
                END
            ),
            0
        ) AS ventas_parciales,

        COALESCE(
            SUM(
                CASE
                    WHEN ($estadoRealSQL) = 'Pendiente'
                        THEN 1
                    ELSE 0
                END
            ),
            0
        ) AS ventas_pendientes
    ", false);

    $resumen = $resumenBuilder
        ->get()
        ->getRowArray();

    // -----------------------------------------------------
    // 6. DETALLE DE VENTAS
    // -----------------------------------------------------

    $detalleBuilder = clone $builder;

    $detalleBuilder->select("
        v.id_venta,
        v.fecha_venta,
        v.total,
        v.estado_pago,

        p.nombre,
        p.apellido,
        p.cedula,

        cc.id_cuenta_cobrar,

        COALESCE(
            pg.total_pagado,
            0
        ) AS total_abonado,

        CASE
            WHEN cc.id_cuenta_cobrar IS NOT NULL
                THEN COALESCE(pg.total_pagado, 0)

            WHEN v.estado_pago = 'Pagado'
                THEN v.total

            ELSE 0
        END AS total_cobrado,

        CASE
            WHEN cc.id_cuenta_cobrar IS NOT NULL
                THEN GREATEST(cc.saldo_pendiente, 0)

            WHEN v.estado_pago = 'Pagado'
                THEN 0

            ELSE v.total
        END AS saldo_pendiente,

        ($estadoRealSQL) AS estado_reporte
    ", false);

    $aplicarFiltros($detalleBuilder);

    $detalleBuilder->orderBy('v.fecha_venta', 'DESC');
    $detalleBuilder->orderBy('v.id_venta', 'DESC');

    $ventas = $detalleBuilder
        ->get()
        ->getResultArray();

    // -----------------------------------------------------
    // 7. DEVOLVER RESULTADOS
    // -----------------------------------------------------

    return [
        'ventas' => $ventas,
        'resumen' => $resumen,
        'desde' => $desde,
        'hasta' => $hasta,
        'estadoSeleccionado' => $estado,
        'buscar' => $buscar
    ];
}
}