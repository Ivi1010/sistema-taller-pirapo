<?php

namespace App\Controllers;

use App\Models\ProductoModel;
use App\Models\CategoriaProductoModel;
use App\Models\UnidadMedidaModel;
use App\Models\PresentacionProductoModel;
use App\Models\MarcaModel;
use App\Models\ColorModel;
use App\Models\ProductoVarianteModel;
use App\Models\AtributoProductoModel;
use App\Models\VarianteAtributoValorModel;

/**
 * Controlador de productos, variantes y presentaciones del inventario.
 *
 * Permite consultar existencias por variante, crear nuevos productos con sus
 * variantes, atributos personalizados y presentaciones comerciales, además de editarlos.
 */
class ProductoController extends BaseController
{
    protected $productoModel;
    protected $categoriaModel;
    protected $unidadModel;
    protected $presentacionModel;
    protected $marcaModel;
    protected $colorModel;
    protected $varianteModel;
    protected $atributoModel;
    protected $varianteAtributoModel;

    public function __construct()
    {
        $this->productoModel = new ProductoModel();
        $this->categoriaModel = new CategoriaProductoModel();
        $this->unidadModel = new UnidadMedidaModel();
        $this->presentacionModel = new PresentacionProductoModel();
        $this->marcaModel = new MarcaModel();
        $this->colorModel = new ColorModel();
        $this->varianteModel = new ProductoVarianteModel();
        $this->atributoModel = new AtributoProductoModel();
        $this->varianteAtributoModel = new VarianteAtributoValorModel();
    }

    // =====================================================
    // FUNCIONES AUXILIARES
    // =====================================================

    private function obtenerEstadoStock($stock, $abreviatura = '')
    {
        // En centímetros, "stock bajo" equivale a 5 metros.
        $minimo = strtolower((string) $abreviatura) === 'cm' ? 500 : 5;

        if ($stock <= 0) {
            return 'Sin stock';
        }

        if ($stock <= $minimo) {
            return 'Stock bajo';
        }

        return 'Disponible';
    }

    /**
     * Obtiene las características activas asignadas a una categoría
     * (tabla categoria_atributo).
     */
    private function obtenerAtributosActivos($idCategoria = null)
    {
        if ($idCategoria !== null) {
            return $this->atributoModel
                ->obtenerPorCategoria((int) $idCategoria);
        }

        return $this->atributoModel
            ->where('estado', 1)
            ->orderBy('nombre_atributo', 'ASC')
            ->findAll();
    }

    private function obtenerAtributosPorId(array $atributos)
    {
        $resultado = [];

        foreach ($atributos as $atributo) {
            $resultado[(int) $atributo['id_atributo']] = $atributo;
        }

        return $resultado;
    }

    private function validarValorAtributo($idAtributo, $valor, $atributosPorId)
    {
        $idAtributo = (int) $idAtributo;

        if (!isset($atributosPorId[$idAtributo])) {
            throw new \Exception(
                'Una de las características seleccionadas no existe o está inactiva.'
            );
        }

        $atributo = $atributosPorId[$idAtributo];
        $tipo = strtolower(trim($atributo['tipo_dato']));
        $nombre = $atributo['nombre_atributo'];
        $valor = trim((string) $valor);

        if ($valor === '') {
            return null;
        }

        if ($tipo === 'numero' && parsear_numero_decimal($valor) === null) {
            throw new \Exception(
                'El valor de "' . $nombre . '" debe ser numérico.'
            );
        }

        if ($tipo === 'fecha') {
            $fecha = \DateTime::createFromFormat('!Y-m-d', $valor);

            if (!$fecha || $fecha->format('Y-m-d') !== $valor) {
                throw new \Exception(
                    'La fecha de "' . $nombre . '" no es válida.'
                );
            }
        }

        if (
            $tipo === 'booleano' &&
            !in_array($valor, ['0', '1'], true)
        ) {
            throw new \Exception(
                'El valor de "' . $nombre . '" debe ser Sí o No.'
            );
        }

        if (mb_strlen($valor, 'UTF-8') > 255) {
            throw new \Exception(
                'El valor de "' . $nombre . '" supera los 255 caracteres.'
            );
        }

        return $valor;
    }

    private function validarArreglosPost(array $arreglos)
    {
        foreach ($arreglos as $arreglo) {
            if (!is_array($arreglo)) {
                throw new \Exception(
                    'Los datos enviados no tienen un formato válido.'
                );
            }
        }
    }

    private function validarAtributosRecibidos(
        array $valores,
        array $atributosPorId
    ) {
        $resultado = [];

        foreach ($valores as $idAtributo => $valor) {
            $idAtributo = (int) $idAtributo;

            if (!isset($atributosPorId[$idAtributo])) {
                throw new \Exception(
                    'Una característica seleccionada no corresponde a la categoría.'
                );
            }

            $valorValidado = $this->validarValorAtributo(
                $idAtributo,
                $valor,
                $atributosPorId
            );

            if ($valorValidado !== null) {
                $resultado[] = [
                    'id_atributo' => $idAtributo,
                    'valor' => $valorValidado
                ];
            }
        }

        return $resultado;
    }

    private function obtenerStockPorVariante()
    {
        $db = \Config\Database::connect();

        $movimientos = $db->table('movimiento_inventario')
            ->select('id_producto, id_variante, tipo_movimiento, cantidad')
            ->get()
            ->getResultArray();

        $stock = [];

        foreach ($movimientos as $movimiento) {
            $idProducto = $movimiento['id_producto'];

            $clave = $movimiento['id_variante'] === null
                ? 'historico'
                : $movimiento['id_variante'];

            if (!isset($stock[$idProducto][$clave])) {
                $stock[$idProducto][$clave] = [
                    'entradas' => 0,
                    'salidas' => 0
                ];
            }

            $cantidad = (float) $movimiento['cantidad'];

            if (strtolower($movimiento['tipo_movimiento']) === 'entrada') {
                $stock[$idProducto][$clave]['entradas'] += $cantidad;
            } elseif (strtolower($movimiento['tipo_movimiento']) === 'salida') {
                $stock[$idProducto][$clave]['salidas'] += $cantidad;
            }
        }

        return $stock;
    }

    private function obtenerStockVariante($idProducto, $idVariante, $stock)
    {
        $movimientos = $stock[$idProducto][$idVariante] ?? [
            'entradas' => 0,
            'salidas' => 0
        ];

        return (float) (
            $movimientos['entradas'] - $movimientos['salidas']
        );
    }

    private function obtenerDatosAtributosVariante($idVariante)
    {
        return $this->varianteAtributoModel
            ->obtenerPorVariante((int) $idVariante);
    }

    /**
     * Reemplaza los valores de características de una variante.
     */
    private function guardarAtributosVariante($idVariante, array $valores)
    {
        $this->varianteAtributoModel
            ->where('id_variante', $idVariante)
            ->delete();

        foreach ($valores as $atributo) {
            if (!$this->varianteAtributoModel->insert([
                'id_variante' => $idVariante,
                'id_atributo' => $atributo['id_atributo'],
                'valor' => $atributo['valor']
            ])) {
                throw new \Exception(
                    'No se pudo guardar una característica de la variante.'
                );
            }
        }
    }

    /**
     * CORREGIDO: la unidad de medida usa 'Activo' (texto), no 1.
     */
    private function obtenerUnidadesActivas()
    {
        return $this->unidadModel
            ->where('estado', 'Activo')
            ->orderBy('nombre_unidad', 'ASC')
            ->findAll();
    }

    // =====================================================
    // LISTADO DE PRODUCTOS
    // =====================================================

    public function index()
    {
        $buscar = trim((string) $this->request->getGet('buscar'));
        $categoria = $this->request->getGet('categoria');
        $marca = $this->request->getGet('marca');
        $color = $this->request->getGet('color');
        $stockFiltro = $this->request->getGet('stock');
        $unidad = $this->request->getGet('unidad');

        $productos = $this->productoModel
            ->select('
                producto.*,
                categoria_producto.nombre_categoria,
                unidad_medida.nombre_unidad AS unidad_medida,
                unidad_medida.abreviatura
            ')
            ->join(
                'categoria_producto',
                'categoria_producto.id_categoria = producto.id_categoria'
            )
            ->join(
                'unidad_medida',
                'unidad_medida.id_unidad = producto.id_unidad_base',
                'left'
            )
            ->orderBy('producto.nombre_producto', 'ASC')
            ->findAll();

        $variantes = $this->varianteModel
            ->select('
                producto_variante.*,
                marca.nombre_marca,
                color.nombre_color
            ')
            ->join(
                'marca',
                'marca.id_marca = producto_variante.id_marca',
                'left'
            )
            ->join(
                'color',
                'color.id_color = producto_variante.id_color',
                'left'
            )
            ->where('producto_variante.estado', 1)
            ->orderBy('producto_variante.id_variante', 'ASC')
            ->findAll();

        $variantesPorProducto = [];

        foreach ($variantes as $variante) {
            $variantesPorProducto[$variante['id_producto']][] = $variante;
        }

        $stockMovimientos = $this->obtenerStockPorVariante();

        $presentaciones = $this->presentacionModel->findAll();
        $presentacionesPorVariante = [];
        $presentacionesSinVariante = [];

        foreach ($presentaciones as $presentacion) {
            if ($presentacion['id_variante'] === null) {
                $presentacionesSinVariante[$presentacion['id_producto']][] =
                    $presentacion;
            } else {
                $presentacionesPorVariante[$presentacion['id_variante']][] =
                    $presentacion;
            }
        }

        $filas = [];

        foreach ($productos as $producto) {
            $idProducto = $producto['id_producto'];
            $variantesProducto = $variantesPorProducto[$idProducto] ?? [];

            foreach ($variantesProducto as $variante) {
                $idVariante = $variante['id_variante'];

                $stockActual = $this->obtenerStockVariante(
                    $idProducto,
                    $idVariante,
                    $stockMovimientos
                );

                $filas[] = [
                    'id_producto' => $idProducto,
                    'id_variante' => $idVariante,
                    'id_marca' => $variante['id_marca'],
                    'id_color' => $variante['id_color'],
                    'id_unidad_base' => $producto['id_unidad_base'],
                    'nombre_producto' => $producto['nombre_producto'],
                    'nombre_categoria' => $producto['nombre_categoria'],
                    'codigo_variante' => $variante['codigo_variante'] ?? '',
                    'nombre_marca' => $variante['nombre_marca'] ?? '',
                    'nombre_color' => $variante['nombre_color'] ?? '',
                    'descripcion_variante' =>
                        $variante['descripcion_variante'] ?? '',
                    'unidad_medida' => $producto['unidad_medida'] ?? '',
                    'abreviatura' => $producto['abreviatura'] ?? '',
                    'stock' => $stockActual,
                    'estado_stock' => $this->obtenerEstadoStock($stockActual, $producto['abreviatura'] ?? ''),
                    'presentaciones' =>
                        $presentacionesPorVariante[$idVariante] ?? [],
                    'es_historico' => false
                ];
            }

            if (isset($stockMovimientos[$idProducto]['historico'])) {
                $historico = $stockMovimientos[$idProducto]['historico'];
                $stockHistorico = $historico['entradas'] - $historico['salidas'];

                $filas[] = [
                    'id_producto' => $idProducto,
                    'id_variante' => null,
                    'id_marca' => null,
                    'id_color' => null,
                    'id_unidad_base' => $producto['id_unidad_base'],
                    'nombre_producto' => $producto['nombre_producto'],
                    'nombre_categoria' => $producto['nombre_categoria'],
                    'codigo_variante' => 'Histórico',
                    'nombre_marca' => '',
                    'nombre_color' => '',
                    'descripcion_variante' =>
                        'Movimientos anteriores sin variante asignada',
                    'unidad_medida' => $producto['unidad_medida'] ?? '',
                    'abreviatura' => $producto['abreviatura'] ?? '',
                    'stock' => $stockHistorico,
                    'estado_stock' => $this->obtenerEstadoStock($stockHistorico, $producto['abreviatura'] ?? ''),
                    'presentaciones' =>
                        $presentacionesSinVariante[$idProducto] ?? [],
                    'es_historico' => true
                ];
            }

            if (
                empty($variantesProducto) &&
                !isset($stockMovimientos[$idProducto]['historico'])
            ) {
                $filas[] = [
                    'id_producto' => $idProducto,
                    'id_variante' => null,
                    'id_marca' => null,
                    'id_color' => null,
                    'id_unidad_base' => $producto['id_unidad_base'],
                    'nombre_producto' => $producto['nombre_producto'],
                    'nombre_categoria' => $producto['nombre_categoria'],
                    'codigo_variante' => '',
                    'nombre_marca' => '',
                    'nombre_color' => '',
                    'descripcion_variante' => '',
                    'unidad_medida' => $producto['unidad_medida'] ?? '',
                    'abreviatura' => $producto['abreviatura'] ?? '',
                    'stock' => 0,
                    'estado_stock' => 'Sin stock',
                    'presentaciones' =>
                        $presentacionesSinVariante[$idProducto] ?? [],
                    'es_historico' => false
                ];
            }
        }

        $datosProductos = [];

        foreach ($productos as $producto) {
            $datosProductos[$producto['id_producto']] = $producto;
        }

        $filasFiltradas = array_filter(
            $filas,
            function ($fila) use (
                $buscar,
                $categoria,
                $marca,
                $color,
                $stockFiltro,
                $unidad,
                $datosProductos
            ) {
                $producto = $datosProductos[$fila['id_producto']] ?? [];

                if ($buscar !== '') {
                    $datosBusqueda = [
                        $fila['nombre_producto'],
                        $fila['nombre_categoria'],
                        $fila['codigo_variante'],
                        $fila['nombre_marca'],
                        $fila['nombre_color'],
                        $fila['descripcion_variante'],
                        $fila['unidad_medida'],
                        $fila['abreviatura']
                    ];

                    foreach ($fila['presentaciones'] as $presentacion) {
                        $datosBusqueda[] =
                            $presentacion['nombre_presentacion'] ?? '';
                    }

                    $texto = mb_strtolower(
                        implode(' ', array_filter($datosBusqueda, 'is_scalar')),
                        'UTF-8'
                    );

                    if (
                        mb_strpos(
                            $texto,
                            mb_strtolower($buscar, 'UTF-8')
                        ) === false
                    ) {
                        return false;
                    }
                }

                if (
                    $categoria !== null &&
                    $categoria !== '' &&
                    (string) ($producto['id_categoria'] ?? '') !== (string) $categoria
                ) {
                    return false;
                }

                if (
                    $marca !== null &&
                    $marca !== '' &&
                    (string) ($fila['id_marca'] ?? '') !== (string) $marca
                ) {
                    return false;
                }

                if (
                    $color !== null &&
                    $color !== '' &&
                    (string) ($fila['id_color'] ?? '') !== (string) $color
                ) {
                    return false;
                }

                if (
                    $unidad !== null &&
                    $unidad !== '' &&
                    (string) ($producto['id_unidad_base'] ?? '') !== (string) $unidad
                ) {
                    return false;
                }

                if ($stockFiltro !== null && $stockFiltro !== '') {
                    $estados = [
                        'disponible' => 'Disponible',
                        'bajo' => 'Stock bajo',
                        'sin_stock' => 'Sin stock'
                    ];

                    $estadoEsperado = $estados[$stockFiltro] ?? null;

                    if (
                        $estadoEsperado !== null &&
                        $fila['estado_stock'] !== $estadoEsperado
                    ) {
                        return false;
                    }
                }

                return true;
            }
        );

        return view('inventario/productos/index', [
            'titulo' => 'Inventario de productos',
            'productos' => array_values($filasFiltradas),
            'categorias' => $this->categoriaModel
                ->orderBy('nombre_categoria', 'ASC')->findAll(),
            'marcas' => $this->marcaModel
                ->where('estado', 1)->orderBy('nombre_marca', 'ASC')->findAll(),
            'colores' => $this->colorModel
                ->where('estado', 1)->orderBy('nombre_color', 'ASC')->findAll(),
            'unidades' => $this->obtenerUnidadesActivas(),
            'buscar' => $buscar,
            'categoriaSeleccionada' => $categoria,
            'marcaSeleccionada' => $marca,
            'colorSeleccionado' => $color,
            'stockSeleccionado' => $stockFiltro,
            'unidadSeleccionada' => $unidad
        ]);
    }

    // =====================================================
    // FORMULARIO DE CREACIÓN
    // =====================================================

    public function crear()
    {
        $categorias = $this->categoriaModel
            ->orderBy('nombre_categoria', 'ASC')
            ->findAll();

        $atributosPorCategoria = [];

        foreach ($categorias as $categoria) {
            $atributos = $this->obtenerAtributosActivos(
                (int) $categoria['id_categoria']
            );

            $atributosPorCategoria[$categoria['id_categoria']] = [
                'variante' => $atributos
            ];
        }

        return view('inventario/productos/crear', [
            'titulo' => 'Registrar producto',
            'categorias' => $categorias,
            'unidades' => $this->obtenerUnidadesActivas(),
            'marcas' => $this->marcaModel
                ->where('estado', 1)->orderBy('nombre_marca', 'ASC')->findAll(),
            'colores' => $this->colorModel
                ->where('estado', 1)->orderBy('nombre_color', 'ASC')->findAll(),
            'atributosPorCategoria' => $atributosPorCategoria
        ]);
    }

    // =====================================================
    // REGISTRAR PRODUCTO
    // =====================================================

    public function guardar()
    {
        $idCategoria = $this->request->getPost('id_categoria');
        $idUnidadBase = $this->request->getPost('id_unidad_base');
        $nombre = trim((string) $this->request->getPost('nombre_producto'));

        $nombres = $this->request->getPost('nombre_presentacion') ?? [];
        $contenidos = $this->request->getPost('contenido_presentacion') ?? [];
        $precios = $this->request->getPost('precio_venta') ?? [];
        $variables = $this->request->getPost('permite_contenido_variable') ?? [];
        $variantesPresentacion =
            $this->request->getPost('id_variante_presentacion') ?? [];

        $codigos = $this->request->getPost('codigo_variante') ?? [];
        $marcas = $this->request->getPost('id_marca') ?? [];
        $colores = $this->request->getPost('id_color') ?? [];
        $descripciones =
            $this->request->getPost('descripcion_variante') ?? [];

        $atributosVariante =
            $this->request->getPost('atributos_variante') ?? [];

        if (
            empty($idCategoria) ||
            empty($idUnidadBase) ||
            $nombre === ''
        ) {
            return redirect()->back()->withInput()
                ->with('error', 'Complete el nombre, la categoría y la unidad de control.');
        }

        if (!$this->categoriaModel->find($idCategoria)) {
            return redirect()->back()->withInput()
                ->with('error', 'La categoría seleccionada no existe.');
        }

        if (!$this->unidadModel->find($idUnidadBase)) {
            return redirect()->back()->withInput()
                ->with('error', 'La unidad de control seleccionada no existe.');
        }

        $existe = $this->productoModel
            ->where('nombre_producto', $nombre)
            ->first();

        if ($existe) {
            return redirect()->back()->withInput()
                ->with('error', 'Ese producto ya está registrado.');
        }

        try {
            $this->validarArreglosPost([
                $nombres, $contenidos, $precios, $variables,
                $variantesPresentacion, $codigos, $marcas, $colores,
                $descripciones, $atributosVariante
            ]);

            $atributosPorId = $this->obtenerAtributosPorId(
                $this->obtenerAtributosActivos((int) $idCategoria)
            );

            $variantes = [];
            $codigosUsados = [];

            foreach ($codigos as $i => $codigo) {
                $codigo = trim((string) $codigo);
                $idMarca = !empty($marcas[$i]) ? (int) $marcas[$i] : null;
                $idColor = !empty($colores[$i]) ? (int) $colores[$i] : null;
                $descripcion = trim((string) ($descripciones[$i] ?? ''));

                $atributosFila = $atributosVariante[$i] ?? [];

                if (!is_array($atributosFila)) {
                    throw new \Exception(
                        'Las características de una variante no son válidas.'
                    );
                }

                $valoresVariante = $this->validarAtributosRecibidos(
                    $atributosFila,
                    $atributosPorId
                );

                if (
                    $codigo === '' &&
                    $idMarca === null &&
                    $idColor === null &&
                    $descripcion === '' &&
                    empty($valoresVariante)
                ) {
                    // Variante única sin datos: se registra como "Variante inicial".
                    if (count($codigos) > 1) {
                        throw new \Exception(
                            'Completá al menos un dato (código, marca, color o descripción) en cada variante.'
                        );
                    }

                    $descripcion = 'Variante inicial';
                }

                if ($codigo !== '') {
                    $codigoClave = mb_strtolower($codigo, 'UTF-8');

                    if (in_array($codigoClave, $codigosUsados, true)) {
                        throw new \Exception(
                            'No puede repetir el código de una variante.'
                        );
                    }

                    $codigosUsados[] = $codigoClave;

                    if ($this->varianteModel
                        ->where('codigo_variante', $codigo)->first()) {
                        throw new \Exception(
                            'El código ' . $codigo . ' ya está registrado.'
                        );
                    }
                }

                if (
                    $idMarca !== null &&
                    !$this->marcaModel->where('id_marca', $idMarca)
                        ->where('estado', 1)->first()
                ) {
                    throw new \Exception('La marca seleccionada no es válida.');
                }

                if (
                    $idColor !== null &&
                    !$this->colorModel->where('id_color', $idColor)
                        ->where('estado', 1)->first()
                ) {
                    throw new \Exception('El color seleccionado no es válido.');
                }

                $variantes[] = [
                    'indice' => (int) $i,
                    'codigo_variante' => $codigo !== '' ? $codigo : null,
                    'id_marca' => $idMarca,
                    'id_color' => $idColor,
                    'descripcion_variante' => $descripcion !== '' ? $descripcion : null,
                    'atributos' => $valoresVariante
                ];
            }

            if (count($nombres) === 0) {
                throw new \Exception(
                    'Debe agregar al menos una presentación.'
                );
            }

            $presentaciones = [];
            $presentacionesUsadas = [];
            $indicesVariantes = array_column($variantes, 'indice');

            foreach ($nombres as $i => $nombrePresentacion) {
                $nombrePresentacion = trim((string) $nombrePresentacion);
                $contenidoRaw = $contenidos[$i] ?? '';
                $precioRaw = $precios[$i] ?? '';

                if ($nombrePresentacion === '' || $contenidoRaw === '' || $precioRaw === '') {
                    throw new \Exception(
                        'Complete todos los datos de las presentaciones.'
                    );
                }

                $contenido = parsear_numero_decimal($contenidoRaw);
                $precio = parsear_monto_gs($precioRaw);

                if ($contenido === null || $contenido <= 0) {
                    throw new \Exception('El contenido debe ser mayor que cero.');
                }

                if ($precio === null || $precio < 0) {
                    throw new \Exception('El precio de venta no es válido.');
                }

                $indiceVariante = $variantesPresentacion[$i] ?? '';

                if ($indiceVariante !== '' && $indiceVariante !== null) {
                    $indiceVariante = (int) $indiceVariante;

                    if (!in_array($indiceVariante, $indicesVariantes, true)) {
                        throw new \Exception(
                            'La variante seleccionada para una presentación no es válida.'
                        );
                    }
                } else {
                    $indiceVariante = null;
                }

                $clave = mb_strtolower($nombrePresentacion, 'UTF-8')
                    . '|' . (float) $contenido
                    . '|' . (string) $indiceVariante;

                if (in_array($clave, $presentacionesUsadas, true)) {
                    throw new \Exception(
                        'No puede registrar dos veces la misma presentación para una variante.'
                    );
                }

                $presentacionesUsadas[] = $clave;

                $presentaciones[] = [
                    'indice_variante' => $indiceVariante,
                    'nombre_presentacion' => $nombrePresentacion,
                    'factor_conversion' => (float) $contenido,
                    'precio_venta' => (float) $precio,
                    'permite_contenido_variable' => !empty($variables[$i]) ? 1 : 0
                ];
            }
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()
                ->with('error', $e->getMessage());
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $idProducto = $this->productoModel->insert([
                'id_categoria' => $idCategoria,
                'id_unidad_base' => $idUnidadBase,
                'nombre_producto' => $nombre
            ], true);

            if (!$idProducto) {
                throw new \Exception('No se pudo guardar el producto.');
            }

            $idsVariantesGuardadas = [];

            foreach ($variantes as $variante) {
                $idVariante = $this->varianteModel->insert([
                    'id_producto' => $idProducto,
                    'id_marca' => $variante['id_marca'],
                    'id_color' => $variante['id_color'],
                    'codigo_variante' => $variante['codigo_variante'],
                    'descripcion_variante' => $variante['descripcion_variante'],
                    'estado' => 1
                ], true);

                if (!$idVariante) {
                    throw new \Exception(
                        'No se pudo guardar una variante del producto.'
                    );
                }

                $idsVariantesGuardadas[$variante['indice']] = $idVariante;

                // CORREGIDO: antes usaba claves que no existen en este arreglo
                // ('recibio_atributos' e 'id_variante') y rompía el guardado.
                $this->guardarAtributosVariante(
                    $idVariante,
                    $variante['atributos']
                );
            }

            foreach ($presentaciones as $presentacion) {
                $idVariantePresentacion = null;

                if ($presentacion['indice_variante'] !== null) {
                    $idVariantePresentacion =
                        $idsVariantesGuardadas[
                            $presentacion['indice_variante']
                        ] ?? null;

                    if (!$idVariantePresentacion) {
                        throw new \Exception(
                            'No se encontró la variante asociada a una presentación.'
                        );
                    }
                }

                if (!$this->presentacionModel->insert([
                    'id_producto' => $idProducto,
                    'id_variante' => $idVariantePresentacion,
                    'nombre_presentacion' => $presentacion['nombre_presentacion'],
                    'factor_conversion' => $presentacion['factor_conversion'],
                    'precio_venta' => $presentacion['precio_venta'],
                    'permite_contenido_variable' =>
                        $presentacion['permite_contenido_variable']
                ])) {
                    throw new \Exception(
                        'No se pudo guardar una presentación.'
                    );
                }
            }

            if (!$db->transStatus()) {
                throw new \Exception('La transacción no pudo completarse.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'Error al registrar producto: ' . $e->getMessage());

            return redirect()->back()->withInput()
                ->with('error', 'No se pudo registrar el producto. ' . $e->getMessage());
        }

        return redirect()->to('/inventario/productos')
            ->with('success', 'Producto registrado correctamente.');
    }

    // =====================================================
    // ADMINISTRACIÓN DE CARACTERÍSTICAS
    // =====================================================

    public function guardarAtributoRapido()
    {
        $id = $this->request->getPost('id_atributo');
        $idCategoria = (int) $this->request->getPost('id_categoria');
        $nombre = trim((string) $this->request->getPost('nombre_atributo'));
        $tipoRecibido = strtolower(trim((string) $this->request->getPost('tipo_dato')));

        // Todas las características pertenecen a la variante.
        $nivel = 'Variante';

        // CORREGIDO: el tipo se normaliza sin importar mayúsculas.
        $tiposValidos = [
            'texto' => 'Texto',
            'numero' => 'Numero',
            'fecha' => 'Fecha',
            'booleano' => 'Booleano'
        ];

        $tipo = $tiposValidos[$tipoRecibido] ?? null;

        $responder = function ($estado, $datos) {
            return $this->response->setStatusCode($estado)
                ->setJSON($datos + ['csrfHash' => csrf_hash()]);
        };

        if ($idCategoria <= 0 || !$this->categoriaModel->find($idCategoria)) {
            return $responder(422, [
                'ok' => false,
                'mensaje' => 'Seleccioná una categoría válida.'
            ]);
        }

        if ($nombre === '' || mb_strlen($nombre, 'UTF-8') > 100) {
            return $responder(422, [
                'ok' => false,
                'mensaje' => 'Ingresá un nombre válido de hasta 100 caracteres.'
            ]);
        }

        if ($tipo === null) {
            return $responder(422, [
                'ok' => false,
                'mensaje' => 'El tipo de dato seleccionado no es válido.'
            ]);
        }

        $db = \Config\Database::connect();
        $transIniciada = false;

        try {
            $duplicado = $this->atributoModel
                ->where('nombre_atributo', $nombre)
                ->first();

            if (
                $duplicado &&
                (string) $duplicado['id_atributo'] !== (string) $id
            ) {
                return $responder(409, [
                    'ok' => false,
                    'mensaje' => 'Ya existe una característica con ese nombre.'
                ]);
            }

            $db->transBegin();
            $transIniciada = true;

            $datos = [
                'nombre_atributo' => $nombre,
                'tipo_dato' => $tipo,
                'nivel_aplicacion' => $nivel,
                'estado' => 1
            ];

            if ($id !== null && $id !== '') {
                $atributo = $this->atributoModel->find($id);

                if (!$atributo) {
                    throw new \Exception('La característica no existe.');
                }

                $usoVariante = $db->table('variante_atributo_valor')
                    ->where('id_atributo', $id)
                    ->countAllResults();

                $cambioTipo =
                    strtolower((string) $atributo['tipo_dato']) !== strtolower($tipo);

                if ($usoVariante > 0 && $cambioTipo) {
                    throw new \Exception(
                        'No se puede cambiar el tipo de una característica que ya tiene valores registrados.'
                    );
                }

                if ($this->atributoModel->update($id, $datos) === false) {
                    throw new \Exception('No se pudo actualizar la característica.');
                }

                $idGuardado = (int) $id;
            } else {
                $idGuardado = $this->atributoModel->insert($datos, true);

                if (!$idGuardado) {
                    throw new \Exception('No se pudo registrar la característica.');
                }
            }

            // La característica se asocia directamente a la categoría.
            $relacion = $db->table('categoria_atributo')
                ->where('id_categoria', $idCategoria)
                ->where('id_atributo', $idGuardado)
                ->get()
                ->getRowArray();

            if (!$relacion) {
                $ultimo = $db->table('categoria_atributo')
                    ->selectMax('orden', 'maximo')
                    ->where('id_categoria', $idCategoria)
                    ->get()
                    ->getRowArray();

                if (!$db->table('categoria_atributo')->insert([
                    'id_categoria' => $idCategoria,
                    'id_atributo' => $idGuardado,
                    'obligatorio' => 0,
                    'orden' => ((int) ($ultimo['maximo'] ?? 0)) + 1
                ])) {
                    throw new \Exception(
                        'No se pudo asociar la característica con la categoría.'
                    );
                }
            }

            if (!$db->transStatus()) {
                throw new \Exception('No se pudo completar el registro.');
            }

            $db->transCommit();

            return $responder(200, [
                'ok' => true,
                'id' => $idGuardado,
                'id_categoria' => $idCategoria,
                'nombre' => $nombre,
                'tipo' => $tipo,
                'nivel_aplicacion' => $nivel,
                'mensaje' => 'Característica guardada correctamente.'
            ]);
        } catch (\Throwable $e) {
            if ($transIniciada) {
                $db->transRollback();
            }

            log_message('error', 'Error al guardar característica: ' . $e->getMessage());

            return $responder(500, [
                'ok' => false,
                'mensaje' => $e->getMessage()
            ]);
        }
    }

    public function desactivarAtributoRapido($id)
    {
        $atributo = $this->atributoModel->find($id);

        if (!$atributo) {
            return $this->response->setStatusCode(404)->setJSON([
                'ok' => false,
                'mensaje' => 'La característica no existe.',
                'csrfHash' => csrf_hash()
            ]);
        }

        try {
            if (!$this->atributoModel->update($id, ['estado' => 0])) {
                throw new \Exception('No se pudo desactivar la característica.');
            }

            return $this->response->setJSON([
                'ok' => true,
                'mensaje' => 'Característica desactivada correctamente.',
                'csrfHash' => csrf_hash()
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Error al desactivar característica: ' . $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'ok' => false,
                'mensaje' => 'No se pudo desactivar la característica.',
                'csrfHash' => csrf_hash()
            ]);
        }
    }

    // =====================================================
    // REGISTRO RÁPIDO DE CATEGORÍA
    // =====================================================

    public function guardarCategoriaRapida()
    {
        $nombre = trim((string) $this->request->getPost('nombre'));

        if ($nombre === '' || mb_strlen($nombre, 'UTF-8') > 50) {
            return $this->response->setStatusCode(422)->setJSON([
                'ok' => false,
                'mensaje' => 'Ingresá el nombre de la categoría (máximo 50 caracteres).',
                'csrfHash' => csrf_hash()
            ]);
        }

        $existe = $this->categoriaModel
            ->where('LOWER(nombre_categoria) =', mb_strtolower($nombre, 'UTF-8'))
            ->first();

        if ($existe) {
            return $this->response->setStatusCode(409)->setJSON([
                'ok' => false,
                'mensaje' => 'Esa categoría ya está registrada.',
                'csrfHash' => csrf_hash()
            ]);
        }

        try {
            $idCategoria = $this->categoriaModel->insert([
                'nombre_categoria' => $nombre
            ], true);

            if (!$idCategoria) {
                throw new \Exception('No se pudo guardar la categoría.');
            }

            return $this->response->setJSON([
                'ok' => true,
                'id' => $idCategoria,
                'nombre' => $nombre,
                'mensaje' => 'Categoría registrada correctamente.',
                'csrfHash' => csrf_hash()
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Error al crear categoría: ' . $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'ok' => false,
                'mensaje' => 'No se pudo registrar la categoría.',
                'csrfHash' => csrf_hash()
            ]);
        }
    }

    // =====================================================
    // REGISTRO RÁPIDO DE MARCA
    // =====================================================

    public function guardarMarcaRapida()
    {
        $nombre = trim((string) $this->request->getPost('nombre'));

        if ($nombre === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'ok' => false,
                'mensaje' => 'Ingresá el nombre de la marca.',
                'csrfHash' => csrf_hash()
            ]);
        }

        $existe = $this->marcaModel
            ->where('LOWER(nombre_marca) =', mb_strtolower($nombre, 'UTF-8'))
            ->first();

        if ($existe) {
            return $this->response->setStatusCode(409)->setJSON([
                'ok' => false,
                'mensaje' => 'Esa marca ya está registrada.',
                'csrfHash' => csrf_hash()
            ]);
        }

        try {
            $id = $this->marcaModel->insert([
                'nombre_marca' => $nombre,
                'estado' => 1
            ], true);

            if (!$id) {
                throw new \Exception('No se pudo guardar la marca.');
            }

            return $this->response->setJSON([
                'ok' => true,
                'id' => $id,
                'nombre' => $nombre,
                'mensaje' => 'Marca registrada correctamente.',
                'csrfHash' => csrf_hash()
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Error al crear marca: ' . $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'ok' => false,
                'mensaje' => 'No se pudo registrar la marca.',
                'csrfHash' => csrf_hash()
            ]);
        }
    }

    // =====================================================
    // REGISTRO RÁPIDO DE COLOR
    // =====================================================

    public function guardarColorRapida()
    {
        $nombre = trim((string) $this->request->getPost('nombre'));
        $codigoHex = trim((string) $this->request->getPost('codigo_hex'));

        if ($nombre === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'ok' => false,
                'mensaje' => 'Ingresá el nombre del color.',
                'csrfHash' => csrf_hash()
            ]);
        }

        if (
            $codigoHex !== '' &&
            !preg_match('/^#[0-9A-Fa-f]{6}$/', $codigoHex)
        ) {
            return $this->response->setStatusCode(422)->setJSON([
                'ok' => false,
                'mensaje' => 'El código hexadecimal no es válido.',
                'csrfHash' => csrf_hash()
            ]);
        }

        $existe = $this->colorModel
            ->where('LOWER(nombre_color) =', mb_strtolower($nombre, 'UTF-8'))
            ->first();

        if ($existe) {
            return $this->response->setStatusCode(409)->setJSON([
                'ok' => false,
                'mensaje' => 'Ese color ya está registrado.',
                'csrfHash' => csrf_hash()
            ]);
        }

        try {
            $id = $this->colorModel->insert([
                'nombre_color' => $nombre,
                'codigo_hex' => $codigoHex !== '' ? $codigoHex : null,
                'estado' => 1
            ], true);

            if (!$id) {
                throw new \Exception('No se pudo guardar el color.');
            }

            return $this->response->setJSON([
                'ok' => true,
                'id' => $id,
                'nombre' => $nombre,
                'codigo_hex' => $codigoHex,
                'mensaje' => 'Color registrado correctamente.',
                'csrfHash' => csrf_hash()
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Error al crear color: ' . $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'ok' => false,
                'mensaje' => 'No se pudo registrar el color.',
                'csrfHash' => csrf_hash()
            ]);
        }
    }

    // =====================================================
    // VER DETALLE DEL PRODUCTO
    // =====================================================

    public function ver($id)
    {
        $producto = $this->productoModel
            ->select('
                producto.*,
                categoria_producto.nombre_categoria,
                unidad_medida.nombre_unidad,
                unidad_medida.abreviatura
            ')
            ->join(
                'categoria_producto',
                'categoria_producto.id_categoria = producto.id_categoria'
            )
            ->join(
                'unidad_medida',
                'unidad_medida.id_unidad = producto.id_unidad_base',
                'left'
            )
            ->where('producto.id_producto', $id)
            ->first();

        if (!$producto) {
            return redirect()->to('/inventario/productos')
                ->with('error', 'Producto no encontrado.');
        }

        $db = \Config\Database::connect();

        $variantes = $this->varianteModel
            ->select('
                producto_variante.*,
                marca.nombre_marca,
                color.nombre_color
            ')
            ->join(
                'marca',
                'marca.id_marca = producto_variante.id_marca',
                'left'
            )
            ->join(
                'color',
                'color.id_color = producto_variante.id_color',
                'left'
            )
            ->where('producto_variante.id_producto', $id)
            ->where('producto_variante.estado', 1)
            ->orderBy('producto_variante.id_variante', 'ASC')
            ->findAll();

        $presentaciones = $this->presentacionModel
            ->where('id_producto', $id)
            ->orderBy('factor_conversion', 'ASC')
            ->findAll();

        $presentacionesPorVariante = [];
        $presentacionesSinVariante = [];

        foreach ($presentaciones as $presentacion) {
            if ($presentacion['id_variante'] === null) {
                $presentacionesSinVariante[] = $presentacion;
            } else {
                $presentacionesPorVariante[$presentacion['id_variante']][] =
                    $presentacion;
            }
        }

        $stockTotal = 0;
        $stockHistorico = 0;

        foreach ($variantes as &$variante) {
            $entrada = $db->table('movimiento_inventario')
                ->selectSum('cantidad', 'total')
                ->where('id_producto', $id)
                ->where('id_variante', $variante['id_variante'])
                ->where('tipo_movimiento', 'Entrada')
                ->get()->getRowArray();

            $salida = $db->table('movimiento_inventario')
                ->selectSum('cantidad', 'total')
                ->where('id_producto', $id)
                ->where('id_variante', $variante['id_variante'])
                ->where('tipo_movimiento', 'Salida')
                ->get()->getRowArray();

            $stock = (float) ($entrada['total'] ?? 0)
                - (float) ($salida['total'] ?? 0);

            $variante['stock_actual'] = $stock;
            $variante['estado_stock'] = $this->obtenerEstadoStock($stock, $producto['abreviatura'] ?? '');
            $variante['presentaciones'] =
                $presentacionesPorVariante[$variante['id_variante']] ?? [];
            $variante['atributos'] =
                $this->obtenerDatosAtributosVariante($variante['id_variante']);

            // Compatibilidad con la vista: ya no se manejan rollos.
            $variante['rollos'] = [];

            $stockTotal += $stock;
        }

        unset($variante);

        // CORREGIDO: condición IS NULL explícita.
        $historico = $db->table('movimiento_inventario')
            ->select('tipo_movimiento, SUM(cantidad) AS total')
            ->where('id_producto', $id)
            ->where('id_variante IS NULL', null, false)
            ->groupBy('tipo_movimiento')
            ->get()->getResultArray();

        foreach ($historico as $movimiento) {
            if (strtolower($movimiento['tipo_movimiento']) === 'entrada') {
                $stockHistorico += (float) $movimiento['total'];
            } elseif (strtolower($movimiento['tipo_movimiento']) === 'salida') {
                $stockHistorico -= (float) $movimiento['total'];
            }
        }

        $stockTotal += $stockHistorico;

        $movimientos = $db->table('movimiento_inventario m')
            ->select('m.id_movimiento, m.fecha, m.tipo_movimiento, m.cantidad, v.codigo_variante, ma.nombre_marca, co.nombre_color')
            ->join('producto_variante v', 'v.id_variante = m.id_variante', 'left')
            ->join('marca ma', 'ma.id_marca = v.id_marca', 'left')
            ->join('color co', 'co.id_color = v.id_color', 'left')
            ->where('m.id_producto', $id)
            ->orderBy('m.fecha', 'DESC')
            ->orderBy('m.id_movimiento', 'DESC')
            ->limit(15)
            ->get()->getResultArray();

        $producto['stock_actual'] = $stockTotal;
        $producto['estado_stock'] = $this->obtenerEstadoStock($stockTotal, $producto['abreviatura'] ?? '');
        $producto['presentaciones'] = $presentaciones;

        return view('inventario/productos/ver', [
            'titulo' => 'Detalle del producto',
            'producto' => $producto,
            'variantes' => $variantes,
            'presentacionesSinVariante' => $presentacionesSinVariante,
            'stockHistorico' => $stockHistorico,
            'movimientos' => $movimientos
        ]);
    }

    // =====================================================
    // FORMULARIO DE EDICIÓN
    // =====================================================

    public function editar($id)
    {
        $producto = $this->productoModel->find($id);

        if (!$producto) {
            return redirect()->to('/inventario/productos')
                ->with('error', 'Producto no encontrado.');
        }

        $presentaciones = $this->presentacionModel
            ->where('id_producto', $id)
            ->orderBy('factor_conversion', 'ASC')
            ->findAll();

        $variantes = $this->varianteModel
            ->select('
                producto_variante.*,
                marca.nombre_marca,
                color.nombre_color
            ')
            ->join(
                'marca',
                'marca.id_marca = producto_variante.id_marca',
                'left'
            )
            ->join(
                'color',
                'color.id_color = producto_variante.id_color',
                'left'
            )
            ->where('producto_variante.id_producto', $id)
            ->orderBy('producto_variante.id_variante', 'ASC')
            ->findAll();

        foreach ($variantes as &$variante) {
            $variante['atributos'] =
                $this->obtenerDatosAtributosVariante($variante['id_variante']);
        }

        unset($variante);

        $atributos = $this->obtenerAtributosActivos(
            (int) $producto['id_categoria']
        );

        $atributosVariante = $atributos;

        return view('inventario/productos/editar', [
            'titulo' => 'Editar producto',
            'producto' => $producto,
            'presentaciones' => $presentaciones,
            'variantes' => $variantes,
            'categorias' => $this->categoriaModel
                ->orderBy('nombre_categoria', 'ASC')->findAll(),
            'unidades' => $this->obtenerUnidadesActivas(),
            'marcas' => $this->marcaModel
                ->where('estado', 1)->orderBy('nombre_marca', 'ASC')->findAll(),
            'colores' => $this->colorModel
                ->where('estado', 1)->orderBy('nombre_color', 'ASC')->findAll(),
            'atributosVariante' => $atributosVariante
        ]);
    }

    // =====================================================
    // ACTUALIZAR PRODUCTO, CARACTERÍSTICAS, VARIANTES
    // Y PRESENTACIONES
    // =====================================================

    public function actualizar($id)
    {
        $producto = $this->productoModel->find($id);

        if (!$producto) {
            return redirect()->to('/inventario/productos')
                ->with('error', 'El producto no existe.');
        }

        $idCategoria = $this->request->getPost('id_categoria');
        $idUnidadBase = $this->request->getPost('id_unidad_base');
        $nombre = trim((string) $this->request->getPost('nombre_producto'));

        $idsPresentacion = $this->request->getPost('id_presentacion') ?? [];
        $idsVariantesPresentacion =
            $this->request->getPost('id_variante_presentacion') ?? [];
        $nombres = $this->request->getPost('nombre_presentacion') ?? [];
        $contenidos = $this->request->getPost('contenido_presentacion') ?? [];
        $precios = $this->request->getPost('precio_venta') ?? [];
        $variables =
            $this->request->getPost('permite_contenido_variable') ?? [];

        $variantesPost = $this->request->getPost('variantes') ?? [];

        if (
            empty($idCategoria) ||
            empty($idUnidadBase) ||
            $nombre === ''
        ) {
            return redirect()->back()->withInput()
                ->with('error', 'Complete el nombre, la categoría y la unidad de control.');
        }

        if (!$this->categoriaModel->find($idCategoria)) {
            return redirect()->back()->withInput()
                ->with('error', 'La categoría seleccionada no existe.');
        }

        if (!$this->unidadModel->find($idUnidadBase)) {
            return redirect()->back()->withInput()
                ->with('error', 'La unidad de control seleccionada no existe.');
        }

        $existe = $this->productoModel
            ->where('nombre_producto', $nombre)
            ->where('id_producto !=', $id)
            ->first();

        if ($existe) {
            return redirect()->back()->withInput()
                ->with('error', 'Ese nombre de producto ya está registrado.');
        }

        try {
            $this->validarArreglosPost([
                $idsPresentacion,
                $idsVariantesPresentacion,
                $nombres,
                $contenidos,
                $precios,
                $variables,
                $variantesPost
            ]);

            if (count($nombres) === 0) {
                throw new \Exception(
                    'Debe existir al menos una presentación para el producto.'
                );
            }

            $atributosPorId = $this->obtenerAtributosPorId(
                $this->obtenerAtributosActivos((int) $idCategoria)
            );

            $variantesProducto = $this->varianteModel
                ->where('id_producto', $id)
                ->findAll();

            $variantesPorId = [];

            foreach ($variantesProducto as $variante) {
                $variantesPorId[(int) $variante['id_variante']] = $variante;
            }

            $presentaciones = [];
            $presentacionesUsadas = [];

            foreach ($nombres as $i => $nombrePresentacion) {
                $nombrePresentacion = trim((string) $nombrePresentacion);
                $contenidoRaw = $contenidos[$i] ?? '';
                $precioRaw = $precios[$i] ?? '';
                $idPresentacion = $idsPresentacion[$i] ?? null;
                $idVariante = $idsVariantesPresentacion[$i] ?? '';

                if ($nombrePresentacion === '' || $contenidoRaw === '' || $precioRaw === '') {
                    throw new \Exception(
                        'Complete todos los datos de las presentaciones.'
                    );
                }

                $contenido = parsear_numero_decimal($contenidoRaw);
                $precio = parsear_monto_gs($precioRaw);

                if ($contenido === null || $contenido <= 0) {
                    throw new \Exception('El contenido debe ser mayor que cero.');
                }

                if ($precio === null || $precio < 0) {
                    throw new \Exception('El precio de venta no es válido.');
                }

                if ($idVariante !== '' && $idVariante !== null) {
                    $idVariante = (int) $idVariante;

                    if (!isset($variantesPorId[$idVariante])) {
                        throw new \Exception(
                            'Una presentación tiene una variante que no pertenece al producto.'
                        );
                    }
                } else {
                    $idVariante = null;
                }

                if ($idPresentacion !== null && $idPresentacion !== '') {
                    $idPresentacion = (int) $idPresentacion;

                    $existente = $this->presentacionModel
                        ->where('id_presentacion', $idPresentacion)
                        ->where('id_producto', $id)
                        ->first();

                    if (!$existente) {
                        throw new \Exception(
                            'Una de las presentaciones no pertenece al producto.'
                        );
                    }
                } else {
                    $idPresentacion = null;
                }

                $clave = mb_strtolower($nombrePresentacion, 'UTF-8')
                    . '|' . (float) $contenido
                    . '|' . (string) $idVariante;

                if (in_array($clave, $presentacionesUsadas, true)) {
                    throw new \Exception(
                        'No puede repetir la misma presentación para una variante.'
                    );
                }

                $presentacionesUsadas[] = $clave;

                $presentaciones[] = [
                    'id_presentacion' => $idPresentacion,
                    'id_variante' => $idVariante,
                    'nombre_presentacion' => $nombrePresentacion,
                    'factor_conversion' => (float) $contenido,
                    'precio_venta' => (float) $precio,
                    'permite_contenido_variable' => !empty($variables[$i]) ? 1 : 0
                ];
            }

            $variantesAActualizar = [];

            foreach ($variantesPost as $idVariante => $datos) {
                if (!is_array($datos)) {
                    throw new \Exception('Los datos de una variante no son válidos.');
                }

                $idVariante = (int) $idVariante;

                if (!isset($variantesPorId[$idVariante])) {
                    throw new \Exception(
                        'Se encontró una variante que no pertenece a este producto.'
                    );
                }

                $codigo = trim((string) ($datos['codigo_variante'] ?? ''));
                $idMarca = !empty($datos['id_marca'])
                    ? (int) $datos['id_marca'] : null;
                $idColor = !empty($datos['id_color'])
                    ? (int) $datos['id_color'] : null;
                $descripcion = trim(
                    (string) ($datos['descripcion_variante'] ?? '')
                );

                if ($codigo !== '') {
                    $duplicado = $this->varianteModel
                        ->where('codigo_variante', $codigo)
                        ->where('id_variante !=', $idVariante)
                        ->first();

                    if ($duplicado) {
                        throw new \Exception(
                            'El código de variante "' . $codigo . '" ya está registrado.'
                        );
                    }
                }

                if (
                    $idMarca !== null &&
                    !$this->marcaModel->where('id_marca', $idMarca)
                        ->where('estado', 1)->first()
                ) {
                    throw new \Exception(
                        'La marca seleccionada para una variante no es válida.'
                    );
                }

                if (
                    $idColor !== null &&
                    !$this->colorModel->where('id_color', $idColor)
                        ->where('estado', 1)->first()
                ) {
                    throw new \Exception(
                        'El color seleccionado para una variante no es válido.'
                    );
                }

                /*
                 * Las características de cada variante llegan como:
                 * variantes[id_variante][atributos][id_atributo]
                 */
                $recibioAtributosVariante = array_key_exists('atributos', $datos);

                $atributosVariantePost = $datos['atributos'] ?? [];

                if (!is_array($atributosVariantePost)) {
                    throw new \Exception(
                        'Las características de una variante no son válidas.'
                    );
                }

                $valoresVariante = [];

                if ($recibioAtributosVariante) {
                    $valoresVariante = $this->validarAtributosRecibidos(
                        $atributosVariantePost,
                        $atributosPorId
                    );
                }

                $variantesAActualizar[] = [
                    'id_variante' => $idVariante,
                    'id_marca' => $idMarca,
                    'id_color' => $idColor,
                    'codigo_variante' => $codigo !== '' ? $codigo : null,
                    'descripcion_variante' =>
                        $descripcion !== '' ? $descripcion : null,
                    'atributos' => $valoresVariante,
                    'recibio_atributos' => $recibioAtributosVariante
                ];
            }
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()
                ->with('error', $e->getMessage());
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            if ($this->productoModel->update($id, [
                'id_categoria' => $idCategoria,
                'id_unidad_base' => $idUnidadBase,
                'nombre_producto' => $nombre
            ]) === false) {
                throw new \Exception(
                    'No se pudieron actualizar los datos del producto.'
                );
            }

            foreach ($variantesAActualizar as $variante) {
                if ($this->varianteModel->update(
                    $variante['id_variante'],
                    [
                        'id_marca' => $variante['id_marca'],
                        'id_color' => $variante['id_color'],
                        'codigo_variante' => $variante['codigo_variante'],
                        'descripcion_variante' =>
                            $variante['descripcion_variante']
                    ]
                ) === false) {
                    throw new \Exception(
                        'No se pudo actualizar una de las variantes.'
                    );
                }

                // CORREGIDO: solo se reemplazan las características si el
                // formulario las envió; si no, se conservan las existentes.
                if ($variante['recibio_atributos']) {
                    $this->guardarAtributosVariante(
                        $variante['id_variante'],
                        $variante['atributos']
                    );
                }
            }

            foreach ($presentaciones as $presentacion) {
                $datos = [
                    'id_producto' => $id,
                    'id_variante' => $presentacion['id_variante'],
                    'nombre_presentacion' => $presentacion['nombre_presentacion'],
                    'factor_conversion' => $presentacion['factor_conversion'],
                    'precio_venta' => $presentacion['precio_venta'],
                    'permite_contenido_variable' =>
                        $presentacion['permite_contenido_variable']
                ];

                if ($presentacion['id_presentacion'] !== null) {
                    $resultado = $this->presentacionModel->update(
                        $presentacion['id_presentacion'],
                        $datos
                    );
                } else {
                    $resultado = $this->presentacionModel->insert($datos);
                }

                if (!$resultado) {
                    throw new \Exception(
                        'No se pudo guardar una de las presentaciones.'
                    );
                }
            }

            if (!$db->transStatus()) {
                throw new \Exception('No se pudo completar la actualización.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'Error al actualizar producto: ' . $e->getMessage());

            return redirect()->back()->withInput()
                ->with('error', 'No se pudo actualizar el producto. ' . $e->getMessage());
        }

        return redirect()->to('/inventario/productos')
            ->with('success', 'Producto actualizado correctamente.');
    }

    // =====================================================
    // AGREGAR VARIANTE A UN PRODUCTO EXISTENTE
    // =====================================================

    public function agregarVariante($id)
    {
        $producto = $this->productoModel->find($id);

        if (!$producto) {
            return redirect()->to('/inventario/productos')
                ->with('error', 'El producto no existe.');
        }

        $codigo = trim((string) $this->request->getPost('codigo_variante'));
        $idMarca = $this->request->getPost('id_marca');
        $idColor = $this->request->getPost('id_color');
        $descripcion = trim(
            (string) $this->request->getPost('descripcion_variante')
        );

        $idMarca = ($idMarca !== '' && $idMarca !== null)
            ? (int) $idMarca : null;

        $idColor = ($idColor !== '' && $idColor !== null)
            ? (int) $idColor : null;

        $atributosPost = $this->request->getPost('atributos_variante') ?? [];

        if (!is_array($atributosPost)) {
            return redirect()->back()->withInput()
                ->with('error', 'Las características de la variante no son válidas.');
        }

        if (
            $codigo === '' &&
            $idMarca === null &&
            $idColor === null &&
            $descripcion === '' &&
            empty($atributosPost)
        ) {
            return redirect()->back()->withInput()
                ->with('error', 'Ingresá al menos un dato para identificar la variante.');
        }

        // CORREGIDO: $db se crea antes del try y se controla si la
        // transacción realmente se inició.
        $db = \Config\Database::connect();
        $transIniciada = false;

        try {
            if ($codigo !== '') {
                $existe = $this->varianteModel
                    ->where('codigo_variante', $codigo)->first();

                if ($existe) {
                    throw new \Exception(
                        'Ese código de variante ya está registrado.'
                    );
                }
            }

            if (
                $idMarca !== null &&
                !$this->marcaModel->where('id_marca', $idMarca)
                    ->where('estado', 1)->first()
            ) {
                throw new \Exception('La marca seleccionada no es válida.');
            }

            if (
                $idColor !== null &&
                !$this->colorModel->where('id_color', $idColor)
                    ->where('estado', 1)->first()
            ) {
                throw new \Exception('El color seleccionado no es válido.');
            }

            $atributosPorId = $this->obtenerAtributosPorId(
                $this->obtenerAtributosActivos((int) $producto['id_categoria'])
            );

            $valoresVariante = $this->validarAtributosRecibidos(
                $atributosPost,
                $atributosPorId
            );

            $db->transBegin();
            $transIniciada = true;

            $idVariante = $this->varianteModel->insert([
                'id_producto' => $id,
                'id_marca' => $idMarca,
                'id_color' => $idColor,
                'codigo_variante' => $codigo !== '' ? $codigo : null,
                'descripcion_variante' => $descripcion !== '' ? $descripcion : null,
                'estado' => 1
            ], true);

            if (!$idVariante) {
                throw new \Exception('No se pudo guardar la variante.');
            }

            $this->guardarAtributosVariante(
                $idVariante,
                $valoresVariante
            );

            if (!$db->transStatus()) {
                throw new \Exception('No se pudo completar el registro de la variante.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            if ($transIniciada) {
                $db->transRollback();
            }

            log_message('error', 'Error al agregar variante: ' . $e->getMessage());

            return redirect()->back()->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()->to('/inventario/productos/editar/' . $id)
            ->with('success', 'Variante agregada correctamente.');
    }
}