<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// =====================================================
// LOGIN (SIN FILTRO)
// =====================================================

$routes->get('/', 'Login::index');
$routes->get('login', 'Login::index');
$routes->post('login/ingresar', 'Login::ingresar');
$routes->get('logout', 'Login::salir');


// =====================================================
// RUTAS PARA ADMINISTRADOR Y AYUDANTE
// =====================================================

$routes->group('', ['filter' => 'role:Administrador,Ayudante'], static function ($routes) {

    // INICIO
    $routes->get('inicio', 'InicioController::index');


    // =================================================
    // PERSONAS
    // Ambos pueden consultar, registrar y editar.
    // El Ayudante solo podrá gestionar alumnas.
    // =================================================

    $routes->get('personas', 'Personas::index');
    $routes->get('personas/nueva', 'Personas::nueva');
    $routes->post('personas/guardar', 'Personas::guardar');
    $routes->get('personas/editar/(:num)', 'Personas::editar/$1');
    $routes->post('personas/actualizar/(:num)', 'Personas::actualizar/$1');

    // =================================================
    // CATALOGOS: SOLO CONSULTA
    // =================================================
$routes->get(
    'inventario/catalogos',
    'CatalogosInventarioController::index'
);

    // =================================================
    // CURSOS: SOLO CONSULTA
    // =================================================

    $routes->get('cursos', 'Cursos::index');


    // =================================================
    // MENSUALIDADES: SOLO CONSULTA
    // =================================================

    $routes->get('mensualidades', 'Mensualidades::index');
    $routes->get('mensualidades/alumna/(:num)', 'Mensualidades::alumna/$1');


    // =================================================
    // INVENTARIO: SOLO CONSULTA
    // =================================================

    $routes->get('inventario', 'InventarioController::index');

    // CONFIGURACIÓN DEL INVENTARIO: CONSULTA
    $routes->get('inventario/categorias', 'CategoriaProductoController::index');
    $routes->get('inventario/unidades', 'UnidadMedidaController::index');
    $routes->get('inventario/marcas', 'MarcaController::index');
    $routes->get('inventario/colores', 'ColorController::index');

    // PRODUCTOS
    $routes->get('inventario/productos', 'ProductoController::index');
    $routes->get('inventario/productos/ver/(:num)', 'ProductoController::ver/$1');

    // MOVIMIENTOS
    $routes->get('inventario/movimientos', 'MovimientoInventarioController::index');



    // =================================================
    // CUENTAS POR COBRAR: SOLO CONSULTA
    // =================================================

    $routes->get('finanzas/cuentas-por-cobrar', 'CuentaCobrarController::index');


    // =================================================
    // REPORTES: SOLO CONSULTA
    // =================================================

    $routes->get('reportes', 'ReporteController::index');
    $routes->get('reportes/personas', 'ReporteController::personas');
    $routes->get('reportes/mensualidades', 'ReporteController::mensualidades');
    $routes->get('reportes/inventario', 'ReporteController::inventario');
    $routes->get('reportes/compras', 'ReporteController::compras');
    $routes->get('reportes/ventas', 'ReporteController::ventas');
    $routes->get('reportes/cuentas-por-cobrar', 'ReporteController::cuentasPorCobrar');

});


// =====================================================
// RUTAS EXCLUSIVAS DEL ADMINISTRADOR
// =====================================================

$routes->group('', ['filter' => 'role:Administrador'], static function ($routes) {


    // =================================================
    // PERSONAS
    // =================================================

    $routes->get('personas/eliminar/(:num)', 'Personas::eliminar/$1');


    // =================================================
    // CURSOS
    // =================================================

    $routes->get('cursos/nuevo', 'Cursos::nuevo');
    $routes->post('cursos/guardar', 'Cursos::guardar');


    // =================================================
    // MENSUALIDADES Y PAGOS
    // =================================================

    $routes->get('mensualidades/registrar/(:num)', 'Mensualidades::registrar/$1');
    $routes->post('mensualidades/guardar-varios', 'Mensualidades::guardarVarios');

    $routes->get('mensualidades/editar/(:num)', 'Mensualidades::editar/$1');
    $routes->post('mensualidades/actualizar/(:num)', 'Mensualidades::actualizar/$1');
    $routes->post('mensualidades/anular/(:num)', 'Mensualidades::anular/$1');


// =================================================
// CATÁLOGOS DEL INVENTARIO
// =================================================

// CATEGORÍAS
$routes->post('inventario/catalogos/categoria/guardar', 'CatalogosInventarioController::guardarCategoria');
$routes->get('inventario/catalogos/categoria/editar/(:num)', 'CatalogosInventarioController::editarCategoria/$1');
$routes->post('inventario/catalogos/categoria/actualizar/(:num)', 'CatalogosInventarioController::actualizarCategoria/$1');

// UNIDADES DE MEDIDA
$routes->post('inventario/catalogos/unidad/guardar', 'CatalogosInventarioController::guardarUnidad');
$routes->get('inventario/catalogos/unidad/editar/(:num)', 'CatalogosInventarioController::editarUnidad/$1');
$routes->post('inventario/catalogos/unidad/actualizar/(:num)', 'CatalogosInventarioController::actualizarUnidad/$1');
$routes->post('inventario/catalogos/unidad/cambiar-estado/(:num)', 'CatalogosInventarioController::cambiarEstadoUnidad/$1');

// MARCAS
$routes->post('inventario/catalogos/marca/guardar', 'CatalogosInventarioController::guardarMarca');
$routes->get('inventario/catalogos/marca/editar/(:num)', 'CatalogosInventarioController::editarMarca/$1');
$routes->post('inventario/catalogos/marca/actualizar/(:num)', 'CatalogosInventarioController::actualizarMarca/$1');
$routes->post('inventario/catalogos/marca/cambiar-estado/(:num)', 'CatalogosInventarioController::cambiarEstadoMarca/$1');

// COLORES
$routes->post('inventario/catalogos/color/guardar', 'CatalogosInventarioController::guardarColor');
$routes->get('inventario/catalogos/color/editar/(:num)', 'CatalogosInventarioController::editarColor/$1');
$routes->post('inventario/catalogos/color/actualizar/(:num)', 'CatalogosInventarioController::actualizarColor/$1');
$routes->post('inventario/catalogos/color/cambiar-estado/(:num)', 'CatalogosInventarioController::cambiarEstadoColor/$1');

// =================================================
// variantes
// =================================================
$routes->post(
    'inventario/productos/variantes/agregar/(:num)',
    'ProductoController::agregarVariante/$1'
);

    // =================================================
    // PRODUCTOS
    // =================================================

    $routes->get('inventario/productos/crear', 'ProductoController::crear');
    $routes->post('inventario/productos/guardar', 'ProductoController::guardar');
    $routes->get('inventario/productos/editar/(:num)', 'ProductoController::editar/$1');
    $routes->post('inventario/productos/actualizar/(:num)', 'ProductoController::actualizar/$1');

$routes->post(
    'inventario/productos/atributo-desactivar/(:num)',
    'ProductoController::desactivarAtributoRapido/$1'
);
    // =================================================
    // MOVIMIENTOS DE INVENTARIO
    // =================================================

    $routes->get('inventario/movimientos/entrada', 'MovimientoInventarioController::crearEntrada');
    $routes->post('inventario/movimientos/entrada/guardar', 'MovimientoInventarioController::guardarEntrada');

// =====================================================
// COMPRAS (RUTAS INDEPENDIENTES)
// =====================================================

$routes->get('compras', 'CompraController::index');
$routes->get('compras/ver/(:segment)', 'CompraController::ver/$1');

$routes->get('compras/crear', 'CompraController::crear');
$routes->post('compras/guardar', 'CompraController::guardar');

$routes->get('compras/pagar/(:num)', 'CompraController::crearPago/$1');
$routes->post('compras/pagar/guardar', 'CompraController::guardarPago');


// =====================================================
// VENTAS (RUTAS INDEPENDIENTES)
// =====================================================

$routes->get('ventas', 'VentaController::index');
$routes->get('ventas/ver/(:num)', 'VentaController::ver/$1');

$routes->get('ventas/crear', 'VentaController::crear');
$routes->post('ventas/guardar', 'VentaController::guardar');


    // =================================================
    // PAGOS DE DEUDAS
    // =================================================

    $routes->get('finanzas/cuentas-por-cobrar/pagar/(:num)', 'PagoCuentaController::crear/$1');
    $routes->post('finanzas/cuentas-por-cobrar/pagar/guardar', 'PagoCuentaController::guardar');


    // =================================================
    // APORTES MUNICIPALES
    // =================================================

    $routes->get('finanzas/aportes', 'AporteController::index');
    $routes->get('finanzas/aportes/crear', 'AporteController::crear');
    $routes->post('finanzas/aportes/guardar', 'AporteController::guardar');


    // =================================================
    // GASTOS
    // =================================================

    $routes->get('finanzas/gastos', 'GastoController::index');
    $routes->get('finanzas/gastos/crear', 'GastoController::crear');
    $routes->post('finanzas/gastos/guardar', 'GastoController::guardar');


    // =================================================
    // FINANZAS
    // =================================================

    $routes->get('finanzas', 'FinanzasController::index');

});


// =====================================================
// ADMINISTRACIÓN DE USUARIOS
// EXCLUSIVO DEL ADMINISTRADOR
// =====================================================

$routes->group('usuarios', ['filter' => 'role:Administrador'], static function ($routes) {

    $routes->get('/', 'UsuarioController::index');
    $routes->get('nuevo', 'UsuarioController::nuevo');
    $routes->post('guardar', 'UsuarioController::guardar');

    $routes->get('editar/(:num)', 'UsuarioController::editar/$1');
    $routes->post('actualizar/(:num)', 'UsuarioController::actualizar/$1');

    $routes->post('cambiar-estado/(:num)', 'UsuarioController::cambiarEstado/$1');

    $routes->get('restablecer/(:num)', 'UsuarioController::restablecer/$1');
    $routes->post('actualizar-contrasena/(:num)', 'UsuarioController::actualizarContrasena/$1');

});
