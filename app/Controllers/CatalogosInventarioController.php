<?php

namespace App\Controllers;

use App\Models\CategoriaProductoModel;
use App\Models\ColorModel;
use App\Models\MarcaModel;
use App\Models\UnidadMedidaModel;

/**
 * Controlador unificado de catálogos del inventario.
 *
 * Centraliza la consulta (para roles autorizados) y la gestión CRUD
 * (exclusiva del Administrador) de categorías, unidades de medida, marcas y colores.
 */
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

    /**
     * Redirige rutas heredadas (/inventario/categorias, /unidades, /marcas, /colores)
     * hacia la pestaña correspondiente en el panel unificado de catálogos.
     */
    public function redirigir(string $tab = 'categoria')
    {
        $tabsValidos = ['categoria', 'unidad', 'marca', 'color'];
        $tabDestino = in_array($tab, $tabsValidos, true) ? $tab : 'categoria';

        return redirect()->to(site_url('inventario/catalogos?tab=' . $tabDestino));
    }

    /**
     * Muestra la vista principal de catálogos del inventario.
     */
    public function index()
    {
        $tabParam = (string) ($this->request->getGet('tab') ?? 'categoria');
        $tabsValidos = ['categoria', 'unidad', 'marca', 'color'];
        $tabInicial = in_array($tabParam, $tabsValidos, true) ? $tabParam : 'categoria';

        return view('inventario/catalogos/index', [
            'titulo'      => 'Catálogos del inventario',
            'categorias'  => $this->categoriaModel->orderBy('nombre_categoria', 'ASC')->findAll(),
            'unidades'    => $this->unidadModel->orderBy('nombre_unidad', 'ASC')->findAll(),
            'marcas'      => $this->marcaModel->orderBy('nombre_marca', 'ASC')->findAll(),
            'colores'     => $this->colorModel->orderBy('nombre_color', 'ASC')->findAll(),
            'tipoEdicion' => null,
            'editar'      => null,
            'tabInicial'  => $tabInicial,
        ]);
    }

    /**
     * Carga la vista de catálogos con el registro seleccionado en modo edición.
     */
    private function mostrarEdicion(string $tipo, $id)
    {
        $modelos = [
            'categoria' => ['modelo' => $this->categoriaModel, 'campoId' => 'id_categoria'],
            'unidad'    => ['modelo' => $this->unidadModel, 'campoId' => 'id_unidad'],
            'marca'     => ['modelo' => $this->marcaModel, 'campoId' => 'id_marca'],
            'color'     => ['modelo' => $this->colorModel, 'campoId' => 'id_color'],
        ];

        $registro = $modelos[$tipo]['modelo']->find((int) $id);

        if (!$registro) {
            return redirect()->to('/inventario/catalogos?tab=' . $tipo)
                ->with('error', 'El registro solicitado no existe.');
        }

        return view('inventario/catalogos/index', [
            'titulo'      => 'Catálogos del inventario',
            'categorias'  => $this->categoriaModel->orderBy('nombre_categoria', 'ASC')->findAll(),
            'unidades'    => $this->unidadModel->orderBy('nombre_unidad', 'ASC')->findAll(),
            'marcas'      => $this->marcaModel->orderBy('nombre_marca', 'ASC')->findAll(),
            'colores'     => $this->colorModel->orderBy('nombre_color', 'ASC')->findAll(),
            'tipoEdicion' => $tipo,
            'editar'      => $registro,
            'tabInicial'  => $tipo,
        ]);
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
            ['nombre_categoria'],
            '/inventario/catalogos?tab=categoria',
            'Categoría',
            [],
            [],
            ['nombre_categoria' => 50]
        );
    }

    public function actualizarCategoria($id)
    {
        return $this->actualizarRegistro(
            $this->categoriaModel,
            $id,
            ['nombre_categoria'],
            'id_categoria',
            '/inventario/catalogos?tab=categoria',
            'Categoría',
            [],
            ['nombre_categoria' => 50]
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
            ['nombre_unidad', 'abreviatura'],
            '/inventario/catalogos?tab=unidad',
            'Unidad de medida',
            ['estado' => 'Activo'],
            [],
            ['nombre_unidad' => 50, 'abreviatura' => 10]
        );
    }

    public function actualizarUnidad($id)
    {
        return $this->actualizarRegistro(
            $this->unidadModel,
            $id,
            ['nombre_unidad', 'abreviatura'],
            'id_unidad',
            '/inventario/catalogos?tab=unidad',
            'Unidad de medida',
            [],
            ['nombre_unidad' => 50, 'abreviatura' => 10]
        );
    }

    public function cambiarEstadoUnidad($id)
    {
        $unidad = $this->unidadModel->find((int) $id);

        if (!$unidad) {
            return redirect()->to('/inventario/catalogos?tab=unidad')
                ->with('error', 'La unidad de medida no existe.');
        }

        $nuevoEstado = $unidad['estado'] === 'Activo' ? 'Inactivo' : 'Activo';

        $this->unidadModel->update((int) $id, ['estado' => $nuevoEstado]);

        return redirect()->to('/inventario/catalogos?tab=unidad')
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
            ['nombre_marca'],
            '/inventario/catalogos?tab=marca',
            'Marca',
            ['estado' => 1],
            [],
            ['nombre_marca' => 80]
        );
    }

    public function actualizarMarca($id)
    {
        return $this->actualizarRegistro(
            $this->marcaModel,
            $id,
            ['nombre_marca'],
            'id_marca',
            '/inventario/catalogos?tab=marca',
            'Marca',
            [],
            ['nombre_marca' => 80]
        );
    }

    public function cambiarEstadoMarca($id)
    {
        return $this->cambiarEstadoNumerico(
            $this->marcaModel,
            $id,
            'Marca',
            'marca'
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
            ['nombre_color', 'codigo_hex'],
            '/inventario/catalogos?tab=color',
            'Color',
            ['estado' => 1],
            ['codigo_hex'],
            ['nombre_color' => 50, 'codigo_hex' => 7]
        );
    }

    public function actualizarColor($id)
    {
        return $this->actualizarRegistro(
            $this->colorModel,
            $id,
            ['nombre_color', 'codigo_hex'],
            'id_color',
            '/inventario/catalogos?tab=color',
            'Color',
            ['codigo_hex'],
            ['nombre_color' => 50, 'codigo_hex' => 7]
        );
    }

    public function cambiarEstadoColor($id)
    {
        return $this->cambiarEstadoNumerico(
            $this->colorModel,
            $id,
            'Color',
            'color'
        );
    }

    // =====================================================
    // MÉTODOS AUXILIARES CRUD
    // =====================================================

    /**
     * Valida obligatorios, longitudes, formato hexadecimal y unicidad antes de insertar.
     */
    private function guardarRegistro(
        $model,
        array $campos,
        string $ruta,
        string $nombre,
        array $adicionales = [],
        array $opcionales = [],
        array $longitudes = []
    ) {
        $datos = [];

        foreach ($campos as $campo) {
            $valor = trim((string) $this->request->getPost($campo));

            if ($valor === '' && !in_array($campo, $opcionales, true)) {
                return redirect()->back()->withInput()
                    ->with('error', 'Todos los campos obligatorios deben completarse.');
            }

            if ($valor !== '' && isset($longitudes[$campo]) && mb_strlen($valor, 'UTF-8') > $longitudes[$campo]) {
                return redirect()->back()->withInput()
                    ->with('error', 'Uno de los campos supera la longitud máxima permitida (' . $longitudes[$campo] . ' caracteres).');
            }

            $datos[$campo] = $valor !== '' ? $valor : null;
        }

        foreach ($campos as $campo) {
            if ($datos[$campo] === null) {
                continue;
            }

            if ($model->where($campo, $datos[$campo])->first()) {
                return redirect()->back()->withInput()
                    ->with('error', 'Ya existe un registro con ese dato.');
            }
        }

        if (isset($datos['codigo_hex']) && $datos['codigo_hex'] !== null) {
            if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $datos['codigo_hex'])) {
                return redirect()->back()->withInput()
                    ->with('error', 'El código de color debe tener el formato #RRGGBB.');
            }
        }

        $datos = array_merge($datos, $adicionales);

        try {
            $model->insert($datos);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            return redirect()->back()->withInput()
                ->with('error', 'No se pudo registrar. Verificá que los datos no estén duplicados.');
        }

        return redirect()->to($ruta)
            ->with('success', $nombre . ' registrado correctamente.');
    }

    /**
     * Valida obligatorios, longitudes, formato hexadecimal y unicidad antes de actualizar.
     */
    private function actualizarRegistro(
        $model,
        $id,
        array $campos,
        string $campoId,
        string $ruta,
        string $nombre,
        array $opcionales = [],
        array $longitudes = []
    ) {
        $id = (int) $id;
        $registro = $model->find($id);

        if (!$registro) {
            return redirect()->to($ruta)
                ->with('error', 'El registro no existe.');
        }

        $datos = [];

        foreach ($campos as $campo) {
            $valor = trim((string) $this->request->getPost($campo));

            if ($valor === '' && !in_array($campo, $opcionales, true)) {
                return redirect()->back()->withInput()
                    ->with('error', 'Todos los campos obligatorios deben completarse.');
            }

            if ($valor !== '' && isset($longitudes[$campo]) && mb_strlen($valor, 'UTF-8') > $longitudes[$campo]) {
                return redirect()->back()->withInput()
                    ->with('error', 'Uno de los campos supera la longitud máxima permitida (' . $longitudes[$campo] . ' caracteres).');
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
                return redirect()->back()->withInput()
                    ->with('error', 'Otro registro ya utiliza ese dato.');
            }
        }

        if (isset($datos['codigo_hex']) && $datos['codigo_hex'] !== null) {
            if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $datos['codigo_hex'])) {
                return redirect()->back()->withInput()
                    ->with('error', 'El código de color debe tener el formato #RRGGBB.');
            }
        }

        try {
            $model->update($id, $datos);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            return redirect()->back()->withInput()
                ->with('error', 'No se pudo actualizar. Verificá que los datos no estén duplicados.');
        }

        return redirect()->to($ruta)
            ->with('success', $nombre . ' actualizado correctamente.');
    }

    /**
     * Alterna el estado booleano (1 / 0) de marcas y colores.
     */
    private function cambiarEstadoNumerico($model, $id, string $nombre, string $tab)
    {
        $id = (int) $id;
        $registro = $model->find($id);

        if (!$registro) {
            return redirect()->to('/inventario/catalogos?tab=' . $tab)
                ->with('error', $nombre . ' no existe.');
        }

        $nuevoEstado = (int) $registro['estado'] === 1 ? 0 : 1;
        $model->update($id, ['estado' => $nuevoEstado]);

        return redirect()->to('/inventario/catalogos?tab=' . $tab)
            ->with('success', 'Estado de ' . strtolower($nombre) . ' actualizado correctamente.');
    }
}
