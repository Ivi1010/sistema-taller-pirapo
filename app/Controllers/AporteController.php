<?php

namespace App\Controllers;

class AporteController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $aportes = $db->table('aporte_municipal')
            ->orderBy('fecha_aporte', 'DESC')
            ->orderBy('id_aporte', 'DESC')
            ->get()
            ->getResultArray();

        $totalAportes = 0;

        foreach ($aportes as $aporte) {
            $totalAportes += (float) $aporte['monto'];
        }

        $data = [
            'aportes' => $aportes,
            'totalAportes' => $totalAportes,
            'cantidadAportes' => count($aportes)
        ];

        return view('finanzas/aportes/index', $data);
    }

    public function crear()
    {
        return view('finanzas/aportes/crear');
    }

    public function guardar()
    {
        $fecha = $this->request->getPost('fecha_aporte');
        $monto = $this->request->getPost('monto');
        $descripcion = trim((string) $this->request->getPost('descripcion'));

        $fechaValida = false;

        if ($fecha) {
            $fechaObjeto = \DateTime::createFromFormat('!Y-m-d', $fecha);
            $fechaValida = $fechaObjeto &&
                $fechaObjeto->format('Y-m-d') === $fecha;
        }

        if (!$fechaValida) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ingresá una fecha válida.');
        }

        if (!is_numeric($monto) || (float) $monto <= 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El monto debe ser mayor que cero.');
        }

        $db = \Config\Database::connect();

        $resultado = $db->table('aporte_municipal')->insert([
            'fecha_aporte' => $fecha,
            'monto' => round((float) $monto, 2),
            'descripcion' => $descripcion !== '' ? $descripcion : null
        ]);

        if (!$resultado) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'No se pudo registrar el aporte.');
        }

        return redirect()->to(base_url('finanzas/aportes'))
            ->with('mensaje', 'El aporte municipal se registró correctamente.');
    }
}
