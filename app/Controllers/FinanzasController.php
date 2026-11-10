<?php

namespace App\Controllers;

class FinanzasController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // 1. Mensualidades efectivamente pagadas.
        $mensualidades = $db->table('pago_mensualidad')
            ->selectSum('monto_pagado', 'total')
            ->where('estado', 'Pagado')
            ->get()
            ->getRowArray();

        $totalMensualidades = (float) ($mensualidades['total'] ?? 0);

        // 2. Ventas pagadas directamente, sin cuenta por cobrar.
        // Se excluyen las ventas que tienen cuenta para evitar duplicar
        // sus importes con los pagos registrados en pago_cuenta.
        $ventas = $db->query("
            SELECT COALESCE(SUM(v.total), 0) AS total
            FROM venta v
            WHERE v.estado_pago = 'Pagado'
            AND NOT EXISTS (
                SELECT 1
                FROM cuenta_cobrar cc
                WHERE cc.id_venta = v.id_venta
            )
        ")->getRowArray();

        $totalVentas = (float) ($ventas['total'] ?? 0);

        // 3. Cobros registrados de cuentas por cobrar.
        $cobrosDeudas = $db->table('pago_cuenta')
            ->selectSum('monto_pagado', 'total')
            ->get()
            ->getRowArray();

        $totalCobrosDeudas = (float) ($cobrosDeudas['total'] ?? 0);

        // 4. Aportes municipales.
        $aportes = $db->table('aporte_municipal')
            ->selectSum('monto', 'total')
            ->get()
            ->getRowArray();

        $totalAportes = (float) ($aportes['total'] ?? 0);

        // 5. Pagos realizados a proveedores.
        $pagosCompras = $db->table('pago_compra')
            ->selectSum('monto_pagado', 'total')
            ->get()
            ->getRowArray();

        $totalPagosCompras = (float) ($pagosCompras['total'] ?? 0);

        // 6. Gastos registrados.
        $gastos = $db->table('gasto')
            ->selectSum('monto', 'total')
            ->get()
            ->getRowArray();

        $totalGastos = (float) ($gastos['total'] ?? 0);

        // 7. Cuentas pendientes de cobro.
        $cuentasPorCobrar = $db->table('cuenta_cobrar')
            ->selectSum('saldo_pendiente', 'total')
            ->where('saldo_pendiente >', 0)
            ->get()
            ->getRowArray();

        $totalPorCobrar = (float) ($cuentasPorCobrar['total'] ?? 0);

        // 8. Deudas pendientes con proveedores.
        $deudasProveedores = $db->query("
            SELECT COALESCE(
                SUM(c.total - COALESCE(p.total_pagado, 0)),
                0
            ) AS total
            FROM compra c
            LEFT JOIN (
                SELECT id_compra, SUM(monto_pagado) AS total_pagado
                FROM pago_compra
                GROUP BY id_compra
            ) p ON p.id_compra = c.id_compra
            WHERE c.total > COALESCE(p.total_pagado, 0)
        ")->getRowArray();

        $totalDeudasProveedores = (float) ($deudasProveedores['total'] ?? 0);

        // 9. Saldo de los aportes municipales.
        $saldoAportes = $totalAportes - $totalGastos;

        // 10. Totales generales.
        $totalIngresos =
            $totalMensualidades +
            $totalVentas +
            $totalCobrosDeudas +
            $totalAportes;

        $totalEgresos =
            $totalPagosCompras +
            $totalGastos;

        $saldoCaja = $totalIngresos - $totalEgresos;

        // 11. Datos para los gráficos del año actual.
        $anioActual = (int) date('Y');

        $movimientosMensuales = $db->query("
            SELECT
                MONTH(fecha) AS mes,
                SUM(ingreso) AS ingresos,
                SUM(egreso) AS egresos
            FROM (
                SELECT
                    fecha_pago AS fecha,
                    monto_pagado AS ingreso,
                    0 AS egreso
                FROM pago_mensualidad
                WHERE estado = 'Pagado'
                AND YEAR(fecha_pago) = ?

                UNION ALL

                SELECT
                    v.fecha_venta AS fecha,
                    v.total AS ingreso,
                    0 AS egreso
                FROM venta v
                WHERE v.estado_pago = 'Pagado'
                AND YEAR(v.fecha_venta) = ?
                AND NOT EXISTS (
                    SELECT 1
                    FROM cuenta_cobrar cc
                    WHERE cc.id_venta = v.id_venta
                )

                UNION ALL

                SELECT
                    fecha_pago AS fecha,
                    monto_pagado AS ingreso,
                    0 AS egreso
                FROM pago_cuenta
                WHERE YEAR(fecha_pago) = ?

                UNION ALL

                SELECT
                    fecha_aporte AS fecha,
                    monto AS ingreso,
                    0 AS egreso
                FROM aporte_municipal
                WHERE YEAR(fecha_aporte) = ?

                UNION ALL

                SELECT
                    fecha_pago AS fecha,
                    0 AS ingreso,
                    monto_pagado AS egreso
                FROM pago_compra
                WHERE YEAR(fecha_pago) = ?

                UNION ALL

                SELECT
                    fecha_gasto AS fecha,
                    0 AS ingreso,
                    monto AS egreso
                FROM gasto
                WHERE YEAR(fecha_gasto) = ?

            ) AS movimientos
            GROUP BY MONTH(fecha)
            ORDER BY MONTH(fecha)
        ", [
            $anioActual,
            $anioActual,
            $anioActual,
            $anioActual,
            $anioActual,
            $anioActual
        ])->getResultArray();

        // Se preparan los doce meses, incluso los que no tienen movimientos.
        $nombresMeses = [
            'Enero', 'Febrero', 'Marzo', 'Abril',
            'Mayo', 'Junio', 'Julio', 'Agosto',
            'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
        ];

        $ingresosPorMes = array_fill(1, 12, 0);
        $egresosPorMes = array_fill(1, 12, 0);

        foreach ($movimientosMensuales as $movimiento) {
            $mes = (int) $movimiento['mes'];

            if ($mes >= 1 && $mes <= 12) {
                $ingresosPorMes[$mes] = (float) $movimiento['ingresos'];
                $egresosPorMes[$mes] = (float) $movimiento['egresos'];
            }
        }

        // 12. Datos preparados para Chart.js.
        $datosMensuales = [
            'meses' => array_values($nombresMeses),
            'ingresos' => array_values($ingresosPorMes),
            'egresos' => array_values($egresosPorMes)
        ];

        $datosIngresos = [
            'Mensualidades' => $totalMensualidades,
            'Ventas directas' => $totalVentas,
            'Cobros de deudas' => $totalCobrosDeudas,
            'Aportes municipales' => $totalAportes
        ];

        $datosEgresos = [
            'Pagos a proveedores' => $totalPagosCompras,
            'Gastos del taller' => $totalGastos
        ];

        $data = [
            'totalMensualidades' => $totalMensualidades,
            'totalVentas' => $totalVentas,
            'totalCobrosDeudas' => $totalCobrosDeudas,
            'totalAportes' => $totalAportes,
            'totalPagosCompras' => $totalPagosCompras,
            'totalGastos' => $totalGastos,
            'totalIngresos' => $totalIngresos,
            'totalEgresos' => $totalEgresos,
            'saldoCaja' => $saldoCaja,
            'totalPorCobrar' => $totalPorCobrar,
            'totalDeudasProveedores' => $totalDeudasProveedores,
            'saldoAportes' => $saldoAportes,

            // Datos para los gráficos.
            'anioActual' => $anioActual,
            'datosMensuales' => $datosMensuales,
            'datosIngresos' => $datosIngresos,
            'datosEgresos' => $datosEgresos
        ];

        return view('finanzas/index', $data);
    }
}
