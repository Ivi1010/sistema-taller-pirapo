<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

/**
 * Controlador de administración de usuarios del sistema.
 *
 * Exclusivo para el rol Administrador. Permite listar cuentas, registrar nuevas,
 * editar su nombre/rol, activar o desactivar accesos y restablecer contraseñas,
 * protegiendo siempre la existencia de al menos un Administrador activo.
 */
class UsuarioController extends BaseController
{
    /**
     * Muestra el listado de cuentas de usuario junto con su rol asignado.
     */
    public function index()
    {
        $db = \Config\Database::connect();

        $usuarios = $db->table('usuario')
            ->select('usuario.*, rol_acceso.nombre_rol')
            ->join(
                'rol_acceso',
                'rol_acceso.id_rol_acceso = usuario.id_rol_acceso'
            )
            ->orderBy('usuario.id_usuario', 'DESC')
            ->get()
            ->getResultArray();

        return view('usuarios/index', [
            'usuarios' => $usuarios,
        ]);
    }

    /**
     * Muestra el formulario para registrar una nueva cuenta de acceso.
     */
    public function nuevo()
    {
        $roles = \Config\Database::connect()
            ->table('rol_acceso')
            ->orderBy('nombre_rol', 'ASC')
            ->get()
            ->getResultArray();

        return view('usuarios/nuevo', [
            'roles' => $roles,
        ]);
    }

    /**
     * Valida los datos recibidos, verifica unicidad y crea el nuevo usuario
     * almacenando su contraseña con hash seguro (`PASSWORD_DEFAULT`).
     */
    public function guardar()
    {
        $reglas = [
            'nombre_usuario' => [
                'rules'  => 'required|min_length[4]|max_length[50]',
                'errors' => [
                    'required'   => 'El nombre de usuario es obligatorio.',
                    'min_length' => 'Debe tener al menos 4 caracteres.',
                    'max_length' => 'No puede superar los 50 caracteres.',
                ],
            ],
            'contrasena' => [
                'rules'  => 'required|min_length[8]',
                'errors' => [
                    'required'   => 'La contraseña es obligatoria.',
                    'min_length' => 'Debe tener al menos 8 caracteres.',
                ],
            ],
            'confirmar_contrasena' => [
                'rules'  => 'required|matches[contrasena]',
                'errors' => [
                    'required' => 'Debés confirmar la contraseña.',
                    'matches'  => 'Las contraseñas no coinciden.',
                ],
            ],
            'id_rol_acceso' => [
                'rules'  => 'required|integer',
                'errors' => [
                    'required' => 'Debés seleccionar un rol.',
                    'integer'  => 'El rol seleccionado no es válido.',
                ],
            ],
        ];

        if (!$this->validate($reglas)) {
            return redirect()->back()
                ->withInput()
                ->with('errores', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $nombre = trim((string) $this->request->getPost('nombre_usuario'));
        $idRol = (int) $this->request->getPost('id_rol_acceso');

        $duplicado = $db->table('usuario')
            ->where('LOWER(nombre_usuario) =', mb_strtolower($nombre, 'UTF-8'))
            ->countAllResults();

        if ($duplicado > 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Este nombre de usuario ya está registrado.');
        }

        if (!$this->rolExiste($idRol)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El rol seleccionado no existe.');
        }

        $modelo = new UsuarioModel();
        $modelo->insert([
            'nombre_usuario' => $nombre,
            'contrasena'     => password_hash(
                (string) $this->request->getPost('contrasena'),
                PASSWORD_DEFAULT
            ),
            'id_rol_acceso'  => $idRol,
            'estado'         => 'Activo',
        ]);

        return redirect()->to('/usuarios')
            ->with('mensaje', 'El usuario fue registrado correctamente.');
    }

    /**
     * Muestra el formulario para editar el nombre de usuario y el rol de una cuenta.
     */
    public function editar($id)
    {
        $db = \Config\Database::connect();
        $usuario = $db->table('usuario')
            ->where('id_usuario', (int) $id)
            ->get()
            ->getRowArray();

        if (!$usuario) {
            return redirect()->to('/usuarios')
                ->with('error', 'El usuario no existe.');
        }

        $roles = $db->table('rol_acceso')
            ->orderBy('nombre_rol', 'ASC')
            ->get()
            ->getResultArray();

        return view('usuarios/editar', [
            'usuario' => $usuario,
            'roles'   => $roles,
        ]);
    }

    /**
     * Actualiza los datos de la cuenta evitando duplicados y protegiendo al último Administrador activo.
     */
    public function actualizar($id)
    {
        $db = \Config\Database::connect();
        $id = (int) $id;

        $usuario = $db->table('usuario')
            ->where('id_usuario', $id)
            ->get()
            ->getRowArray();

        if (!$usuario) {
            return redirect()->to('/usuarios')
                ->with('error', 'El usuario no existe.');
        }

        $reglas = [
            'nombre_usuario' => [
                'rules'  => 'required|min_length[4]|max_length[50]',
                'errors' => [
                    'required'   => 'El nombre de usuario es obligatorio.',
                    'min_length' => 'Debe tener al menos 4 caracteres.',
                    'max_length' => 'No puede superar los 50 caracteres.',
                ],
            ],
            'id_rol_acceso' => [
                'rules'  => 'required|integer',
                'errors' => [
                    'required' => 'Debés seleccionar un rol.',
                    'integer'  => 'El rol seleccionado no es válido.',
                ],
            ],
        ];

        if (!$this->validate($reglas)) {
            return redirect()->back()
                ->withInput()
                ->with('errores', $this->validator->getErrors());
        }

        $nombre = trim((string) $this->request->getPost('nombre_usuario'));
        $idRol = (int) $this->request->getPost('id_rol_acceso');

        $duplicado = $db->table('usuario')
            ->where('LOWER(nombre_usuario) =', mb_strtolower($nombre, 'UTF-8'))
            ->where('id_usuario !=', $id)
            ->countAllResults();

        if ($duplicado > 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ese nombre de usuario ya pertenece a otra cuenta.');
        }

        if (!$this->rolExiste($idRol)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El rol seleccionado no existe.');
        }

        $nuevoRol = $db->table('rol_acceso')
            ->where('id_rol_acceso', $idRol)
            ->get()
            ->getRowArray();

        if (
            $usuario['estado'] === 'Activo'
            && (int) $usuario['id_rol_acceso'] !== $idRol
            && !$this->hayOtroAdministradorActivo($id)
            && ($nuevoRol['nombre_rol'] ?? '') !== 'Administrador'
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'No podés quitar el rol de Administrador a la única cuenta administradora activa.');
        }

        (new UsuarioModel())->update($id, [
            'nombre_usuario' => $nombre,
            'id_rol_acceso'  => $idRol,
        ]);

        // Si se modificó la cuenta propia en sesión, reflejar el cambio al instante
        if ($id === (int) session()->get('id_usuario')) {
            session()->set([
                'nombre_usuario' => $nombre,
                'id_rol_acceso'  => $idRol,
                'rol'            => $nuevoRol['nombre_rol'] ?? session()->get('rol'),
            ]);
        }

        return redirect()->to('/usuarios')
            ->with('mensaje', 'Los datos del usuario fueron actualizados.');
    }

    /**
     * Activa o desactiva una cuenta de usuario evitando bloquear la cuenta propia
     * o dejar el sistema sin administradores activos.
     */
    public function cambiarEstado($id)
    {
        $db = \Config\Database::connect();
        $id = (int) $id;

        $usuario = $db->table('usuario')
            ->where('id_usuario', $id)
            ->get()
            ->getRowArray();

        if (!$usuario) {
            return redirect()->to('/usuarios')
                ->with('error', 'El usuario no existe.');
        }

        if ($id === (int) session()->get('id_usuario') && $usuario['estado'] === 'Activo') {
            return redirect()->to('/usuarios')
                ->with('error', 'No podés desactivar tu propia cuenta.');
        }

        if ($usuario['estado'] === 'Activo' && !$this->hayOtroAdministradorActivo($id)) {
            $rol = $db->table('rol_acceso')
                ->where('id_rol_acceso', $usuario['id_rol_acceso'])
                ->get()
                ->getRowArray();

            if ($rol && $rol['nombre_rol'] === 'Administrador') {
                return redirect()->to('/usuarios')
                    ->with('error', 'No podés desactivar al único Administrador activo.');
            }
        }

        $nuevoEstado = $usuario['estado'] === 'Activo' ? 'Inactivo' : 'Activo';

        (new UsuarioModel())->update($id, [
            'estado' => $nuevoEstado,
        ]);

        return redirect()->to('/usuarios')
            ->with('mensaje', 'La cuenta fue ' . strtolower($nuevoEstado) . ' correctamente.');
    }

    /**
     * Verifica que el rol exista en `rol_acceso`.
     */
    private function rolExiste(int $idRol): bool
    {
        return \Config\Database::connect()
            ->table('rol_acceso')
            ->where('id_rol_acceso', $idRol)
            ->countAllResults() > 0;
    }

    /**
     * Comprueba si existe al menos otro usuario Administrador activo distinto del indicado.
     */
    private function hayOtroAdministradorActivo(int $idExcluir): bool
    {
        $db = \Config\Database::connect();

        return $db->table('usuario')
            ->join(
                'rol_acceso',
                'rol_acceso.id_rol_acceso = usuario.id_rol_acceso'
            )
            ->where('rol_acceso.nombre_rol', 'Administrador')
            ->where('usuario.estado', 'Activo')
            ->where('usuario.id_usuario !=', $idExcluir)
            ->countAllResults() > 0;
    }

    /**
     * Muestra el formulario para restablecer la contraseña de un usuario.
     */
    public function restablecer($id)
    {
        $usuario = (new UsuarioModel())->find((int) $id);

        if (!$usuario) {
            return redirect()->to('/usuarios')
                ->with('error', 'El usuario no existe.');
        }

        return view('usuarios/restablecer', [
            'usuario' => $usuario,
        ]);
    }

    /**
     * Valida y guarda la nueva contraseña cifrada para la cuenta seleccionada.
     */
    public function actualizarContrasena($id)
    {
        $modelo = new UsuarioModel();
        $usuario = $modelo->find((int) $id);

        if (!$usuario) {
            return redirect()->to('/usuarios')
                ->with('error', 'El usuario no existe.');
        }

        $reglas = [
            'contrasena' => [
                'rules'  => 'required|min_length[8]',
                'errors' => [
                    'required'   => 'La nueva contraseña es obligatoria.',
                    'min_length' => 'La contraseña debe tener al menos 8 caracteres.',
                ],
            ],
            'confirmar_contrasena' => [
                'rules'  => 'required|matches[contrasena]',
                'errors' => [
                    'required' => 'Debés confirmar la contraseña.',
                    'matches'  => 'Las contraseñas no coinciden.',
                ],
            ],
        ];

        if (!$this->validate($reglas)) {
            return redirect()->back()
                ->withInput()
                ->with('errores', $this->validator->getErrors());
        }

        $modelo->update((int) $id, [
            'contrasena' => password_hash(
                (string) $this->request->getPost('contrasena'),
                PASSWORD_DEFAULT
            ),
        ]);

        return redirect()->to('/usuarios')
            ->with('mensaje', 'La contraseña de ' . $usuario['nombre_usuario'] . ' fue restablecida correctamente.');
    }
}
