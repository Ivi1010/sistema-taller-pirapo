<?php

namespace App\Controllers;

use App\Models\CursoModel;
use App\Models\InscripcionModel;
use App\Models\PersonaModel;
use App\Models\PersonaRolModel;
use App\Models\RolModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

/**
 * Controlador del módulo de personas.
 *
 * Gestiona personas físicas y jurídicas (alumnas, clientes y proveedores),
 * aplicando control estricto de permisos por rol:
 * - El Administrador puede gestionar cualquier tipo de persona y rol.
 * - La Encargada de Alumnas únicamente puede registrar y editar alumnas (personas físicas).
 * - La Encargada de Ventas únicamente puede registrar y editar clientes.
 */
class Personas extends BaseController
{
    protected $personaModel;
    protected $rolModel;
    protected $personaRolModel;
    protected $cursoModel;
    protected $inscripcionModel;

    public function __construct()
    {
        $this->personaModel = new PersonaModel();
        $this->rolModel = new RolModel();
        $this->personaRolModel = new PersonaRolModel();
        $this->cursoModel = new CursoModel();
        $this->inscripcionModel = new InscripcionModel();
    }

    // ==========================================
    // CONTROL DE ACCESO Y UTILIDADES
    // ==========================================

    private function esAdministrador(): bool
    {
        return session()->get('rol') === 'Administrador';
    }

    private function esEncargadaAlumnas(): bool
    {
        return session()->get('rol') === 'Encargada de Alumnas';
    }

    private function esEncargadaVentas(): bool
    {
        return session()->get('rol') === 'Encargada de Ventas';
    }

    private function accesoDenegado()
    {
        return redirect()->to('/personas')
            ->with('error', 'No tenés permisos para realizar esta acción.');
    }

    /**
     * Comprueba si una persona tiene asignado un rol específico (Alumna / Cliente).
     */
    private function tieneRol(int $idPersona, string $nombreRol): bool
    {
        $rol = $this->rolModel->where('nombre_rol', $nombreRol)->first();
        if (!isset($rol['id_rol'])) {
            return false;
        }

        return $this->personaRolModel
            ->where('id_persona', $idPersona)
            ->where('id_rol', (int) $rol['id_rol'])
            ->first() !== null;
    }

    /**
     * Comprueba si una persona tiene asignado el rol de Alumna.
     */
    private function esAlumna(int $idPersona): bool
    {
        return $this->tieneRol($idPersona, 'Alumna');
    }

    /**
     * Comprueba si una persona tiene asignado el rol de Cliente.
     */
    private function esCliente(int $idPersona): bool
    {
        return $this->tieneRol($idPersona, 'Cliente');
    }

    /**
     * Obtiene el ID de un rol en la tabla `rol` por su nombre.
     */
    private function obtenerIdRolPorNombre(string $nombreRol): ?int
    {
        $rol = $this->rolModel->where('nombre_rol', $nombreRol)->first();

        return isset($rol['id_rol']) ? (int) $rol['id_rol'] : null;
    }

    /**
     * Obtiene el ID del rol Alumna en la tabla `rol`.
     */
    private function obtenerIdRolAlumna(): ?int
    {
        return $this->obtenerIdRolPorNombre('Alumna');
    }

    // ==========================================
    // LISTADO DE PERSONAS
    // ==========================================

    /**
     * Muestra el listado completo de personas con sus roles y datos de inscripción.
     */
    public function index()
    {
        $builder = $this->personaModel
            ->select('
                persona.*,
                GROUP_CONCAT(DISTINCT rol.nombre_rol SEPARATOR ", ") AS roles,
                MAX(curso.nombre_curso) AS nombre_curso,
                MAX(inscripcion.estado) AS estado_inscripcion
            ')
            ->join('persona_rol', 'persona_rol.id_persona = persona.id_persona', 'left')
            ->join('rol', 'rol.id_rol = persona_rol.id_rol', 'left')
            ->join('inscripcion', 'inscripcion.id_persona = persona.id_persona', 'left')
            ->join('curso', 'curso.id_curso = inscripcion.id_curso', 'left')
            ->groupBy('persona.id_persona')
            ->orderBy('persona.id_persona', 'DESC');

        if ($this->esEncargadaAlumnas()) {
            $builder->having('FIND_IN_SET("Alumna", REPLACE(COALESCE(roles, ""), ", ", ",")) >', 0);
        } elseif ($this->esEncargadaVentas()) {
            $builder->having('FIND_IN_SET("Cliente", REPLACE(COALESCE(roles, ""), ", ", ",")) >', 0);
        }

        $personas = $builder->findAll();

        return view('personas/index', [
            'personas' => $personas,
        ]);
    }

    // ==========================================
    // FORMULARIO NUEVA PERSONA
    // ==========================================

    /**
     * Muestra el formulario de alta adaptado a los permisos del rol en sesión.
     */
    public function nueva()
    {
        if ($this->esEncargadaAlumnas()) {
            $roles = $this->rolModel->where('nombre_rol', 'Alumna')->findAll();
        } elseif ($this->esEncargadaVentas()) {
            $roles = $this->rolModel->where('nombre_rol', 'Cliente')->findAll();
        } else {
            $roles = $this->rolModel->findAll();
        }

        return view('personas/nueva', [
            'roles'  => $roles,
            'cursos' => $this->cursoModel->orderBy('nombre_curso', 'ASC')->findAll(),
        ]);
    }

    // ==========================================
    // GUARDAR PERSONA
    // ==========================================

    /**
     * Valida los datos personales o empresariales, verifica duplicados de cédula/RUC,
     * asigna roles y crea la inscripción cuando corresponde a una alumna.
     */
    public function guardar()
    {
        $tipoPersona = $this->request->getPost('tipo_persona');

        if ($this->esEncargadaAlumnas()) {
            if ($tipoPersona !== 'Fisica') {
                return $this->accesoDenegado();
            }

            $idRolAlumna = $this->obtenerIdRolAlumna();

            if ($idRolAlumna === null) {
                return redirect()->back()->withInput()
                    ->with('error', 'No se encontró el rol Alumna.');
            }

            $roles = [$idRolAlumna];
        } elseif ($this->esEncargadaVentas()) {
            $idRolCliente = $this->obtenerIdRolPorNombre('Cliente');

            if ($idRolCliente === null) {
                return redirect()->back()->withInput()
                    ->with('error', 'No se encontró el rol Cliente.');
            }

            $roles = [$idRolCliente];
        } else {
            if (!$this->esAdministrador()) {
                return $this->accesoDenegado();
            }

            $roles = $this->request->getPost('roles') ?? [];

            if (!is_array($roles)) {
                $roles = [];
            }
        }

        if (!in_array($tipoPersona, ['Fisica', 'Juridica'], true)) {
            return redirect()->back()->withInput()
                ->with('error', 'Seleccioná un tipo de persona válido.');
        }

        if (empty($roles)) {
            return redirect()->back()->withInput()
                ->with('error', 'Debés seleccionar al menos un rol para la persona.');
        }

        $telefono = trim((string) ($this->request->getPost('telefono') ?? ''));
        $direccion = trim((string) ($this->request->getPost('direccion') ?? ''));

        if (mb_strlen($telefono, 'UTF-8') > 20) {
            return redirect()->back()->withInput()
                ->with('error', 'El teléfono no puede superar los 20 caracteres.');
        }

        if (mb_strlen($direccion, 'UTF-8') > 100) {
            return redirect()->back()->withInput()
                ->with('error', 'La dirección no puede superar los 100 caracteres.');
        }

        $datos = [
            'tipo_persona' => $tipoPersona,
            'cedula'       => null,
            'nombre'       => null,
            'apellido'     => null,
            'razon_social' => null,
            'ruc'          => null,
            'telefono'     => $telefono !== '' ? $telefono : null,
            'direccion'    => $direccion !== '' ? $direccion : null,
        ];

        if ($tipoPersona === 'Fisica') {
            $datos['cedula'] = trim((string) ($this->request->getPost('cedula') ?? ''));
            $datos['nombre'] = trim((string) ($this->request->getPost('nombre') ?? ''));
            $datos['apellido'] = trim((string) ($this->request->getPost('apellido') ?? ''));

            if ($datos['cedula'] === '' || $datos['nombre'] === '' || $datos['apellido'] === '') {
                return redirect()->back()->withInput()
                    ->with('error', 'Completá la cédula, el nombre y el apellido.');
            }

            if (mb_strlen($datos['cedula'], 'UTF-8') > 20 || mb_strlen($datos['nombre'], 'UTF-8') > 50 || mb_strlen($datos['apellido'], 'UTF-8') > 50) {
                return redirect()->back()->withInput()
                    ->with('error', 'Verificá la longitud de la cédula, nombre y apellido.');
            }

            if ($this->personaModel->where('cedula', $datos['cedula'])->first()) {
                return redirect()->back()->withInput()
                    ->with('error', 'Ya existe una persona registrada con ese número de cédula.');
            }
        } else {
            $datos['razon_social'] = trim((string) ($this->request->getPost('razon_social') ?? ''));
            $ruc = trim((string) ($this->request->getPost('ruc') ?? ''));
            $datos['ruc'] = $ruc !== '' ? $ruc : null;

            if ($datos['razon_social'] === '') {
                return redirect()->back()->withInput()
                    ->with('error', 'Ingresá la razón social de la empresa.');
            }

            if (mb_strlen($datos['razon_social'], 'UTF-8') > 150 || ($datos['ruc'] !== null && mb_strlen($datos['ruc'], 'UTF-8') > 20)) {
                return redirect()->back()->withInput()
                    ->with('error', 'Verificá la longitud de la razón social o del RUC.');
            }

            if ($datos['ruc'] !== null && $this->personaModel->where('ruc', $datos['ruc'])->first()) {
                return redirect()->back()->withInput()
                    ->with('error', 'Ya existe una empresa registrada con ese número de RUC.');
            }
        }

        // Validar datos de inscripción antes de iniciar transacción si corresponde rol Alumna
        $incluyeAlumna = false;
        $rolesValidos = [];

        foreach ($roles as $idRol) {
            if (!ctype_digit((string) $idRol)) {
                continue;
            }

            $rol = $this->rolModel->find((int) $idRol);

            if (!$rol) {
                continue;
            }

            if ($tipoPersona === 'Juridica' && strtolower($rol['nombre_rol']) === 'alumna') {
                continue;
            }

            $rolesValidos[] = $rol;

            if ($tipoPersona === 'Fisica' && strtolower($rol['nombre_rol']) === 'alumna') {
                $incluyeAlumna = true;
            }
        }

        if (empty($rolesValidos)) {
            return redirect()->back()->withInput()
                ->with('error', 'Seleccioná al menos un rol válido compatible con el tipo de persona.');
        }

        $idCurso = $this->request->getPost('id_curso');
        $fechaInscripcion = trim((string) $this->request->getPost('fecha_inscripcion'));
        $estadoInscripcion = $this->request->getPost('estado_inscripcion') ?: 'Activa';

        if (!in_array($estadoInscripcion, ['Activa', 'Inactiva'], true)) {
            $estadoInscripcion = 'Activa';
        }

        if ($incluyeAlumna && !empty($idCurso)) {
            if (!ctype_digit((string) $idCurso) || !$this->cursoModel->find((int) $idCurso)) {
                return redirect()->back()->withInput()
                    ->with('error', 'El curso seleccionado para la inscripción no existe.');
            }

            if (!fecha_valida_ymd($fechaInscripcion)) {
                return redirect()->back()->withInput()
                    ->with('error', 'Ingresá una fecha de inscripción válida.');
            }
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $idPersona = $this->personaModel->insert($datos, true);

            if (!$idPersona) {
                throw new \Exception('No se pudo registrar la persona.');
            }

            foreach ($rolesValidos as $rol) {
                $this->personaRolModel->insert([
                    'id_persona' => $idPersona,
                    'id_rol'     => $rol['id_rol'],
                ]);
            }

            if ($incluyeAlumna && !empty($idCurso) && fecha_valida_ymd($fechaInscripcion)) {
                $this->inscripcionModel->insert([
                    'id_persona'        => $idPersona,
                    'id_curso'          => (int) $idCurso,
                    'fecha_inscripcion' => $fechaInscripcion,
                    'estado'            => $estadoInscripcion,
                ]);
            }

            if ($db->transStatus() === false) {
                throw new \Exception('No se pudo completar el registro de la persona.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Error al registrar persona: ' . $e->getMessage());

            return redirect()->back()->withInput()
                ->with('error', 'No se pudo registrar la persona. Verificá que los datos no estén duplicados.');
        }

        return redirect()->to('/personas')
            ->with('mensaje', 'Persona registrada correctamente.');
    }

    // ==========================================
    // EDITAR PERSONA
    // ==========================================

    /**
     * Muestra el formulario de edición verificando permisos según el rol activo.
     */
    public function editar($id)
    {
        $id = (int) $id;
        $persona = $this->personaModel->find($id);

        if (!$persona) {
            return redirect()->to('/personas')
                ->with('error', 'La persona solicitada no existe.');
        }

        if ($this->esEncargadaAlumnas() && !$this->esAlumna($id)) {
            return $this->accesoDenegado();
        }

        if ($this->esEncargadaVentas() && !$this->esCliente($id)) {
            return $this->accesoDenegado();
        }

        if (!$this->esAdministrador() && !$this->esEncargadaAlumnas() && !$this->esEncargadaVentas()) {
            return $this->accesoDenegado();
        }

        $rolesPersona = $this->personaRolModel->where('id_persona', $id)->findAll();
        $inscripcion = $this->inscripcionModel->where('id_persona', $id)->first();

        if ($this->esEncargadaAlumnas()) {
            $roles = $this->rolModel->where('nombre_rol', 'Alumna')->findAll();
        } elseif ($this->esEncargadaVentas()) {
            $roles = $this->rolModel->where('nombre_rol', 'Cliente')->findAll();
        } else {
            $roles = $this->rolModel->findAll();
        }

        return view('personas/editar', [
            'persona'      => $persona,
            'roles'        => $roles,
            'rolesPersona' => $rolesPersona,
            'cursos'       => $this->cursoModel->orderBy('nombre_curso', 'ASC')->findAll(),
            'inscripcion'  => $inscripcion,
        ]);
    }

    // ==========================================
    // ACTUALIZAR PERSONA
    // ==========================================

    /**
     * Valida y actualiza los datos de una persona, sus roles (si es Administrador)
     * y su inscripción académica dentro de una transacción.
     */
    public function actualizar($id)
    {
        $id = (int) $id;
        $persona = $this->personaModel->find($id);

        if (!$persona) {
            return redirect()->to('/personas')
                ->with('error', 'La persona solicitada no existe.');
        }

        if ($this->esEncargadaAlumnas() && !$this->esAlumna($id)) {
            return $this->accesoDenegado();
        }

        if ($this->esEncargadaVentas() && !$this->esCliente($id)) {
            return $this->accesoDenegado();
        }

        if (!$this->esAdministrador() && !$this->esEncargadaAlumnas() && !$this->esEncargadaVentas()) {
            return $this->accesoDenegado();
        }

        $tipoPersona = $this->esEncargadaAlumnas()
            ? 'Fisica'
            : $this->request->getPost('tipo_persona');

        if ($this->esEncargadaAlumnas() && $this->request->getPost('tipo_persona') && $this->request->getPost('tipo_persona') !== 'Fisica') {
            return $this->accesoDenegado();
        }

        if (!in_array($tipoPersona, ['Fisica', 'Juridica'], true)) {
            return redirect()->back()->withInput()
                ->with('error', 'Seleccioná un tipo de persona válido.');
        }

        $telefono = trim((string) ($this->request->getPost('telefono') ?? ''));
        $direccion = trim((string) ($this->request->getPost('direccion') ?? ''));

        if (mb_strlen($telefono, 'UTF-8') > 20 || mb_strlen($direccion, 'UTF-8') > 100) {
            return redirect()->back()->withInput()
                ->with('error', 'El teléfono o la dirección superan la longitud máxima permitida.');
        }

        $datos = [
            'tipo_persona' => $tipoPersona,
            'cedula'       => null,
            'nombre'       => null,
            'apellido'     => null,
            'razon_social' => null,
            'ruc'          => null,
            'telefono'     => $telefono !== '' ? $telefono : null,
            'direccion'    => $direccion !== '' ? $direccion : null,
        ];

        if ($tipoPersona === 'Fisica') {
            $datos['cedula'] = trim((string) ($this->request->getPost('cedula') ?? ''));
            $datos['nombre'] = trim((string) ($this->request->getPost('nombre') ?? ''));
            $datos['apellido'] = trim((string) ($this->request->getPost('apellido') ?? ''));

            if ($datos['cedula'] === '' || $datos['nombre'] === '' || $datos['apellido'] === '') {
                return redirect()->back()->withInput()
                    ->with('error', 'Completá la cédula, el nombre y el apellido.');
            }

            if (mb_strlen($datos['cedula'], 'UTF-8') > 20 || mb_strlen($datos['nombre'], 'UTF-8') > 50 || mb_strlen($datos['apellido'], 'UTF-8') > 50) {
                return redirect()->back()->withInput()
                    ->with('error', 'Verificá la longitud de la cédula, nombre y apellido.');
            }

            $duplicada = $this->personaModel
                ->where('cedula', $datos['cedula'])
                ->where('id_persona !=', $id)
                ->first();

            if ($duplicada) {
                return redirect()->back()->withInput()
                    ->with('error', 'Ya existe otra persona registrada con esa cédula.');
            }
        } else {
            $datos['razon_social'] = trim((string) ($this->request->getPost('razon_social') ?? ''));
            $ruc = trim((string) ($this->request->getPost('ruc') ?? ''));
            $datos['ruc'] = $ruc !== '' ? $ruc : null;

            if ($datos['razon_social'] === '') {
                return redirect()->back()->withInput()
                    ->with('error', 'Ingresá la razón social de la empresa.');
            }

            if ($datos['ruc'] !== null) {
                $duplicadoRuc = $this->personaModel
                    ->where('ruc', $datos['ruc'])
                    ->where('id_persona !=', $id)
                    ->first();

                if ($duplicadoRuc) {
                    return redirect()->back()->withInput()
                        ->with('error', 'Ya existe otra empresa registrada con ese RUC.');
                }
            }
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $this->personaModel->update($id, $datos);

            $idCurso = $this->request->getPost('id_curso');
            $fecha = trim((string) $this->request->getPost('fecha_inscripcion'));
            $estado = $this->request->getPost('estado_inscripcion') ?: 'Activa';

            if (!in_array($estado, ['Activa', 'Inactiva'], true)) {
                $estado = 'Activa';
            }

            if ($this->esEncargadaAlumnas()) {
                $inscripcion = $this->inscripcionModel->where('id_persona', $id)->first();

                if (!empty($idCurso) && fecha_valida_ymd($fecha) && $this->cursoModel->find((int) $idCurso)) {
                    $datosInscripcion = [
                        'id_persona'        => $id,
                        'id_curso'          => (int) $idCurso,
                        'fecha_inscripcion' => $fecha,
                        'estado'            => $estado,
                    ];

                    if ($inscripcion) {
                        $this->inscripcionModel->update($inscripcion['id_inscripcion'], $datosInscripcion);
                    } else {
                        $this->inscripcionModel->insert($datosInscripcion);
                    }
                }

                if ($db->transStatus() === false) {
                    throw new \Exception('No se pudieron guardar los cambios.');
                }

                $db->transCommit();
                return redirect()->to('/personas')
                    ->with('mensaje', 'Alumna actualizada correctamente.');
            }

            if ($this->esEncargadaVentas()) {
                if ($db->transStatus() === false) {
                    throw new \Exception('No se pudieron guardar los cambios.');
                }

                $db->transCommit();
                return redirect()->to('/personas')
                    ->with('mensaje', 'Datos del cliente actualizados correctamente.');
            }

            $roles = $this->request->getPost('roles') ?? [];

            if (!is_array($roles)) {
                $roles = [];
            }

            $rolesValidos = [];
            $esAlumna = false;

            foreach ($roles as $idRol) {
                if (!ctype_digit((string) $idRol)) {
                    continue;
                }

                $rol = $this->rolModel->find((int) $idRol);

                if (!$rol) {
                    continue;
                }

                if (strtolower($rol['nombre_rol']) === 'alumna') {
                    if ($tipoPersona === 'Juridica') {
                        continue;
                    }
                    $esAlumna = true;
                }

                $rolesValidos[] = $rol;
            }

            if (empty($rolesValidos)) {
                throw new \Exception('Debés seleccionar al menos un rol válido.');
            }

            $this->personaRolModel->where('id_persona', $id)->delete();

            foreach ($rolesValidos as $rol) {
                $this->personaRolModel->insert([
                    'id_persona' => $id,
                    'id_rol'     => $rol['id_rol'],
                ]);
            }

            $inscripcion = $this->inscripcionModel->where('id_persona', $id)->first();

            if ($esAlumna) {
                if (!empty($idCurso) && fecha_valida_ymd($fecha) && $this->cursoModel->find((int) $idCurso)) {
                    $datosInscripcion = [
                        'id_persona'        => $id,
                        'id_curso'          => (int) $idCurso,
                        'fecha_inscripcion' => $fecha,
                        'estado'            => $estado,
                    ];

                    if ($inscripcion) {
                        $this->inscripcionModel->update($inscripcion['id_inscripcion'], $datosInscripcion);
                    } else {
                        $this->inscripcionModel->insert($datosInscripcion);
                    }
                }
            } elseif ($inscripcion) {
                $this->inscripcionModel->delete($inscripcion['id_inscripcion']);
            }

            if ($db->transStatus() === false) {
                throw new \Exception('No se pudieron actualizar los datos.');
            }

            $db->transCommit();
        } catch (DatabaseException $e) {
            $db->transRollback();

            return redirect()->back()->withInput()
                ->with('error', 'No se pudo actualizar porque esta persona posee mensualidades o movimientos vinculados a su inscripción.');
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->back()->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()->to('/personas')
            ->with('mensaje', 'Persona actualizada correctamente.');
    }

    // ==========================================
    // ELIMINAR PERSONA
    // ==========================================

    /**
     * Elimina una persona (exclusivo Administrador) controlando integridad referencial.
     */
    public function eliminar($id)
    {
        if (!$this->esAdministrador()) {
            return $this->accesoDenegado();
        }

        $id = (int) $id;
        $persona = $this->personaModel->find($id);

        if (!$persona) {
            return redirect()->to('/personas')
                ->with('error', 'La persona solicitada no existe.');
        }

        try {
            $this->personaRolModel->where('id_persona', $id)->delete();
            $this->personaModel->delete($id);
        } catch (DatabaseException $e) {
            return redirect()->to('/personas')
                ->with('error', 'No se puede eliminar esta persona porque tiene inscripciones, compras o ventas registradas.');
        }

        return redirect()->to('/personas')
            ->with('mensaje', 'Persona eliminada correctamente.');
    }
}
