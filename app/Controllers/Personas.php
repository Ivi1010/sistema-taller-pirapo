<?php

namespace App\Controllers;

use App\Models\PersonaModel;
use App\Models\RolModel;
use App\Models\PersonaRolModel;
use App\Models\CursoModel;
use App\Models\InscripcionModel;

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
    // LISTAR PERSONAS
    // ==========================================

    public function index()
    {
        $personas = $this->personaModel
            ->select('
                persona.*,
                GROUP_CONCAT(DISTINCT rol.nombre_rol SEPARATOR ", ") AS roles,
                MAX(curso.nombre_curso) AS nombre_curso,
                MAX(inscripcion.estado) AS estado_inscripcion
            ')
            ->join(
                'persona_rol',
                'persona_rol.id_persona = persona.id_persona',
                'left'
            )
            ->join(
                'rol',
                'rol.id_rol = persona_rol.id_rol',
                'left'
            )
            ->join(
                'inscripcion',
                'inscripcion.id_persona = persona.id_persona',
                'left'
            )
            ->join(
                'curso',
                'curso.id_curso = inscripcion.id_curso',
                'left'
            )
            ->groupBy('persona.id_persona')
            ->findAll();

        return view('personas/index', [
            'personas' => $personas
        ]);
    }

    // ==========================================
    // FORMULARIO NUEVA PERSONA
    // ==========================================

    public function nueva()
    {
        return view('personas/nueva', [
            'roles' => $this->rolModel->findAll(),
            'cursos' => $this->cursoModel->findAll()
        ]);
    }

    // ==========================================
    // GUARDAR PERSONA
    // ==========================================

    public function guardar()
    {
        $tipoPersona = $this->request->getPost('tipo_persona');

        if (!in_array($tipoPersona, ['Fisica', 'Juridica'], true)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Seleccione un tipo de persona válido.');
        }

        // Datos comunes y específicos
        $datos = [
            'tipo_persona' => $tipoPersona,
            'cedula'       => null,
            'nombre'       => null,
            'apellido'     => null,
            'razon_social' => null,
            'ruc'          => null,
            'telefono'     => trim($this->request->getPost('telefono') ?? '') ?: null,
            'direccion'    => trim($this->request->getPost('direccion') ?? '') ?: null
        ];

        if ($tipoPersona === 'Fisica') {

            $datos['cedula'] = trim($this->request->getPost('cedula') ?? '');
            $datos['nombre'] = trim($this->request->getPost('nombre') ?? '');
            $datos['apellido'] = trim($this->request->getPost('apellido') ?? '');

            if (
                $datos['cedula'] === '' ||
                $datos['nombre'] === '' ||
                $datos['apellido'] === ''
            ) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Complete la cédula, el nombre y el apellido.');
            }

        } else {

            $datos['razon_social'] = trim($this->request->getPost('razon_social') ?? '');
            $datos['ruc'] = trim($this->request->getPost('ruc') ?? '') ?: null;

            if ($datos['razon_social'] === '') {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Ingrese la razón social de la empresa.');
            }
        }

        $this->personaModel->insert($datos);

        $idPersona = $this->personaModel->getInsertID();

        if (!$idPersona) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'No se pudo registrar la persona.');
        }

        // Guardar roles
        $roles = $this->request->getPost('roles') ?? [];

        foreach ($roles as $idRol) {

            $rol = $this->rolModel->find($idRol);

            if (!$rol) {
                continue;
            }

            // Las personas jurídicas no pueden ser alumnas
            if (
                $tipoPersona === 'Juridica' &&
                strtolower($rol['nombre_rol']) === 'alumna'
            ) {
                continue;
            }

            $this->personaRolModel->insert([
                'id_persona' => $idPersona,
                'id_rol' => $idRol
            ]);

            // Inscripción solamente para alumnas
            if (
                $tipoPersona === 'Fisica' &&
                strtolower($rol['nombre_rol']) === 'alumna'
            ) {
                $idCurso = $this->request->getPost('id_curso');
                $fecha = $this->request->getPost('fecha_inscripcion');

                if (!empty($idCurso) && !empty($fecha)) {
                    $this->inscripcionModel->insert([
                        'id_persona' => $idPersona,
                        'id_curso' => $idCurso,
                        'fecha_inscripcion' => $fecha,
                        'estado' => 'Activa'
                    ]);
                }
            }
        }

        return redirect()->to('/personas')
            ->with('mensaje', 'Persona registrada correctamente.');
    }

    // ==========================================
    // EDITAR PERSONA
    // ==========================================

    public function editar($id)
    {
        $persona = $this->personaModel->find($id);

        if (!$persona) {
            return redirect()->to('/personas');
        }

        $rolesPersona = $this->personaRolModel
            ->where('id_persona', $id)
            ->findAll();

        $inscripcion = $this->inscripcionModel
            ->where('id_persona', $id)
            ->first();

        return view('personas/editar', [
            'persona' => $persona,
            'roles' => $this->rolModel->findAll(),
            'rolesPersona' => $rolesPersona,
            'cursos' => $this->cursoModel->findAll(),
            'inscripcion' => $inscripcion
        ]);
    }

    // ==========================================
    // ACTUALIZAR PERSONA
    // ==========================================

    public function actualizar($id)
    {
        $persona = $this->personaModel->find($id);

        if (!$persona) {
            return redirect()->to('/personas');
        }

        $tipoPersona = $this->request->getPost('tipo_persona');

        if (!in_array($tipoPersona, ['Fisica', 'Juridica'], true)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Seleccione un tipo de persona válido.');
        }

        $datos = [
            'tipo_persona' => $tipoPersona,
            'cedula'       => null,
            'nombre'       => null,
            'apellido'     => null,
            'razon_social' => null,
            'ruc'          => null,
            'telefono'     => trim($this->request->getPost('telefono') ?? '') ?: null,
            'direccion'    => trim($this->request->getPost('direccion') ?? '') ?: null
        ];

        if ($tipoPersona === 'Fisica') {

            $datos['cedula'] = trim($this->request->getPost('cedula') ?? '');
            $datos['nombre'] = trim($this->request->getPost('nombre') ?? '');
            $datos['apellido'] = trim($this->request->getPost('apellido') ?? '');

            if (
                $datos['cedula'] === '' ||
                $datos['nombre'] === '' ||
                $datos['apellido'] === ''
            ) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Complete la cédula, el nombre y el apellido.');
            }

        } else {

            $datos['razon_social'] = trim($this->request->getPost('razon_social') ?? '');
            $datos['ruc'] = trim($this->request->getPost('ruc') ?? '') ?: null;

            if ($datos['razon_social'] === '') {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Ingrese la razón social de la empresa.');
            }
        }

        $this->personaModel->update($id, $datos);

        // Actualizar roles
        $this->personaRolModel
            ->where('id_persona', $id)
            ->delete();

        $roles = $this->request->getPost('roles') ?? [];
        $esAlumna = false;

        foreach ($roles as $idRol) {

            $rol = $this->rolModel->find($idRol);

            if (!$rol) {
                continue;
            }

            if (strtolower($rol['nombre_rol']) === 'alumna') {

                if ($tipoPersona === 'Juridica') {
                    continue;
                }

                $esAlumna = true;
            }

            $this->personaRolModel->insert([
                'id_persona' => $id,
                'id_rol' => $idRol
            ]);
        }

        // Gestionar inscripción
        $inscripcion = $this->inscripcionModel
            ->where('id_persona', $id)
            ->first();

        if ($esAlumna) {

            $datosInscripcion = [
                'id_persona' => $id,
                'id_curso' => $this->request->getPost('id_curso'),
                'fecha_inscripcion' => $this->request->getPost('fecha_inscripcion'),
                'estado' => $this->request->getPost('estado_inscripcion')
            ];

            if (!empty($datosInscripcion['id_curso']) &&
                !empty($datosInscripcion['fecha_inscripcion'])) {

                if ($inscripcion) {
                    $this->inscripcionModel->update(
                        $inscripcion['id_inscripcion'],
                        $datosInscripcion
                    );
                } else {
                    $this->inscripcionModel->insert($datosInscripcion);
                }
            }

        } else {

            if ($inscripcion) {
                $this->inscripcionModel->delete(
                    $inscripcion['id_inscripcion']
                );
            }
        }

        return redirect()->to('/personas')
            ->with('mensaje', 'Persona actualizada correctamente.');
    }

    // ==========================================
    // ELIMINAR PERSONA
    // ==========================================

    public function eliminar($id)
    {
        $this->personaRolModel
            ->where('id_persona', $id)
            ->delete();

        $this->personaModel->delete($id);

        return redirect()->to('/personas');
    }
}
