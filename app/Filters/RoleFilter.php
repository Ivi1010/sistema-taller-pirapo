<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

/**
 * Filtro de autorización y control de sesión por roles.
 *
 * Verifica antes de ejecutar cada ruta protegida que:
 * 1) Exista una sesión autenticada válida.
 * 2) La cuenta siga activa en la base de datos y conserve su rol actualizado.
 * 3) El rol de la cuenta esté autorizado para acceder al recurso solicitado.
 */
class RoleFilter implements FilterInterface
{
    /**
     * Valida sesión activa, estado del usuario y rol permitido antes del controlador.
     *
     * @param RequestInterface  $request   Petición HTTP entrante.
     * @param list<string>|null $arguments Lista de roles permitidos en la ruta.
     *
     * @return ResponseInterface|null Redirección en caso de acceso denegado o null para continuar.
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if ($session->get('logueado') !== true || empty($session->get('id_usuario'))) {
            return redirect()->to('/login')
                ->with('error', 'Debés iniciar sesión para acceder.');
        }

        // Verificar en base de datos que la cuenta siga activa y sincronizar su rol actual
        $db = Database::connect();
        $usuario = $db->table('usuario u')
            ->select('u.id_usuario, u.nombre_usuario, u.estado, u.id_rol_acceso, r.nombre_rol')
            ->join('rol_acceso r', 'r.id_rol_acceso = u.id_rol_acceso')
            ->where('u.id_usuario', (int) $session->get('id_usuario'))
            ->get()
            ->getRowArray();

        if (!$usuario || $usuario['estado'] !== 'Activo') {
            $session->destroy();

            return redirect()->to('/login')
                ->with('error', 'Tu sesión ya no está disponible o la cuenta fue desactivada.');
        }

        // Mantener sincronizados el rol y el nombre de usuario en la sesión
        $rol = $usuario['nombre_rol'];
        $session->set([
            'nombre_usuario' => $usuario['nombre_usuario'],
            'id_rol_acceso'  => $usuario['id_rol_acceso'],
            'rol'            => $rol,
        ]);

        if (empty($arguments)) {
            return null;
        }

        if (!in_array($rol, $arguments, true)) {
            return redirect()->to('/inicio')
                ->with('error', 'No tenés permisos para acceder a esta sección.');
        }

        return null;
    }

    /**
     * Acción posterior a la respuesta (sin modificaciones requeridas).
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No se necesita realizar ninguna acción después.
    }
}
