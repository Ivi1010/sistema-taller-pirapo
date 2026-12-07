<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->get('logueado') !== true) {
            return redirect()->to('/login')
                ->with('error', 'Debés iniciar sesión para acceder.');
        }

        $rol = session()->get('rol');

        if (empty($arguments)) {
            return null;
        }

        if (!in_array($rol, $arguments, true)) {
            return redirect()->to('/inicio')
                ->with('error', 'No tenés permisos para acceder a esta sección.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No se necesita realizar ninguna acción después.
    }
}
