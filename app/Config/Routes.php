<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// =====================================================
// LOGIN
// =====================================================
$routes->get('/', 'Login::index');
$routes->get('login', 'Login::index');
$routes->post('login/ingresar', 'Login::ingresar');
$routes->get('logout', 'Login::salir');

// =====================================================
// INICIO DEL SISTEMA
// =====================================================
$routes->get('inicio', 'InicioController::index');

// =====================================================
// PERSONAS
// =====================================================
$routes->get('personas', 'Personas::index');
$routes->get('personas/nueva', 'Personas::nueva');
$routes->post('personas/guardar', 'Personas::guardar');
$routes->get('personas/editar/(:num)', 'Personas::editar/$1');
$routes->post('personas/actualizar/(:num)', 'Personas::actualizar/$1');
$routes->get('personas/eliminar/(:num)', 'Personas::eliminar/$1');
$routes->get('cursos', 'Cursos::index');
$routes->get('cursos/nuevo', 'Cursos::nuevo');
$routes->post('cursos/guardar', 'Cursos::guardar');
// =====================================================
// MENSUALIDADES
// =====================================================
$routes->get('mensualidades','Mensualidades::index');
$routes->get('mensualidades/registrar/(:num)','Mensualidades::registrar/$1');
$routes->post('mensualidades/guardar-varios','Mensualidades::guardarVarios');
$routes->get('mensualidades/alumna/(:num)','Mensualidades::alumna/$1');
$routes->get('mensualidades/editar/(:num)','Mensualidades::editar/$1');
$routes->post('mensualidades/actualizar/(:num)','Mensualidades::actualizar/$1');
$routes->post('mensualidades/anular/(:num)', 'Mensualidades::anular/$1');
// =====================================================
// INVENTARIO
// =====================================================
// categorías:
$routes->get('inventario/categorias', 'CategoriaProductoController::index');
$routes->get('inventario/categorias/crear', 'CategoriaProductoController::crear');
$routes->post('inventario/categorias/guardar', 'CategoriaProductoController::guardar');
// Es la ruta de la paltalla principal del inventario
$routes->get('inventario', 'InventarioController::index');
// productos:
$routes->get('inventario/productos', 'ProductoController::index');
$routes->get('inventario/productos/crear', 'ProductoController::crear');
$routes->post('inventario/productos/guardar', 'ProductoController::guardar');
// Ver producto
$routes->get('inventario/productos/ver/(:num)','ProductoController::ver/$1');
// Editar producto
$routes->get('inventario/productos/editar/(:num)','ProductoController::editar/$1');
// Actualizar producto
$routes->post('inventario/productos/actualizar/(:num)', 'ProductoController::actualizar/$1');
// Movimientos de inventario
$routes->get('inventario/movimientos','MovimientoInventarioController::index');
$routes->get('inventario/movimientos/entrada','MovimientoInventarioController::crearEntrada');
$routes->post('inventario/movimientos/entrada/guardar','MovimientoInventarioController::guardarEntrada');
// compras:
$routes->get('inventario/compras', 'CompraController::index');
$routes->get('inventario/compras/crear', 'CompraController::crear');
$routes->post('inventario/compras/guardar', 'CompraController::guardar');
$routes->get('inventario/compras/ver/(:segment)', 'CompraController::ver/$1');

// Pagos a proveedores
$routes->get('inventario/compras/pagar/(:num)', 'CompraController::crearPago/$1');
$routes->post('inventario/compras/pagar/guardar', 'CompraController::guardarPago');


// =====================================================
// VENTAS
// =====================================================
$routes->get('inventario/ventas', 'VentaController::index');
$routes->get('inventario/ventas/crear', 'VentaController::crear');
$routes->post('inventario/ventas/guardar', 'VentaController::guardar');
$routes->get('inventario/ventas/ver/(:num)', 'VentaController::ver/$1');


// =====================================================
// CUENTAS POR COBRAR
// =====================================================
$routes->get('finanzas/cuentas-por-cobrar', 'CuentaCobrarController::index');

// =====================================================
// PAGOS DE DEUDAS
// =====================================================
$routes->get('finanzas/cuentas-por-cobrar/pagar/(:num)', 'PagoCuentaController::crear/$1');
$routes->post('finanzas/cuentas-por-cobrar/pagar/guardar', 'PagoCuentaController::guardar');

// =====================================================
// APORTES MUNICIPALES
// =====================================================
$routes->get('finanzas/aportes', 'AporteController::index');
$routes->get('finanzas/aportes/crear', 'AporteController::crear');
$routes->post('finanzas/aportes/guardar', 'AporteController::guardar');

// =====================================================
// GASTOS
// =====================================================
$routes->get('finanzas/gastos', 'GastoController::index');
$routes->get('finanzas/gastos/crear', 'GastoController::crear');
$routes->post('finanzas/gastos/guardar', 'GastoController::guardar');

// =====================================================
// FINANZAS
// =====================================================
$routes->get('finanzas', 'FinanzasController::index');

// =====================================================
// REPORTES
// =====================================================
$routes->get('reportes', 'ReporteController::index');
$routes->get('reportes/personas', 'ReporteController::personas');
$routes->get('reportes/mensualidades', 'ReporteController::mensualidades');
$routes->get('reportes/inventario', 'ReporteController::inventario');
$routes->get('reportes/compras', 'ReporteController::compras');
$routes->get('reportes/ventas', 'ReporteController::ventas');
$routes->get('reportes/cuentas-por-cobrar', 'ReporteController::cuentasPorCobrar');