<?php
/**
 * Menu lateral de navegacion del Sistema Taller de Confeccion Pirapo.
 * Filtra los modulos visibles segun el rol activo en sesion:
 * Administrador, Encargada de Alumnas o Encargada de Ventas.
 */
$rolUsuario         = (string) (session()->get('rol') ?? '');
$esAdmin            = ($rolUsuario === 'Administrador');
$esEncargadaAlumnas = ($rolUsuario === 'Encargada de Alumnas');
$esEncargadaVentas  = ($rolUsuario === 'Encargada de Ventas');
$rutaActual         = trim(uri_string(), '/');

$esRuta = static function (string $prefijo, bool $exacto = false) use ($rutaActual): bool {
    if ($exacto) {
        return $rutaActual === $prefijo;
    }
    return $rutaActual === $prefijo || str_starts_with($rutaActual, $prefijo . '/');
};
?>
<div class="taller-sidebar-overlay" id="tallerSidebarOverlay"></div>

<aside class="taller-sidebar" id="tallerSidebar" aria-label="Navegación principal">
    <div class="taller-marca">
        <a href="<?= base_url('inicio') ?>" class="marca-enlace">
            <span class="marca-emblema" aria-hidden="true">
                <i class="bi bi-scissors"></i>
            </span>
            <span class="marca-texto">
                <strong>Taller Pirapó</strong>
                <small>Gestión de Confección</small>
            </span>
        </a>
    </div>

    <nav class="taller-nav">
        <div class="nav-seccion">
            <span class="nav-seccion-titulo">General</span>
            <a href="<?= base_url('inicio') ?>" class="nav-item <?= $esRuta('inicio', true) ? 'activo' : '' ?>">
                <i class="bi bi-house-heart"></i>
                <span>Inicio</span>
            </a>
        </div>

        <?php if ($esAdmin || $esEncargadaAlumnas): ?>
            <div class="nav-seccion">
                <span class="nav-seccion-titulo">Taller y Formación</span>
                <a href="<?= base_url('personas') ?>" class="nav-item <?= ($esRuta('personas') || $esRuta('cursos')) ? 'activo' : '' ?>">
                    <i class="bi bi-people"></i>
                    <span><?= $esAdmin ? 'Personas' : 'Alumnas y Niveles' ?></span>
                </a>
                <a href="<?= base_url('mensualidades') ?>" class="nav-item <?= $esRuta('mensualidades') ? 'activo' : '' ?>">
                    <i class="bi bi-calendar2-check"></i>
                    <span>Mensualidades</span>
                </a>
            </div>
        <?php endif; ?>

        <?php if ($esAdmin || $esEncargadaVentas): ?>
            <div class="nav-seccion">
                <span class="nav-seccion-titulo"><?= $esAdmin ? 'Inventario y Comercio' : 'Ventas y Materiales' ?></span>
                <?php if ($esAdmin): ?>
                    <a href="<?= base_url('inventario') ?>" class="nav-item <?= $esRuta('inventario', true) ? 'activo' : '' ?>">
                        <i class="bi bi-grid"></i>
                        <span>Resumen Inventario</span>
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('personas') ?>" class="nav-item <?= $esRuta('personas') ? 'activo' : '' ?>">
                        <i class="bi bi-people"></i>
                        <span>Clientes</span>
                    </a>
                <?php endif; ?>

                <a href="<?= base_url('inventario/productos') ?>" class="nav-item <?= $esRuta('inventario/productos') ? 'activo' : '' ?>">
                    <i class="bi bi-box-seam"></i>
                    <span>Productos</span>
                </a>

                <?php if ($esAdmin): ?>
                    <a href="<?= base_url('inventario/movimientos') ?>" class="nav-item <?= $esRuta('inventario/movimientos') ? 'activo' : '' ?>">
                        <i class="bi bi-arrow-left-right"></i>
                        <span>Movimientos</span>
                    </a>
                    <a href="<?= base_url('inventario/catalogos') ?>" class="nav-item <?= $esRuta('inventario/catalogos') ? 'activo' : '' ?>">
                        <i class="bi bi-tags"></i>
                        <span>Catálogos</span>
                    </a>
                    <a href="<?= base_url('compras') ?>" class="nav-item <?= $esRuta('compras') ? 'activo' : '' ?>">
                        <i class="bi bi-bag-plus"></i>
                        <span>Compras</span>
                    </a>
                <?php endif; ?>

                <a href="<?= base_url('ventas') ?>" class="nav-item <?= $esRuta('ventas') ? 'activo' : '' ?>">
                    <i class="bi bi-receipt-cutoff"></i>
                    <span>Ventas</span>
                </a>
            </div>
        <?php endif; ?>

        <div class="nav-seccion">
            <span class="nav-seccion-titulo">Finanzas y Reportes</span>
            <?php if ($esAdmin): ?>
                <?php $enFinanzasBase = $esRuta('finanzas', true) || $esRuta('finanzas/aportes') || $esRuta('finanzas/gastos'); ?>
                <a href="<?= base_url('finanzas') ?>" class="nav-item <?= $enFinanzasBase ? 'activo' : '' ?>">
                    <i class="bi bi-wallet2"></i>
                    <span>Panel Financiero</span>
                </a>
            <?php endif; ?>
            <?php if ($esAdmin || $esEncargadaVentas): ?>
                <a href="<?= base_url('finanzas/cuentas-por-cobrar') ?>" class="nav-item <?= $esRuta('finanzas/cuentas-por-cobrar') ? 'activo' : '' ?>">
                    <i class="bi bi-cash-coin"></i>
                    <span>Cuentas por cobrar</span>
                </a>
            <?php endif; ?>
            <a href="<?= base_url('reportes') ?>" class="nav-item <?= $esRuta('reportes') ? 'activo' : '' ?>">
                <i class="bi bi-bar-chart-line"></i>
                <span>Reportes</span>
            </a>
        </div>

        <?php if ($esAdmin): ?>
            <div class="nav-seccion">
                <span class="nav-seccion-titulo">Administración</span>
                <a href="<?= base_url('usuarios') ?>" class="nav-item <?= $esRuta('usuarios') ? 'activo' : '' ?>">
                    <i class="bi bi-shield-lock"></i>
                    <span>Usuarios</span>
                </a>
            </div>
        <?php endif; ?>
    </nav>
</aside>

<div class="taller-cuerpo">
