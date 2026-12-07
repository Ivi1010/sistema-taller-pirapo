<?php

namespace App\Controllers;

class PagoCuentaController extends BaseController
{
   public function crear($id)
{
    $db = \Config\Database::connect();

    $cuenta = $db->table('cuenta_cobrar cc')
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
        ->where('cc.id_cuenta_cobrar', $id)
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
        'cuenta' => $cuenta
    ]);
}

    public function guardar()
{
    $db = \Config\Database::connect();

    $idCuenta = (int) $this->request->getPost('id_cuenta_cobrar');
    $montoIngresado = $this->request->getPost('monto_pagado');

    if (!is_numeric($montoIngresado) || (float) $montoIngresado <= 0) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Ingresá un monto válido.');
    }

    $montoPagado = round((float) $montoIngresado, 2);

    $cuenta = $db->table('cuenta_cobrar')
        ->where('id_cuenta_cobrar', $idCuenta)
        ->get()
        ->getRowArray();

    if (!$cuenta) {
        return redirect()->to(base_url('finanzas/cuentas-por-cobrar'))
            ->with('error', 'No se encontró la cuenta seleccionada.');
    }

    $saldoActual = round((float) $cuenta['saldo_pendiente'], 2);

    if ($saldoActual <= 0) {
        return redirect()->back()
            ->with('error', 'Esta cuenta ya está pagada.');
    }

    if ($montoPagado > $saldoActual) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'El pago no puede superar el saldo pendiente.');
    }

    $nuevoSaldo = round($saldoActual - $montoPagado, 2);

    $nuevoEstado = ($nuevoSaldo <= 0)
        ? 'Pagada'
        : 'Pendiente';

    // Estado correspondiente a la venta
    $nuevoEstadoVenta = ($nuevoSaldo <= 0)
        ? 'Pagado'
        : 'Parcial';

    $db->transBegin();

    // Registrar el pago realizado
    $db->table('pago_cuenta')->insert([
        'id_cuenta_cobrar' => $idCuenta,
        'fecha_pago' => date('Y-m-d'),
        'monto_pagado' => $montoPagado
    ]);

    // Actualizar el saldo y estado de la cuenta por cobrar
    $db->table('cuenta_cobrar')
        ->where('id_cuenta_cobrar', $idCuenta)
        ->update([
            'saldo_pendiente' => $nuevoSaldo,
            'estado' => $nuevoEstado
        ]);

    // Actualizar también el estado de la venta relacionada
    $db->table('venta')
        ->where('id_venta', $cuenta['id_venta'])
        ->update([
            'estado_pago' => $nuevoEstadoVenta
        ]);

    // Comprobar que todas las operaciones se hayan realizado
    if ($db->transStatus() === false) {
        $db->transRollback();

        return redirect()->back()
            ->with('error', 'No se pudo registrar el pago. Intentá nuevamente.');
    }

    $db->transCommit();

    return redirect()->to(base_url('finanzas/cuentas-por-cobrar'))
        ->with('mensaje', 'El pago se registró correctamente.');
}
}