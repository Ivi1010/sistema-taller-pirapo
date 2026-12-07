<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class UsuarioController extends BaseController
{
    // Mostrar usuarios registrados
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
            'usuarios' => $usuarios
        ]);
    }

    // Mostrar formulario para registrar usuario
    public function nuevo()
    {
        $roles = \Config\Database::connect()
            ->table('rol_acceso')
            ->orderBy('nombre_rol', 'ASC')
            ->get()
            ->getResultArray();

        return view('usuarios/nuevo', [
            'roles' => $roles
        ]);
    }

    // Registrar un nuevo usuario
    public function guardar()
    {
        $reglas = [
            'nombre_usuario' => [
                'rules' => 'required|min_length[4]|max_length[50]',
                'errors' => [
                    'required' => 'El nombre de usuario es obligatorio.',
                    'min_length' => 'Debe tener al menos 4 caracteres.',
                    'max_length' => 'No puede superar los 50 caracteres.'
                ]
            ],
            'contrasena' => [
                'rules' => 'required|min_length[8]',
                'errors' => [
                    'required' => 'La contraseña es obligatoria.',
                    'min_length' => 'Debe tener al menos 8 caracteres.'
                ]
            ],
            'id_rol_acceso' => [
                'rules' => 'required|integer',
                'errors' => [
                    'required' => 'Debés seleccionar un rol.',
                    'integer' => 'El rol seleccionado no es válido.'
                ]
            ]
        ];

        if (!$this->validate($reglas)) {
            return redirect()->back()
                ->withInput()
                ->with('errores', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();

        $nombre = trim($this->request->getPost('nombre_usuario'));
        $idRol = $this->request->getPost('id_rol_acceso');

        $duplicado = $db->table('usuario')
            ->where('nombre_usuario', $nombre)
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
            'contrasena' => password_hash(
                $this->request->getPost('contrasena'),
                PASSWORD_DEFAULT
            ),
            'id_rol_acceso' => $idRol,
            'estado' => 'Activo'
        ]);

        return redirect()->to('/usuarios')
            ->with('mensaje', 'El usuario fue registrado correctamente.');
    }

    // Mostrar formulario para editar usuario
    public function editar($id)
    {
        $db = \Config\Database::connect();

        $usuario = $db->table('usuario')
            ->where('id_usuario', $id)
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
            'roles' => $roles
        ]);
    }

    // Actualizar datos de usuario
    public function actualizar($id)
    {
        $db = \Config\Database::connect();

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
                'rules' => 'required|min_length[4]|max_length[50]',
                'errors' => [
                    'required' => 'El nombre de usuario es obligatorio.',
                    'min_length' => 'Debe tener al menos 4 caracteres.',
                    'max_length' => 'No puede superar los 50 caracteres.'
                ]
            ],
            'id_rol_acceso' => [
                'rules' => 'required|integer',
                'errors' => [
                    'required' => 'Debés seleccionar un rol.',
                    'integer' => 'El rol seleccionado no es válido.'
                ]
            ]
        ];

        if (!$this->validate($reglas)) {
            return redirect()->back()
                ->withInput()
                ->with('errores', $this->validator->getErrors());
        }

        $nombre = trim($this->request->getPost('nombre_usuario'));
        $idRol = $this->request->getPost('id_rol_acceso');

        $duplicado = $db->table('usuario')
            ->where('nombre_usuario', $nombre)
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

        // Evitar que se quite el último Administrador activo.
        $nuevoRol = $db->table('rol_acceso')
            ->where('id_rol_acceso', $idRol)
            ->get()
            ->getRowArray();

        if (
            $usuario['estado'] === 'Activo'
            && $usuario['id_rol_acceso'] != $idRol
            && !$this->hayOtroAdministradorActivo($id)
            && $nuevoRol['nombre_rol'] !== 'Administrador'
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'No podés quitar el rol de Administrador a la única cuenta administradora activa.');
        }

        (new UsuarioModel())->update($id, [
            'nombre_usuario' => $nombre,
            'id_rol_acceso' => $idRol
        ]);

        return redirect()->to('/usuarios')
            ->with('mensaje', 'Los datos del usuario fueron actualizados.');
    }

    // Activar o desactivar una cuenta
    public function cambiarEstado($id)
    {
        $db = \Config\Database::connect();

        $usuario = $db->table('usuario')
            ->where('id_usuario', $id)
            ->get()
            ->getRowArray();

        if (!$usuario) {
            return redirect()->to('/usuarios')
                ->with('error', 'El usuario no existe.');
        }

        // No permitir desactivar la propia cuenta.
        if (
            (int) $id === (int) session()->get('id_usuario')
            && $usuario['estado'] === 'Activo'
        ) {
            return redirect()->to('/usuarios')
                ->with('error', 'No podés desactivar tu propia cuenta.');
        }

        // Comprobar si es el último Administrador activo.
        if (
            $usuario['estado'] === 'Activo'
            && !$this->hayOtroAdministradorActivo($id)
        ) {
            $rol = $db->table('rol_acceso')
                ->where('id_rol_acceso', $usuario['id_rol_acceso'])
                ->get()
                ->getRowArray();

            if ($rol && $rol['nombre_rol'] === 'Administrador') {
                return redirect()->to('/usuarios')
                    ->with('error', 'No podés desactivar al único Administrador activo.');
            }
        }

        $nuevoEstado = $usuario['estado'] === 'Activo'
            ? 'Inactivo'
            : 'Activo';

        (new UsuarioModel())->update($id, [
            'estado' => $nuevoEstado
        ]);

        return redirect()->to('/usuarios')
            ->with(
                'mensaje',
                'La cuenta fue ' . strtolower($nuevoEstado) . ' correctamente.'
            );
    }

    // Comprobar que el rol exista
    private function rolExiste($idRol)
    {
        return \Config\Database::connect()
            ->table('rol_acceso')
            ->where('id_rol_acceso', $idRol)
            ->countAllResults() > 0;
    }

    // Comprobar si existe otro Administrador activo
    private function hayOtroAdministradorActivo($idExcluir)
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

    // Mostrar formulario para restablecer contraseña
    public function restablecer($id)
    {
        $usuario = (new UsuarioModel())->find($id);

        if (!$usuario) {
            return redirect()->to('/usuarios')
                ->with('error', 'El usuario no existe.');
        }

        return view('usuarios/restablecer', [
            'usuario' => $usuario
        ]);
    }

    // Guardar la nueva contraseña
    public function actualizarContrasena($id)
    {
        $modelo = new UsuarioModel();
        $usuario = $modelo->find($id);

        if (!$usuario) {
            return redirect()->to('/usuarios')
                ->with('error', 'El usuario no existe.');
        }

        $reglas = [
            'contrasena' => [
                'rules' => 'required|min_length[8]',
                'errors' => [
                    'required' => 'La nueva contraseña es obligatoria.',
                    'min_length' => 'La contraseña debe tener al menos 8 caracteres.'
                ]
            ],
            'confirmar_contrasena' => [
                'rules' => 'required|matches[contrasena]',
                'errors' => [
                    'required' => 'Debés confirmar la contraseña.',
                    'matches' => 'Las contraseñas no coinciden.'
                ]
            ]
        ];

        if (!$this->validate($reglas)) {
            return redirect()->back()
                ->withInput()
                ->with('errores', $this->validator->getErrors());
        }

        $modelo->update($id, [
            'contrasena' => password_hash(
                $this->request->getPost('contrasena'),
                PASSWORD_DEFAULT
            )
        ]);

        return redirect()->to('/usuarios')
            ->with('mensaje', 'La contraseña de ' . $usuario['nombre_usuario'] . ' fue restablecida correctamente.');
    }

}
