<?php

namespace App\Controllers;

use App\Models\ProductoModel;
use App\Models\CategoriaProductoModel;
use App\Models\UnidadMedidaModel;
use App\Models\PresentacionProductoModel;

class ProductoController extends BaseController
{
    protected $productoModel;
    protected $categoriaModel;
    protected $unidadModel;
    protected $presentacionModel;

    public function __construct()
    {
        $this->productoModel = new ProductoModel();
        $this->categoriaModel = new CategoriaProductoModel();
        $this->unidadModel = new UnidadMedidaModel();
        $this->presentacionModel = new PresentacionProductoModel();
    }

    public function index()
    {
        $buscar = trim($this->request->getGet('buscar'));
        $categoria = $this->request->getGet('categoria');

        $categorias = $this->categoriaModel
            ->orderBy('nombre_categoria', 'ASC')
            ->findAll();

$consulta = $this->productoModel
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
    );

        if ($buscar !== '') {
            $consulta->groupStart()
                ->like('producto.nombre_producto', $buscar)
                ->orLike('categoria_producto.nombre_categoria', $buscar)
                ->orLike('unidad_medida.nombre_unidad', $buscar)
                ->groupEnd();
        }

        if (!empty($categoria) && is_numeric($categoria)) {
            $consulta->where(
                'producto.id_categoria',
                $categoria
            );
        }

        $productos = $consulta
            ->orderBy('producto.nombre_producto', 'ASC')
            ->findAll();

        $db = \Config\Database::connect();

        foreach ($productos as &$producto) {

            $entradaRow = $db->table('movimiento_inventario')
                ->selectSum('cantidad')
                ->where('id_producto', $producto['id_producto'])
                ->where('tipo_movimiento', 'Entrada')
                ->get()
                ->getRow();

            $salidaRow = $db->table('movimiento_inventario')
                ->selectSum('cantidad')
                ->where('id_producto', $producto['id_producto'])
                ->where('tipo_movimiento', 'Salida')
                ->get()
                ->getRow();

            $entrada = $entradaRow ? (float) $entradaRow->cantidad : 0;
            $salida = $salidaRow ? (float) $salidaRow->cantidad : 0;

            $producto['stock_actual'] = $entrada - $salida;

            if ($producto['stock_actual'] <= 0) {
                $producto['estado_stock'] = 'Sin stock';
            } elseif ($producto['stock_actual'] <= 5) {
                $producto['estado_stock'] = 'Stock bajo';
            } else {
                $producto['estado_stock'] = 'Disponible';
            }

            $producto['presentaciones'] = $this->presentacionModel
                ->where('id_producto', $producto['id_producto'])
                ->orderBy('factor_conversion', 'ASC')
                ->findAll();
        }

        return view('inventario/productos/index', [
            'titulo' => 'Productos',
            'productos' => $productos,
            'categorias' => $categorias,
            'buscar' => $buscar,
            'categoriaSeleccionada' => $categoria
        ]);
    }

    public function crear()
    {
        $categorias = $this->categoriaModel
            ->orderBy('nombre_categoria', 'ASC')
            ->findAll();

        $unidades = $this->unidadModel
            ->where('estado', 'Activo')
            ->orderBy('nombre_unidad', 'ASC')
            ->findAll();

        return view('inventario/productos/crear', [
            'titulo' => 'Registrar producto',
            'categorias' => $categorias,
            'unidades' => $unidades
        ]);
    }

public function guardar()
{
    $idCategoria = $this->request->getPost('id_categoria');
    $idUnidadBase = $this->request->getPost('id_unidad_base');
    $nombre = trim($this->request->getPost('nombre_producto'));

    $nombres = $this->request->getPost('nombre_presentacion');
    $contenidos = $this->request->getPost('contenido_presentacion');
    $precios = $this->request->getPost('precio_venta');
    $variables = $this->request->getPost('contenido_variable');

    // ==========================================
    // VALIDACIONES DEL PRODUCTO
    // ==========================================

    if (
        empty($idCategoria) ||
        empty($idUnidadBase) ||
        $nombre === ''
    ) {
        return redirect()
            ->back()
            ->withInput()
            ->with('error',
                'Complete el nombre, la categoría y la unidad de control.'
            );
    }

    // Verificar categoría
    if (!$this->categoriaModel->find($idCategoria)) {

        return redirect()
            ->back()
            ->withInput()
            ->with('error',
                'La categoría seleccionada no existe.'
            );
    }

    // Verificar unidad
    if (!$this->unidadModel->find($idUnidadBase)) {

        return redirect()
            ->back()
            ->withInput()
            ->with('error',
                'La unidad de control seleccionada no existe.'
            );
    }

    // Verificar producto duplicado
    $existe = $this->productoModel
        ->where('nombre_producto', $nombre)
        ->first();

    if ($existe) {

        return redirect()
            ->back()
            ->withInput()
            ->with('error',
                'Ese producto ya está registrado.'
            );
    }

    // ==========================================
    // VALIDAR PRESENTACIONES
    // ==========================================

    if (
        !is_array($nombres) ||
        !is_array($contenidos) ||
        !is_array($precios) ||
        count($nombres) === 0
    ) {
        return redirect()
            ->back()
            ->withInput()
            ->with('error',
                'Debe agregar al menos una presentación.'
            );
    }

    $presentaciones = [];

    $nombresUsados = [];

    foreach ($nombres as $i => $nombrePresentacion) {

        $nombrePresentacion = trim($nombrePresentacion);

        $contenido = $contenidos[$i] ?? '';
        $precio = $precios[$i] ?? '';

        // ------------------------------------------
        // Campos obligatorios
        // ------------------------------------------

        if (
            $nombrePresentacion === '' ||
            $contenido === '' ||
            $precio === ''
        ) {
            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'Complete todos los datos de las presentaciones.'
                );
        }

        // ------------------------------------------
        // Validar contenido
        // ------------------------------------------

        if (
            !is_numeric($contenido) ||
            (float) $contenido <= 0
        ) {
            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'El contenido de cada presentación debe ser mayor que cero.'
                );
        }

        // ------------------------------------------
        // Validar precio
        // ------------------------------------------

        if (
            !is_numeric($precio) ||
            (float) $precio < 0
        ) {
            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'El precio de venta de una presentación no es válido.'
                );
        }

// ------------------------------------------
// Evitar presentaciones exactamente duplicadas
// ------------------------------------------

$nombreClave = mb_strtolower(
    $nombrePresentacion,
    'UTF-8'
);

$clavePresentacion = $nombreClave . '|' . (float) $contenido;

if (in_array($clavePresentacion, $nombresUsados)) {

    return redirect()
        ->back()
        ->withInput()
        ->with(
            'error',
            'No puede registrar dos veces la misma presentación con el mismo contenido.'
        );
}

$nombresUsados[] = $clavePresentacion;

        // ------------------------------------------
        // Variable
        // ------------------------------------------

        $permiteVariable = 0;

        if (
            is_array($variables) &&
            isset($variables[$i])
        ) {
            $permiteVariable = 1;
        }

        $presentaciones[] = [
            'nombre_presentacion' =>
                $nombrePresentacion,

            'factor_conversion' =>
                (float) $contenido,

            'precio_venta' =>
                (float) $precio,

            'permite_contenido_variable' =>
                $permiteVariable
        ];
    }

    // ==========================================
    // BASE DE DATOS
    // ==========================================

    $db = \Config\Database::connect();

    $db->transBegin();

    try {

        // ======================================
        // 1. GUARDAR PRODUCTO
        // ======================================

        $idProducto = $this->productoModel->insert(
            [
                'id_categoria' =>
                    $idCategoria,

                'id_unidad_base' =>
                    $idUnidadBase,

                'nombre_producto' =>
                    $nombre
            ],
            true
        );

        if (!$idProducto) {

            $errorDB = $db->error();

            throw new \Exception(
                'No se pudo guardar el producto. ' .
                ($errorDB['message'] ?? '')
            );
        }

        // ======================================
        // 2. GUARDAR PRESENTACIONES
        // ======================================

        foreach ($presentaciones as $presentacion) {

            $resultado = $this->presentacionModel->insert(
                [
                    'id_producto' =>
                        $idProducto,

                    'nombre_presentacion' =>
                        $presentacion[
                            'nombre_presentacion'
                        ],

                    'factor_conversion' =>
                        $presentacion[
                            'factor_conversion'
                        ],

                    'precio_venta' =>
                        $presentacion[
                            'precio_venta'
                        ],

                    'permite_contenido_variable' =>
                        $presentacion[
                            'permite_contenido_variable'
                        ]
                ]
            );

            if (!$resultado) {

                $errorDB = $db->error();

                throw new \Exception(
                    'No se pudo guardar la presentación "' .
                    $presentacion['nombre_presentacion'] .
                    '". ' .
                    ($errorDB['message'] ?? '')
                );
            }
        }

        // ======================================
        // 3. CONFIRMAR TRANSACCIÓN
        // ======================================

        if (!$db->transStatus()) {

            $errorDB = $db->error();

            throw new \Exception(
                'La transacción no pudo completarse. ' .
                ($errorDB['message'] ?? '')
            );
        }

        $db->transCommit();

    } catch (\Throwable $e) {

        // Deshacer TODO
        $db->transRollback();

        // Registrar error técnico en el log
        log_message(
            'error',
            'Error al registrar producto: ' .
            $e->getMessage()
        );

        // Mostrar temporalmente el error real
        return redirect()
            ->back()
            ->withInput()
            ->with(
                'error',
                'No se pudo registrar el producto. ' .
                $e->getMessage()
            );
    }

    // ==========================================
    // REGISTRO CORRECTO
    // ==========================================

    return redirect()
        ->to('/inventario/productos')
        ->with(
            'success',
            'Producto registrado correctamente.'
        );
}
    public function ver($id)
{
    $producto = $this->productoModel
        ->select('
            producto.*,
            categoria_producto.nombre_categoria,
            unidad_medida.nombre_unidad
        ')
        ->join(
            'categoria_producto',
            'categoria_producto.id_categoria = producto.id_categoria'
        )
        ->join(
            'unidad_medida',
            'unidad_medida.id_unidad = producto.id_unidad_base'
        )
        ->where('id_producto', $id)
        ->first();

    if (!$producto) {
        return redirect()
            ->to('/inventario/productos')
            ->with('error', 'Producto no encontrado.');
    }

    $producto['presentaciones'] =
        $this->presentacionModel
            ->where('id_producto', $id)
            ->findAll();

    return view(
        'inventario/productos/ver',
        [
            'titulo' => 'Detalle del producto',
            'producto' => $producto
        ]
    );
}
public function editar($id)
{
    $producto = $this->productoModel
        ->find($id);

    if (!$producto) {
        return redirect()
            ->to('/inventario/productos')
            ->with('error', 'Producto no encontrado.');
    }

    $producto['presentaciones'] =
        $this->presentacionModel
            ->where('id_producto', $id)
            ->orderBy('factor_conversion', 'ASC')
            ->findAll();

    $categorias = $this->categoriaModel
        ->orderBy('nombre_categoria', 'ASC')
        ->findAll();

    $unidades = $this->unidadModel
        ->where('estado', 'Activo')
        ->orderBy('nombre_unidad', 'ASC')
        ->findAll();

    return view(
        'inventario/productos/editar',
        [
            'titulo' => 'Editar producto',
            'producto' => $producto,
            'presentaciones' => $producto['presentaciones'],
            'categorias' => $categorias,
            'unidades' => $unidades
        ]
    );
}
public function actualizar($id)
{
    $producto = $this->productoModel->find($id);

    if (!$producto) {
        return redirect()
            ->to('/inventario/productos')
            ->with('error', 'El producto no existe.');
    }

    $idCategoria = $this->request->getPost('id_categoria');
    $idUnidadBase = $this->request->getPost('id_unidad_base');
    $nombre = trim($this->request->getPost('nombre_producto'));

    $nombres = $this->request->getPost('nombre_presentacion');
    $contenidos = $this->request->getPost('contenido_presentacion');
    $precios = $this->request->getPost('precio_venta');
    $variables = $this->request->getPost('contenido_variable');

    if (
        empty($idCategoria) ||
        empty($idUnidadBase) ||
        $nombre === ''
    ) {
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Complete el nombre, la categoría y la unidad de control.');
    }

    if (!$this->categoriaModel->find($idCategoria)) {
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'La categoría seleccionada no existe.');
    }

    if (!$this->unidadModel->find($idUnidadBase)) {
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'La unidad de control seleccionada no existe.');
    }

    // Verificar que no exista otro producto con el mismo nombre
    $existe = $this->productoModel
        ->where('nombre_producto', $nombre)
        ->where('id_producto !=', $id)
        ->first();

    if ($existe) {
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Ese nombre de producto ya está registrado.');
    }

    if (
        !is_array($nombres) ||
        !is_array($contenidos) ||
        !is_array($precios) ||
        count($nombres) === 0
    ) {
        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Debe existir al menos una presentación.');
    }

    $presentaciones = [];

    foreach ($nombres as $i => $nombrePresentacion) {

        $nombrePresentacion = trim($nombrePresentacion);
        $contenido = $contenidos[$i] ?? '';
        $precio = $precios[$i] ?? '';

        if (
            $nombrePresentacion === '' ||
            $contenido === '' ||
            $precio === ''
        ) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Complete todos los datos de las presentaciones.');
        }

        if (!is_numeric($contenido) || (float) $contenido <= 0) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'El contenido debe ser mayor que cero.');
        }

        if (!is_numeric($precio) || (float) $precio < 0) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'El precio de venta no es válido.');
        }

        $presentaciones[] = [
            'nombre_presentacion' => $nombrePresentacion,
            'factor_conversion' => (float) $contenido,
            'precio_venta' => (float) $precio,
            'permite_contenido_variable' =>
                isset($variables[$i]) ? 1 : 0
        ];
    }

    $db = \Config\Database::connect();

    $db->transStart();

    try {

        // Actualizar producto
        $this->productoModel->update($id, [
            'id_categoria' => $idCategoria,
            'id_unidad_base' => $idUnidadBase,
            'nombre_producto' => $nombre
        ]);

        // Eliminar las presentaciones anteriores
        $this->presentacionModel
            ->where('id_producto', $id)
            ->delete();

        // Registrar nuevamente las presentaciones
        foreach ($presentaciones as $presentacion) {

            $this->presentacionModel->insert([
                'id_producto' => $id,
                'nombre_presentacion' => $presentacion['nombre_presentacion'],
                'factor_conversion' => $presentacion['factor_conversion'],
                'precio_venta' => $presentacion['precio_venta'],
                'permite_contenido_variable' => $presentacion['permite_contenido_variable']
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \Exception('No se pudo actualizar el producto.');
        }

    } catch (\Throwable $e) {

        $db->transRollback();

        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'No se pudo actualizar el producto.');
    }

    return redirect()
        ->to('/inventario/productos')
        ->with('success', 'Producto actualizado correctamente.');
}
}