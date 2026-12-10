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
// RUTAS COMPARTIDAS POR TODOS LOS ROLES AUTENTICADOS
// =====================================================

$routes->group('', ['filter' => 'role:Administrador,Encargada de Alumnas,Encargada de Ventas'], static function ($routes) {
    $routes->get('inicio', 'InicioController::index');

    // PERSONAS (el controlador delimita los permisos segun el rol activo)
    $routes->get('personas', 'Personas::index');
    $routes->get('personas/nueva', 'Personas::nueva');
    $routes->post('personas/guardar', 'Personas::guardar');
    $routes->get('personas/editar/(:num)', 'Personas::editar/$1');
    $routes->post('personas/actualizar/(:num)', 'Personas::actualizar/$1');

    // REPORTES (cada rol visualiza unicamente los informes de su area)
    $routes->get('reportes', 'ReporteController::index');
    $routes->get('reportes/personas', 'ReporteController::personas');
    $routes->get('reportes/mensualidades', 'ReporteController::mensualidades');
    $routes->get('reportes/inventario', 'ReporteController::inventario');
    $routes->get('reportes/compras', 'ReporteController::compras');
    $routes->get('reportes/ventas', 'ReporteController::ventas');
    $routes->get('reportes/cuentas-por-cobrar', 'ReporteController::cuentasPorCobrar');
});

// =====================================================
// AREA DE ALUMNAS Y MENSUALIDADES
// Accesible para Administrador y Encargada de Alumnas
// =====================================================

$routes->group('', ['filter' => 'role:Administrador,Encargada de Alumnas'], static function ($routes) {
    // NIVELES DE CURSO (vinculado desde Personas)
    $routes->get('cursos', 'Cursos::index');
    $routes->get('cursos/nuevo', 'Cursos::nuevo');
    $routes->post('cursos/guardar', 'Cursos::guardar');
    $routes->get('cursos/editar/(:num)', 'Cursos::editar/$1');
    $routes->post('cursos/actualizar/(:num)', 'Cursos::actualizar/$1');

    // MENSUALIDADES Y PAGOS
    $routes->get('mensualidades', 'Mensualidades::index');
    $routes->get('mensualidades/alumna/(:num)', 'Mensualidades::alumna/$1');
    $routes->get('mensualidades/registrar/(:num)', 'Mensualidades::registrar/$1');
    $routes->post('mensualidades/guardar-varios', 'Mensualidades::guardarVarios');
    $routes->get('mensualidades/editar/(:num)', 'Mensualidades::editar/$1');
    $routes->post('mensualidades/actualizar/(:num)', 'Mensualidades::actualizar/$1');
    $routes->post('mensualidades/anular/(:num)', 'Mensualidades::anular/$1');
});

// =====================================================
// AREA DE VENTAS DE MATERIALES Y COBRANZAS
// Accesible para Administrador y Encargada de Ventas
// =====================================================

$routes->group('', ['filter' => 'role:Administrador,Encargada de Ventas'], static function ($routes) {
    // CONSULTA DE PRODUCTOS Y PRECIOS PARA VENTA
    $routes->get('inventario/productos', 'ProductoController::index');
    $routes->get('inventario/productos/ver/(:num)', 'ProductoController::ver/$1');

    // VENTAS
    $routes->get('ventas', 'VentaController::index');
    $routes->get('inventario/ventas', static fn () => redirect()->to(base_url('ventas')));
    $routes->get('ventas/ver/(:num)', 'VentaController::ver/$1');
    $routes->get('ventas/crear', 'VentaController::crear');
    $routes->post('ventas/guardar', 'VentaController::guardar');

    // CUENTAS POR COBRAR DERIVADAS DE VENTAS A CREDITO
    $routes->get('finanzas/cuentas-por-cobrar', 'CuentaCobrarController::index');
    $routes->get('finanzas/cuentas-por-cobrar/pagar/(:num)', 'PagoCuentaController::crear/$1');
    $routes->post('finanzas/cuentas-por-cobrar/pagar/guardar', 'PagoCuentaController::guardar');
});

// =====================================================
// RUTAS EXCLUSIVAS DEL ADMINISTRADOR
// =====================================================

$routes->group('', ['filter' => 'role:Administrador'], static function ($routes) {
    // ELIMINACION DE PERSONAS
    $routes->post('personas/eliminar/(:num)', 'Personas::eliminar/$1');

    // INVENTARIO Y CATALOGOS
    $routes->get('inventario', 'InventarioController::index');
    $routes->get('inventario/catalogos', 'CatalogosInventarioController::index');
    $routes->get('inventario/categorias', 'CatalogosInventarioController::redirigir/categoria');
    $routes->get('inventario/unidades', 'CatalogosInventarioController::redirigir/unidad');
    $routes->get('inventario/marcas', 'CatalogosInventarioController::redirigir/marca');
    $routes->get('inventario/colores', 'CatalogosInventarioController::redirigir/color');

    $routes->post('inventario/catalogos/categoria/guardar', 'CatalogosInventarioController::guardarCategoria');
    $routes->get('inventario/catalogos/categoria/editar/(:num)', 'CatalogosInventarioController::editarCategoria/$1');
    $routes->post('inventario/catalogos/categoria/actualizar/(:num)', 'CatalogosInventarioController::actualizarCategoria/$1');

    $routes->post('inventario/catalogos/unidad/guardar', 'CatalogosInventarioController::guardarUnidad');
    $routes->get('inventario/catalogos/unidad/editar/(:num)', 'CatalogosInventarioController::editarUnidad/$1');
    $routes->post('inventario/catalogos/unidad/actualizar/(:num)', 'CatalogosInventarioController::actualizarUnidad/$1');
    $routes->post('inventario/catalogos/unidad/cambiar-estado/(:num)', 'CatalogosInventarioController::cambiarEstadoUnidad/$1');

    $routes->post('inventario/catalogos/marca/guardar', 'CatalogosInventarioController::guardarMarca');
    $routes->get('inventario/catalogos/marca/editar/(:num)', 'CatalogosInventarioController::editarMarca/$1');
    $routes->post('inventario/catalogos/marca/actualizar/(:num)', 'CatalogosInventarioController::actualizarMarca/$1');
    $routes->post('inventario/catalogos/marca/cambiar-estado/(:num)', 'CatalogosInventarioController::cambiarEstadoMarca/$1');

    $routes->post('inventario/catalogos/color/guardar', 'CatalogosInventarioController::guardarColor');
    $routes->get('inventario/catalogos/color/editar/(:num)', 'CatalogosInventarioController::editarColor/$1');
    $routes->post('inventario/catalogos/color/actualizar/(:num)', 'CatalogosInventarioController::actualizarColor/$1');
    $routes->post('inventario/catalogos/color/cambiar-estado/(:num)', 'CatalogosInventarioController::cambiarEstadoColor/$1');

    // PRODUCTOS Y VARIANTES (ALTA Y EDICION)
    $routes->get('inventario/productos/crear', 'ProductoController::crear');
    $routes->post('inventario/productos/guardar', 'ProductoController::guardar');
    $routes->get('inventario/productos/editar/(:num)', 'ProductoController::editar/$1');
    $routes->post('inventario/productos/actualizar/(:num)', 'ProductoController::actualizar/$1');
    $routes->post('inventario/productos/variantes/agregar/(:num)', 'ProductoController::agregarVariante/$1');
    $routes->post('inventario/productos/atributo-desactivar/(:num)', 'ProductoController::desactivarAtributoRapido/$1');

    // MOVIMIENTOS DE INVENTARIO
    $routes->get('inventario/movimientos', 'MovimientoInventarioController::index');
    $routes->get('inventario/movimientos/entrada', 'MovimientoInventarioController::crearEntrada');
    $routes->post('inventario/movimientos/entrada/guardar', 'MovimientoInventarioController::guardarEntrada');

    // COMPRAS A PROVEEDORES
    $routes->get('compras', 'CompraController::index');
    $routes->get('inventario/compras', static fn () => redirect()->to(base_url('compras')));
    $routes->get('compras/ver/(:num)', 'CompraController::ver/$1');
    $routes->get('compras/crear', 'CompraController::crear');
    $routes->post('compras/guardar', 'CompraController::guardar');
    $routes->get('compras/pagar/(:num)', 'CompraController::crearPago/$1');
    $routes->post('compras/pagar/guardar', 'CompraController::guardarPago');

    // FINANZAS GENERALES, APORTES Y GASTOS
    $routes->get('finanzas', 'FinanzasController::index');
    $routes->get('finanzas/aportes', 'AporteController::index');
    $routes->get('finanzas/aportes/crear', 'AporteController::crear');
    $routes->post('finanzas/aportes/guardar', 'AporteController::guardar');
    $routes->get('finanzas/gastos', 'GastoController::index');
    $routes->get('finanzas/gastos/crear', 'GastoController::crear');
    $routes->post('finanzas/gastos/guardar', 'GastoController::guardar');

    // ADMINISTRACION DE USUARIOS
    $routes->get('usuarios', 'UsuarioController::index');
    $routes->get('usuarios/nuevo', 'UsuarioController::nuevo');
    $routes->post('usuarios/guardar', 'UsuarioController::guardar');
    $routes->get('usuarios/editar/(:num)', 'UsuarioController::editar/$1');
    $routes->post('usuarios/actualizar/(:num)', 'UsuarioController::actualizar/$1');
    $routes->post('usuarios/cambiar-estado/(:num)', 'UsuarioController::cambiarEstado/$1');
    $routes->get('usuarios/restablecer/(:num)', 'UsuarioController::restablecer/$1');
    $routes->post('usuarios/actualizar-contrasena/(:num)', 'UsuarioController::actualizarContrasena/$1');
});
