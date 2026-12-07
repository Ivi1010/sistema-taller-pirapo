<?php

namespace App\Controllers;

class GastoController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // Obtener aportes municipales con sus gastos y saldos.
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

        // Obtener historial general de gastos.
        $gastos = $db->table('gasto g')
            ->select('g.*, a.fecha_aporte, a.monto AS monto_aporte')
            ->join('aporte_municipal a', 'a.id_aporte = g.id_aporte')
            ->orderBy('g.fecha_gasto', 'DESC')
            ->orderBy('g.id_gasto', 'DESC')
            ->get()
            ->getResultArray();

        $totalAportes = 0;
        $totalGastos = 0;
        $saldoTotal = 0;

        foreach ($aportes as $aporte) {
            $totalAportes += (float) $aporte['monto'];
            $totalGastos += (float) $aporte['total_gastado'];
            $saldoTotal += (float) $aporte['saldo_disponible'];
        }

        $data = [
            'aportes' => $aportes,
            'gastos' => $gastos,
            'totalAportes' => $totalAportes,
            'totalGastos' => $totalGastos,
            'saldoTotal' => $saldoTotal,
            'cantidadGastos' => count($gastos)
        ];

        return view('finanzas/gastos/index', $data);
    }


    public function crear()
    {
        $db = \Config\Database::connect();

        // Obtener aportes que todavía tienen saldo disponible.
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
            'aportes' => $aportes
        ]);
    }


    public function guardar()
    {
        $idAporte = $this->request->getPost('id_aporte');
        $fecha = $this->request->getPost('fecha_gasto');
        $monto = $this->request->getPost('monto');
        $descripcion = trim((string) $this->request->getPost('descripcion'));

        // Validar el aporte seleccionado.
        if (
            !is_numeric($idAporte) ||
            (int) $idAporte <= 0 ||
            (string) (int) $idAporte !== (string) $idAporte
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Seleccioná un aporte municipal válido.');
        }

        // Validar la fecha.
        $fechaValida = false;

        if (is_string($fecha)) {
            $fechaObjeto = \DateTime::createFromFormat('!Y-m-d', $fecha);

            $fechaValida = $fechaObjeto &&
                $fechaObjeto->format('Y-m-d') === $fecha;
        }

        if (!$fechaValida) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ingresá una fecha válida.');
        }

        // Validar el monto.
        if (!is_numeric($monto) || (float) $monto <= 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El monto debe ser mayor que cero.');
        }

        $monto = round((float) $monto, 2);

        $db = \Config\Database::connect();

        try {

            // Iniciar transacción.
            $db->transBegin();

            // Bloquear el aporte durante la operación.
            $aporte = $db->query(
                'SELECT * FROM aporte_municipal WHERE id_aporte = ? FOR UPDATE',
                [(int) $idAporte]
            )->getRowArray();

            if (!$aporte) {
                $db->transRollback();

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'El aporte municipal seleccionado no existe.');
            }

            // Calcular el total gastado del aporte.
            $resultado = $db->table('gasto')
                ->selectSum('monto', 'total_gastado')
                ->where('id_aporte', (int) $idAporte)
                ->get()
                ->getRowArray();

            $totalGastado = (float) ($resultado['total_gastado'] ?? 0);

            $saldoDisponible = (float) $aporte['monto'] - $totalGastado;

            // Verificar que exista saldo disponible.
            if ($saldoDisponible <= 0) {
                $db->transRollback();

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'El aporte seleccionado ya no tiene saldo disponible.');
            }

            // Impedir que el gasto supere el saldo.
            if ($monto > $saldoDisponible) {
                $db->transRollback();

                return redirect()->back()
                    ->withInput()
                    ->with(
                        'error',
                        'El gasto supera el saldo disponible de G. ' .
                        number_format(max(0, $saldoDisponible), 0, ',', '.') . '.'
                    );
            }

            // Registrar el gasto.
            $insertado = $db->table('gasto')->insert([
                'id_aporte' => (int) $idAporte,
                'fecha_gasto' => $fecha,
                'descripcion' => $descripcion !== '' ? $descripcion : null,
                'monto' => $monto
            ]);

            // Verificar la inserción.
            if (!$insertado || $db->transStatus() === false) {
                $db->transRollback();

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'No se pudo registrar el gasto.');
            }

            // Confirmar la transacción.
            $db->transCommit();

            return redirect()->to(base_url('finanzas/gastos'))
                ->with('mensaje', 'El gasto se registró correctamente.');

        } catch (\Throwable $e) {

            // Revertir la operación ante cualquier excepción.
            $db->transRollback();

            log_message('error', 'Error al registrar gasto: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Ocurrió un error al registrar el gasto. Intentá nuevamente.');
        }
    }
}
