<?php

namespace App\Controllers;

/**
 * Controlador de gastos del taller.
 *
 * Permite consultar los gastos cubiertos con aportes municipales y registrar
 * nuevos gastos validando transaccionalmente que no excedan el saldo disponible
 * del aporte seleccionado.
 */
class GastoController extends BaseController
{
    /**
     * Muestra el resumen de aportes municipales, sus saldos y el historial de gastos.
     */
    public function index()
    {
        $db = \Config\Database::connect();

        // Obtener aportes municipales con su total gastado y saldo disponible
        $aportes = $db->table('aporte_municipal a')
            ->select("
                a.id_aporte,
                a.fecha_aporte,
                a.monto,
                COALESCE(SUM(g.monto), 0) AS total_gastado,
                (a.monto - COALESCE(SUM(g.monto), 0)) AS saldo_disponible
            ", false)
            ->join('gasto g', 'g.id_aporte = a.id_aporte', 'left')
            ->groupBy('a.id_aporte, a.fecha_aporte, a.monto')
            ->orderBy('a.fecha_aporte', 'DESC')
            ->get()
            ->getResultArray();

        $gastos = $db->table('gasto g')
            ->select('g.*, a.fecha_aporte, a.monto AS monto_aporte')
            ->join('aporte_municipal a', 'a.id_aporte = g.id_aporte')
            ->orderBy('g.fecha_gasto', 'DESC')
            ->orderBy('g.id_gasto', 'DESC')
            ->get()
            ->getResultArray();

        $totalAportes = 0.0;
        $totalGastos = 0.0;
        $saldoTotal = 0.0;

        foreach ($aportes as $aporte) {
            $totalAportes += (float) $aporte['monto'];
            $totalGastos += (float) $aporte['total_gastado'];
            $saldoTotal += (float) $aporte['saldo_disponible'];
        }

        return view('finanzas/gastos/index', [
            'aportes'        => $aportes,
            'gastos'         => $gastos,
            'totalAportes'   => $totalAportes,
            'totalGastos'    => $totalGastos,
            'saldoTotal'     => $saldoTotal,
            'cantidadGastos' => count($gastos),
        ]);
    }

    /**
     * Muestra el formulario para registrar un gasto cargando únicamente
     * los aportes que todavía poseen saldo disponible.
     */
    public function crear()
    {
        $db = \Config\Database::connect();

        $aportes = $db->table('aporte_municipal a')
            ->select("
                a.id_aporte,
                a.fecha_aporte,
                a.monto,
                COALESCE(SUM(g.monto), 0) AS total_gastado,
                (a.monto - COALESCE(SUM(g.monto), 0)) AS saldo_disponible
            ", false)
            ->join('gasto g', 'g.id_aporte = a.id_aporte', 'left')
            ->groupBy('a.id_aporte, a.fecha_aporte, a.monto')
            ->having('saldo_disponible >', 0)
            ->orderBy('a.fecha_aporte', 'DESC')
            ->get()
            ->getResultArray();

        return view('finanzas/gastos/crear', [
            'aportes' => $aportes,
        ]);
    }

    /**
     * Registra un gasto verificando el formato del monto en guaraníes, la fecha
     * y la disponibilidad real del aporte dentro de una transacción con bloqueo de fila.
     */
    public function guardar()
    {
        $idAporteRaw = trim((string) $this->request->getPost('id_aporte'));
        $fecha = trim((string) $this->request->getPost('fecha_gasto'));
        $monto = parsear_monto_gs($this->request->getPost('monto'));
        $descripcion = trim((string) $this->request->getPost('descripcion'));

        if (!ctype_digit($idAporteRaw) || (int) $idAporteRaw <= 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Seleccioná un aporte municipal válido.');
        }

        $idAporte = (int) $idAporteRaw;

        if (!fecha_valida_ymd($fecha)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ingresá una fecha válida.');
        }

        if ($monto === null || $monto <= 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El monto debe ser un importe válido mayor que cero.');
        }

        $monto = round($monto, 2);
        $db = \Config\Database::connect();

        try {
            $db->transBegin();

            // Bloquear la fila del aporte para evitar gastos simultáneos sobre el mismo saldo
            $aporte = $db->query(
                'SELECT * FROM aporte_municipal WHERE id_aporte = ? FOR UPDATE',
                [$idAporte]
            )->getRowArray();

            if (!$aporte) {
                $db->transRollback();

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'El aporte municipal seleccionado no existe.');
            }

            $resultado = $db->table('gasto')
                ->selectSum('monto', 'total_gastado')
                ->where('id_aporte', $idAporte)
                ->get()
                ->getRowArray();

            $totalGastado = (float) ($resultado['total_gastado'] ?? 0);
            $saldoDisponible = round((float) $aporte['monto'] - $totalGastado, 2);

            if ($saldoDisponible <= 0) {
                $db->transRollback();

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'El aporte seleccionado ya no tiene saldo disponible.');
            }

            if ($monto > $saldoDisponible) {
                $db->transRollback();

                return redirect()->back()
                    ->withInput()
                    ->with(
                        'error',
                        'El gasto supera el saldo disponible de ' . formatear_gs($saldoDisponible) . '.'
                    );
            }

            $insertado = $db->table('gasto')->insert([
                'id_aporte'   => $idAporte,
                'fecha_gasto' => $fecha,
                'descripcion' => $descripcion !== '' ? $descripcion : null,
                'monto'       => $monto,
            ]);

            if (!$insertado || $db->transStatus() === false) {
                $db->transRollback();

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'No se pudo registrar el gasto.');
            }

            $db->transCommit();

            return redirect()->to(base_url('finanzas/gastos'))
                ->with('mensaje', 'El gasto se registró correctamente.');
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Error al registrar gasto: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Ocurrió un error al registrar el gasto. Intentá nuevamente.');
        }
    }
}
