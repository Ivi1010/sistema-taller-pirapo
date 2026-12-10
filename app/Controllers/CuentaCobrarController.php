<?php

namespace App\Controllers;

/**
 * Controlador de cuentas por cobrar.
 *
 * Lista las cuentas generadas por ventas a crédito, mostrando su monto total,
 * saldo pendiente y el total general adeudado por los clientes.
 */
class CuentaCobrarController extends BaseController
{
    /**
     * Muestra el listado de cuentas por cobrar y los indicadores resumen.
     */
    public function index()
    {
        $db = \Config\Database::connect();

        $cuentas = $db->table('cuenta_cobrar cc')
            ->select("
                cc.id_cuenta_cobrar,
                cc.id_venta,
                cc.fecha_generacion,
                cc.monto_total,
                cc.saldo_pendiente,
                cc.estado,
                v.fecha_venta,
                CASE
                    WHEN p.tipo_persona = 'Juridica' THEN p.razon_social
                    ELSE CONCAT_WS(' ', p.nombre, p.apellido)
                END AS nombre_cliente,
                p.nombre,
                p.apellido,
                p.cedula,
                p.ruc,
                p.tipo_persona
            ", false)
            ->join('venta v', 'v.id_venta = cc.id_venta')
            ->join('persona p', 'p.id_persona = v.id_persona')
            ->orderBy('cc.fecha_generacion', 'DESC')
            ->orderBy('cc.id_cuenta_cobrar', 'DESC')
            ->get()
            ->getResultArray();

        $totalPendiente = 0.0;
        $cantidadPendientes = 0;

        foreach ($cuentas as $cuenta) {
            $saldo = (float) $cuenta['saldo_pendiente'];
            $totalPendiente += $saldo;

            if ($saldo > 0) {
                $cantidadPendientes++;
            }
        }

        return view('finanzas/cuentas_por_cobrar/index', [
            'cuentas'            => $cuentas,
            'totalPendiente'     => $totalPendiente,
            'cantidadPendientes' => $cantidadPendientes,
        ]);
    }
}
