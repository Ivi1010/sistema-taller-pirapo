<?php

namespace App\Controllers;

use App\Models\CategoriaProductoModel;
use App\Models\UnidadMedidaModel;
use App\Models\MarcaModel;
use App\Models\ColorModel;

class CatalogosInventarioController extends BaseController
{
    protected $categoriaModel;
    protected $unidadModel;
    protected $marcaModel;
    protected $colorModel;

    public function __construct()
    {
        $this->categoriaModel = new CategoriaProductoModel();
        $this->unidadModel = new UnidadMedidaModel();
        $this->marcaModel = new MarcaModel();
        $this->colorModel = new ColorModel();
    }

    // =====================================================
    // MOSTRAR CATÁLOGOS DEL INVENTARIO
    // =====================================================

    public function index()
    {
        $data = [
            'titulo' => 'Catálogos del inventario',

            'categorias' => $this->categoriaModel
                ->orderBy('nombre_categoria', 'ASC')
                ->findAll(),

            'unidades' => $this->unidadModel
                ->orderBy('nombre_unidad', 'ASC')
                ->findAll(),

            'marcas' => $this->marcaModel
                ->orderBy('nombre_marca', 'ASC')
                ->findAll(),

            'colores' => $this->colorModel
                ->orderBy('nombre_color', 'ASC')
                ->findAll(),

            'tipoEdicion' => null,
            'editar' => null
        ];

        return view('inventario/catalogos/index', $data);
    }

    // =====================================================
    // MOSTRAR REGISTRO PARA EDICIÓN
    // =====================================================

    private function mostrarEdicion(string $tipo, $id)
    {
        $modelos = [
            'categoria' => [
                'modelo' => $this->categoriaModel,
                'campoId' => 'id_categoria'
            ],
            'unidad' => [
                'modelo' => $this->unidadModel,
                'campoId' => 'id_unidad'
            ],
            'marca' => [
                'modelo' => $this->marcaModel,
                'campoId' => 'id_marca'
            ],
            'color' => [
                'modelo' => $this->colorModel,
                'campoId' => 'id_color'
            ]
        ];

        $registro = $modelos[$tipo]['modelo']->find($id);

        if (!$registro) {
            return redirect()
                ->to('/inventario/catalogos')
                ->with('error', 'El registro solicitado no existe.');
        }

        $data = [
            'titulo' => 'Catálogos del inventario',

            'categorias' => $this->categoriaModel
                ->orderBy('nombre_categoria', 'ASC')
                ->findAll(),

            'unidades' => $this->unidadModel
                ->orderBy('nombre_unidad', 'ASC')
                ->findAll(),

            'marcas' => $this->marcaModel
                ->orderBy('nombre_marca', 'ASC')
                ->findAll(),

            'colores' => $this->colorModel
                ->orderBy('nombre_color', 'ASC')
                ->findAll(),

            'tipoEdicion' => $tipo,
            'editar' => $registro
        ];

        return view('inventario/catalogos/index', $data);
    }

    // =====================================================
    // CATEGORÍAS
    // =====================================================

    public function editarCategoria($id)
    {
        return $this->mostrarEdicion('categoria', $id);
    }

    public function guardarCategoria()
    {
        return $this->guardarRegistro(
            $this->categoriaModel,
            [
                'nombre_categoria'
            ],
            '/inventario/catalogos',
            'Categoría'
        );
    }

    public function actualizarCategoria($id)
    {
        return $this->actualizarRegistro(
            $this->categoriaModel,
            $id,
            [
                'nombre_categoria'
            ],
            'id_categoria',
            '/inventario/catalogos',
            'Categoría'
        );
    }

    // =====================================================
    // UNIDADES DE MEDIDA
    // =====================================================

    public function editarUnidad($id)
    {
        return $this->mostrarEdicion('unidad', $id);
    }

    public function guardarUnidad()
    {
        return $this->guardarRegistro(
            $this->unidadModel,
            [
                'nombre_unidad',
                'abreviatura'
            ],
            '/inventario/catalogos',
            'Unidad de medida',
            [
                'estado' => 'Activo'
            ]
        );
    }

    public function actualizarUnidad($id)
    {
        return $this->actualizarRegistro(
            $this->unidadModel,
            $id,
            [
                'nombre_unidad',
                'abreviatura'
            ],
            'id_unidad',
            '/inventario/catalogos',
            'Unidad de medida'
        );
    }

    public function cambiarEstadoUnidad($id)
    {
        $unidad = $this->unidadModel->find($id);

        if (!$unidad) {
            return redirect()
                ->to('/inventario/catalogos')
                ->with('error', 'La unidad de medida no existe.');
        }

        $nuevoEstado = $unidad['estado'] === 'Activo'
            ? 'Inactivo'
            : 'Activo';

        $this->unidadModel->update($id, [
            'estado' => $nuevoEstado
        ]);

        return redirect()
            ->to('/inventario/catalogos')
            ->with('success', 'Estado de la unidad actualizado correctamente.');
    }

    // =====================================================
    // MARCAS
    // =====================================================

    public function editarMarca($id)
    {
        return $this->mostrarEdicion('marca', $id);
    }

    public function guardarMarca()
    {
        return $this->guardarRegistro(
            $this->marcaModel,
            [
                'nombre_marca'
            ],
            '/inventario/catalogos',
            'Marca',
            [
                'estado' => 1
            ]
        );
    }

    public function actualizarMarca($id)
    {
        return $this->actualizarRegistro(
            $this->marcaModel,
            $id,
            [
                'nombre_marca'
            ],
            'id_marca',
            '/inventario/catalogos',
            'Marca'
        );
    }

    public function cambiarEstadoMarca($id)
    {
        return $this->cambiarEstadoNumerico(
            $this->marcaModel,
            $id,
            'id_marca',
            'Marca'
        );
    }

    // =====================================================
    // COLORES
    // =====================================================

    public function editarColor($id)
    {
        return $this->mostrarEdicion('color', $id);
    }

    public function guardarColor()
    {
        return $this->guardarRegistro(
            $this->colorModel,
            [
                'nombre_color',
                'codigo_hex'
            ],
            '/inventario/catalogos',
            'Color',
            [
                'estado' => 1
            ],
            [
                'codigo_hex'
            ]
        );
    }

    public function actualizarColor($id)
    {
        return $this->actualizarRegistro(
            $this->colorModel,
            $id,
            [
                'nombre_color',
                'codigo_hex'
            ],
            'id_color',
            '/inventario/catalogos',
            'Color',
            [
                'codigo_hex'
            ]
        );
    }

    public function cambiarEstadoColor($id)
    {
        return $this->cambiarEstadoNumerico(
            $this->colorModel,
            $id,
            'id_color',
            'Color'
        );
    }

    // =====================================================
    // GUARDAR REGISTRO GENERAL
    // =====================================================

    private function guardarRegistro(
        $model,
        array $campos,
        string $ruta,
        string $nombre,
        array $adicionales = [],
        array $opcionales = []
    ) {
        $datos = [];

        foreach ($campos as $campo) {
            $valor = trim((string) $this->request->getPost($campo));

            if ($valor === '' && !in_array($campo, $opcionales, true)) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Todos los campos obligatorios deben completarse.');
            }

            $datos[$campo] = $valor !== '' ? $valor : null;
        }

        foreach ($campos as $campo) {
            if ($datos[$campo] === null) {
                continue;
            }

            if ($model->where($campo, $datos[$campo])->first()) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Ya existe un registro con ese dato.');
            }
        }

        if (isset($datos['codigo_hex']) && $datos['codigo_hex'] !== null) {
            if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $datos['codigo_hex'])) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'El código de color debe tener el formato #RRGGBB.');
            }
        }

        $datos = array_merge($datos, $adicionales);

        try {
            $model->insert($datos);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'No se pudo registrar. Verificá que los datos no estén duplicados.');
        }

        return redirect()
            ->to($ruta)
            ->with('success', $nombre . ' registrado correctamente.');
    }

    // =====================================================
    // ACTUALIZAR REGISTRO GENERAL
    // =====================================================

    private function actualizarRegistro(
        $model,
        $id,
        array $campos,
        string $campoId,
        string $ruta,
        string $nombre,
        array $opcionales = []
    ) {
        $registro = $model->find($id);

        if (!$registro) {
            return redirect()
                ->to($ruta)
                ->with('error', 'El registro no existe.');
        }

        $datos = [];

        foreach ($campos as $campo) {
            $valor = trim((string) $this->request->getPost($campo));

            if ($valor === '' && !in_array($campo, $opcionales, true)) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Todos los campos obligatorios deben completarse.');
            }

            $datos[$campo] = $valor !== '' ? $valor : null;
        }

        foreach ($campos as $campo) {
            if ($datos[$campo] === null) {
                continue;
            }

            $existe = $model
                ->where($campo, $datos[$campo])
                ->where($campoId . ' !=', $id)
                ->first();

            if ($existe) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Otro registro ya utiliza ese dato.');
            }
        }

        if (isset($datos['codigo_hex']) && $datos['codigo_hex'] !== null) {
            if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $datos['codigo_hex'])) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'El código de color debe tener el formato #RRGGBB.');
            }
        }

        try {
            $model->update($id, $datos);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'No se pudo actualizar. Verificá que los datos no estén duplicados.');
        }

        return redirect()
            ->to($ruta)
            ->with('success', $nombre . ' actualizado correctamente.');
    }

    // =====================================================
    // ACTIVAR / DESACTIVAR MARCAS Y COLORES
    // =====================================================

    private function cambiarEstadoNumerico(
        $model,
        $id,
        string $campoId,
        string $nombre
    ) {
        $registro = $model->find($id);

        if (!$registro) {
            return redirect()
                ->to('/inventario/catalogos')
                ->with('error', $nombre . ' no existe.');
        }

        $nuevoEstado = (int) $registro['estado'] === 1 ? 0 : 1;

        $model->update($id, [
            'estado' => $nuevoEstado
        ]);

        return redirect()
            ->to('/inventario/catalogos')
            ->with('success', 'Estado de ' . strtolower($nombre) . ' actualizado correctamente.');
    }
}
