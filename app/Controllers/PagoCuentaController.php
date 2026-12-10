<?php

namespace App\Controllers;

/**
 * Controlador de cobros sobre cuentas por cobrar.
 *
 * Permite registrar abonos totales o parciales de deudas generadas por ventas
 * a crédito, actualizando de forma atómica el saldo pendiente y los estados
 * tanto de `cuenta_cobrar` como de `venta`.
 */
class PagoCuentaController extends BaseController
{
    /**
     * Muestra el formulario para registrar un cobro sobre una cuenta pendiente.
     *
     * @param int|string $id Identificador de la cuenta por cobrar.
     */
    public function crear($id)
    {
        $db = \Config\Database::connect();

        $cuenta = $db->table('cuenta_cobrar cc')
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
            ->where('cc.id_cuenta_cobrar', (int) $id)
            ->get()
            ->getRowArray();

        if (!$cuenta) {
            return redirect()->to(base_url('finanzas/cuentas-por-cobrar'))
                ->with('error', 'La cuenta seleccionada no existe.');
        }

        if ((float) $cuenta['saldo_pendiente'] <= 0) {
            return redirect()->to(base_url('finanzas/cuentas-por-cobrar'))
                ->with('error', 'Esta cuenta ya está pagada.');
        }

        return view('finanzas/cuentas_por_cobrar/pagar', [
            'cuenta' => $cuenta,
        ]);
    }

    /**
     * Valida el monto ingresado (en formato guaraníes), bloquea la cuenta dentro
     * de una transacción y registra el pago actualizando el saldo pendiente.
     */
    public function guardar()
    {
        $db = \Config\Database::connect();

        $idCuenta = (int) $this->request->getPost('id_cuenta_cobrar');
        $montoParsed = parsear_monto_gs($this->request->getPost('monto_pagado'));

        if ($idCuenta <= 0) {
            return redirect()->to(base_url('finanzas/cuentas-por-cobrar'))
                ->with('error', 'La cuenta seleccionada no es válida.');
        }

        if ($montoParsed === null || $montoParsed <= 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ingresá un monto válido mayor que cero.');
        }

        $montoPagado = round($montoParsed, 2);

        $db->transBegin();

        try {
            // Bloquear el registro de cuenta por cobrar para evitar pagos concurrentes
            $cuenta = $db->query(
                'SELECT * FROM cuenta_cobrar WHERE id_cuenta_cobrar = ? FOR UPDATE',
                [$idCuenta]
            )->getRowArray();

            if (!$cuenta) {
                $db->transRollback();

                return redirect()->to(base_url('finanzas/cuentas-por-cobrar'))
                    ->with('error', 'No se encontró la cuenta seleccionada.');
            }

            $saldoActual = round((float) $cuenta['saldo_pendiente'], 2);

            if ($saldoActual <= 0) {
                $db->transRollback();

                return redirect()->to(base_url('finanzas/cuentas-por-cobrar'))
                    ->with('error', 'Esta cuenta ya está pagada.');
            }

            if ($montoPagado > $saldoActual) {
                $db->transRollback();

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'El pago no puede superar el saldo pendiente de ' . formatear_gs($saldoActual) . '.');
            }

            $nuevoSaldo = round($saldoActual - $montoPagado, 2);
            $nuevoEstado = ($nuevoSaldo <= 0) ? 'Pagada' : 'Pendiente';
            $nuevoEstadoVenta = ($nuevoSaldo <= 0) ? 'Pagado' : 'Parcial';

            $db->table('pago_cuenta')->insert([
                'id_cuenta_cobrar' => $idCuenta,
                'fecha_pago'       => date('Y-m-d'),
                'monto_pagado'     => $montoPagado,
            ]);

            $db->table('cuenta_cobrar')
                ->where('id_cuenta_cobrar', $idCuenta)
                ->update([
                    'saldo_pendiente' => $nuevoSaldo,
                    'estado'          => $nuevoEstado,
                ]);

            $db->table('venta')
                ->where('id_venta', $cuenta['id_venta'])
                ->update([
                    'estado_pago' => $nuevoEstadoVenta,
                ]);

            if ($db->transStatus() === false) {
                $db->transRollback();

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'No se pudo registrar el pago. Intentá nuevamente.');
            }

            $db->transCommit();

            return redirect()->to(base_url('finanzas/cuentas-por-cobrar'))
                ->with('mensaje', 'El pago se registró correctamente.');
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Error al registrar pago de cuenta: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Ocurrió un error al registrar el pago. Intentá nuevamente.');
        }
    }
}
