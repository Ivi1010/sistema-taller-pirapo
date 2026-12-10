<?php

namespace App\Controllers;

use App\Models\CursoModel;

/**
 * Controlador de niveles de curso del taller.
 *
 * Permite consultar, registrar y editar los niveles de formación
 * asignables a las alumnas al momento de su inscripción desde Personas.
 */
class Cursos extends BaseController
{
    protected $cursoModel;

    public function __construct()
    {
        $this->cursoModel = new CursoModel();
    }

    /**
     * Muestra el listado de niveles de curso ordenados alfabéticamente.
     */
    public function index()
    {
        $data = [
            'cursos' => $this->cursoModel->orderBy('nombre_curso', 'ASC')->findAll(),
        ];

        return view('cursos/index', $data);
    }

    /**
     * Muestra el formulario para registrar un nuevo nivel de curso.
     */
    public function nuevo()
    {
        return view('cursos/nuevo');
    }

    /**
     * Valida y guarda un nuevo nivel de curso en la base de datos.
     */
    public function guardar()
    {
        $nombreCurso = trim((string) $this->request->getPost('nombre_curso'));
        $descripcion = trim((string) $this->request->getPost('descripcion'));

        if ($nombreCurso === '' || mb_strlen($nombreCurso, 'UTF-8') < 2) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El nombre del nivel de curso es obligatorio y debe tener al menos 2 caracteres.');
        }

        if (mb_strlen($nombreCurso, 'UTF-8') > 50) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El nombre del nivel de curso no puede superar los 50 caracteres.');
        }

        $duplicado = $this->cursoModel
            ->where('LOWER(nombre_curso) =', mb_strtolower($nombreCurso, 'UTF-8'))
            ->first();

        if ($duplicado) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ya existe un nivel de curso registrado con ese nombre.');
        }

        $this->cursoModel->insert([
            'nombre_curso' => $nombreCurso,
            'descripcion'  => $descripcion !== '' ? $descripcion : null,
        ]);

        return redirect()->to('/cursos')
            ->with('mensaje', 'El nivel de curso se registró correctamente.');
    }

    /**
     * Muestra el formulario para editar un nivel de curso existente.
     */
    public function editar($id)
    {
        $curso = $this->cursoModel->find((int) $id);

        if (!$curso) {
            return redirect()->to('/cursos')
                ->with('error', 'El nivel de curso solicitado no existe.');
        }

        return view('cursos/editar', [
            'curso' => $curso,
        ]);
    }

    /**
     * Valida y actualiza un nivel de curso existente evitando nombres duplicados.
     */
    public function actualizar($id)
    {
        $id = (int) $id;
        $curso = $this->cursoModel->find($id);

        if (!$curso) {
            return redirect()->to('/cursos')
                ->with('error', 'El nivel de curso solicitado no existe.');
        }

        $nombreCurso = trim((string) $this->request->getPost('nombre_curso'));
        $descripcion = trim((string) $this->request->getPost('descripcion'));

        if ($nombreCurso === '' || mb_strlen($nombreCurso, 'UTF-8') < 2) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El nombre del nivel de curso es obligatorio y debe tener al menos 2 caracteres.');
        }

        if (mb_strlen($nombreCurso, 'UTF-8') > 50) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El nombre del nivel de curso no puede superar los 50 caracteres.');
        }

        $duplicado = $this->cursoModel
            ->where('LOWER(nombre_curso) =', mb_strtolower($nombreCurso, 'UTF-8'))
            ->where('id_curso !=', $id)
            ->first();

        if ($duplicado) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ya existe otro nivel de curso registrado con ese nombre.');
        }

        $this->cursoModel->update($id, [
            'nombre_curso' => $nombreCurso,
            'descripcion'  => $descripcion !== '' ? $descripcion : null,
        ]);

        return redirect()->to('/cursos')
            ->with('mensaje', 'El nivel de curso se actualizó correctamente.');
    }
}
