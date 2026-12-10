<?php
/**
 * Barra superior global con boton de menu movil, migas de pan, usuario activo y cierre de sesion.
 */
$nombreUsuario = (string) (session()->get('nombre_usuario') ?? 'Usuario');
$rolUsuario    = (string) (session()->get('rol') ?? '');
$rutaActual    = trim(uri_string(), '/');

$etiquetasRuta = [
    'inicio'                           => [['Inicio', null]],
    'personas'                         => [['Personas', null]],
    'personas/nueva'                   => [['Personas', 'personas'], ['Nueva persona', null]],
    'personas/editar'                  => [['Personas', 'personas'], ['Editar persona', null]],
    'cursos'                           => [['Personas', 'personas'], ['Niveles de curso', null]],
    'cursos/nuevo'                     => [['Personas', 'personas'], ['Niveles de curso', 'cursos'], ['Nuevo nivel', null]],
    'cursos/editar'                    => [['Personas', 'personas'], ['Niveles de curso', 'cursos'], ['Editar nivel', null]],
    'mensualidades'                    => [['Mensualidades', null]],
    'mensualidades/alumna'             => [['Mensualidades', 'mensualidades'], ['Estado de cuenta', null]],
    'mensualidades/registrar'          => [['Mensualidades', 'mensualidades'], ['Registrar pago', null]],
    'mensualidades/editar'             => [['Mensualidades', 'mensualidades'], ['Editar mensualidad', null]],
    'inventario'                       => [['Inventario', null]],
    'inventario/productos'             => [['Inventario', 'inventario'], ['Productos', null]],
    'inventario/productos/crear'       => [['Inventario', 'inventario'], ['Productos', 'inventario/productos'], ['Nuevo producto', null]],
    'inventario/productos/ver'         => [['Inventario', 'inventario'], ['Productos', 'inventario/productos'], ['Detalle', null]],
    'inventario/productos/editar'      => [['Inventario', 'inventario'], ['Productos', 'inventario/productos'], ['Editar producto', null]],
    'inventario/movimientos'           => [['Inventario', 'inventario'], ['Movimientos', null]],
    'inventario/movimientos/entrada'   => [['Inventario', 'inventario'], ['Movimientos', 'inventario/movimientos'], ['Registrar entrada', null]],
    'inventario/catalogos'             => [['Inventario', 'inventario'], ['Catálogos', null]],
    'compras'                          => [['Compras', null]],
    'compras/crear'                    => [['Compras', 'compras'], ['Registrar compra', null]],
    'compras/ver'                      => [['Compras', 'compras'], ['Detalle de compra', null]],
    'compras/pagar'                    => [['Compras', 'compras'], ['Registrar pago', null]],
    'ventas'                           => [['Ventas', null]],
    'ventas/crear'                     => [['Ventas', 'ventas'], ['Registrar venta', null]],
    'ventas/ver'                       => [['Ventas', 'ventas'], ['Detalle de venta', null]],
    'finanzas'                         => [['Finanzas', null]],
    'finanzas/aportes'                 => [['Finanzas', 'finanzas'], ['Aportes municipales', null]],
    'finanzas/aportes/crear'           => [['Finanzas', 'finanzas'], ['Aportes municipales', 'finanzas/aportes'], ['Nuevo aporte', null]],
    'finanzas/gastos'                  => [['Finanzas', 'finanzas'], ['Gastos', null]],
    'finanzas/gastos/crear'            => [['Finanzas', 'finanzas'], ['Gastos', 'finanzas/gastos'], ['Nuevo gasto', null]],
    'finanzas/cuentas-por-cobrar'      => [['Finanzas', 'finanzas'], ['Cuentas por cobrar', null]],
    'finanzas/cuentas-por-cobrar/pagar'=> [['Finanzas', 'finanzas'], ['Cuentas por cobrar', 'finanzas/cuentas-por-cobrar'], ['Registrar cobro', null]],
    'usuarios'                         => [['Usuarios', null]],
    'usuarios/nuevo'                   => [['Usuarios', 'usuarios'], ['Nuevo usuario', null]],
    'usuarios/editar'                  => [['Usuarios', 'usuarios'], ['Editar usuario', null]],
    'usuarios/restablecer'             => [['Usuarios', 'usuarios'], ['Restablecer contraseña', null]],
    'reportes'                         => [['Reportes', null]],
];

$migas = $migasPersonalizadas ?? null;
if ($migas === null) {
    $claveMiga = $rutaActual;
    if (!isset($etiquetasRuta[$claveMiga])) {
        $partes = explode('/', $rutaActual);
        while (count($partes) > 1 && !isset($etiquetasRuta[implode('/', $partes)])) {
            array_pop($partes);
        }
        $claveMiga = implode('/', $partes);
    }
    $migas = $etiquetasRuta[$claveMiga] ?? [['Sistema', null]];
}
?>
<header class="barra-superior-global">
    <div class="barra-izquierda">
        <button type="button" class="btn-menu-movil" id="botonMenu" aria-label="Abrir menú lateral" aria-expanded="false">
            <i class="bi bi-list"></i>
        </button>

        <nav class="migas-pan" aria-label="Ruta actual">
            <a href="<?= base_url('inicio') ?>" class="miga-inicio" title="Ir al inicio">
                <i class="bi bi-house-door"></i>
            </a>
            <?php foreach ($migas as [$texto, $enlace]): ?>
                <span class="miga-separador" aria-hidden="true">/</span>
                <?php if ($enlace): ?>
                    <a href="<?= base_url($enlace) ?>" class="miga-enlace"><?= esc($texto) ?></a>
                <?php else: ?>
                    <span class="miga-actual"><?= esc($texto) ?></span>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
    </div>

    <div class="barra-derecha">
        <div class="usuario-pildora">
            <span class="usuario-avatar" aria-hidden="true">
                <?= esc(mb_strtoupper(mb_substr($nombreUsuario, 0, 1))) ?>
            </span>
            <div class="usuario-info">
                <strong><?= esc($nombreUsuario) ?></strong>
                <?php if ($rolUsuario !== ''): ?>
                    <small><?= esc($rolUsuario) ?></small>
                <?php endif; ?>
            </div>
        </div>

        <a href="<?= base_url('logout') ?>"
           class="btn-cerrar-sesion"
           data-confirmar="¿Querés cerrar la sesión actual?"
           title="Cerrar sesión">
            <i class="bi bi-box-arrow-right"></i>
            <span>Salir</span>
        </a>
    </div>
</header>

<main class="taller-contenido">
