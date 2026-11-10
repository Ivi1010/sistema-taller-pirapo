<?php
namespace App\Controllers;

class CuentaCobrarController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $cuentas = $db->table('cuenta_cobrar cc')
            ->select('
                cc.id_cuenta_cobrar,
                cc.id_venta,
                cc.fecha_generacion,
                cc.monto_total,
                cc.saldo_pendiente,
                cc.estado,
                v.fecha_venta,
                p.nombre,
                p.apellido,
                p.cedula
            ')
            ->join('venta v', 'v.id_venta = cc.id_venta')
            ->join('persona p', 'p.id_persona = v.id_persona')
            ->orderBy('cc.fecha_generacion', 'DESC')
            ->get()
            ->getResultArray();

        // Calcular el total pendiente y la cantidad de cuentas
        $totalPendiente = 0;
        $cantidadPendientes = 0;

        foreach ($cuentas as $cuenta) {
            $saldo = (float) $cuenta['saldo_pendiente'];

            $totalPendiente += $saldo;

            if ($saldo > 0) {
                $cantidadPendientes++;
            }
        }

        // Enviar los datos a la vista
        $data = [
            'cuentas' => $cuentas,
            'totalPendiente' => $totalPendiente,
            'cantidadPendientes' => $cantidadPendientes
        ];

        return view('finanzas/cuentas_por_cobrar/index', $data);
    }
}
