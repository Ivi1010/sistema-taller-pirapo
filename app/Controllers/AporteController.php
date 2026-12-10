<?php

namespace App\Controllers;

/**
 * Controlador de aportes municipales.
 *
 * Gestiona la consulta y el registro de los aportes económicos otorgados
 * por la Municipalidad al taller de confección.
 */
class AporteController extends BaseController
{
    /**
     * Muestra el historial de aportes municipales y los totales acumulados.
     */
    public function index()
    {
        $db = \Config\Database::connect();

        $aportes = $db->table('aporte_municipal')
            ->orderBy('fecha_aporte', 'DESC')
            ->orderBy('id_aporte', 'DESC')
            ->get()
            ->getResultArray();

        $totalAportes = 0.0;

        foreach ($aportes as $aporte) {
            $totalAportes += (float) $aporte['monto'];
        }

        return view('finanzas/aportes/index', [
            'aportes'         => $aportes,
            'totalAportes'    => $totalAportes,
            'cantidadAportes' => count($aportes),
        ]);
    }

    /**
     * Muestra el formulario para registrar un nuevo aporte municipal.
     */
    public function crear()
    {
        return view('finanzas/aportes/crear');
    }

    /**
     * Valida la fecha y el monto en guaraníes (aceptando separadores de miles)
     * y registra el aporte municipal en la base de datos.
     */
    public function guardar()
    {
        $fecha = trim((string) $this->request->getPost('fecha_aporte'));
        $monto = parsear_monto_gs($this->request->getPost('monto'));
        $descripcion = trim((string) $this->request->getPost('descripcion'));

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

        if ($monto > 99999999.99) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El monto ingresado supera el límite permitido.');
        }

        $db = \Config\Database::connect();

        $resultado = $db->table('aporte_municipal')->insert([
            'fecha_aporte' => $fecha,
            'monto'        => round($monto, 2),
            'descripcion'  => $descripcion !== '' ? $descripcion : null,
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
