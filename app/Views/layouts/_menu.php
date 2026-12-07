
<?php
$segmentoActual = service('uri')->getSegment(1) ?? '';
$segundoSegmento = service('uri')->getSegment(2) ?? '';

?>

<aside class="taller-sidebar" id="tallerSidebar">

    <div class="taller-sidebar-marca">
        <div class="taller-sidebar-logo">
            <i class="bi bi-flower1"></i>
        </div>

        <div class="taller-sidebar-nombre">
            <strong>Taller Municipal</strong>
            <span>PIRAPÓ · GESTIÓN</span>
        </div>
    </div>

    <div class="taller-sidebar-linea"></div>

    <span class="taller-sidebar-titulo">MENÚ PRINCIPAL</span>

<nav class="taller-sidebar-nav">

    <!-- INICIO -->
    <a href="<?= site_url('inicio') ?>"
       class="<?= $segmentoActual === 'inicio' ? 'activo' : '' ?>">

        <i class="bi bi-house-door"></i>
        <span>Inicio</span>
    </a>


<!-- INVENTARIO -->
<a href="<?= site_url('inventario/productos') ?>"
   class="<?= $segmentoActual === 'inventario'
        && !in_array($segundoSegmento, ['compras', 'ventas', 'catalogos'])
        ? 'activo' : '' ?>">

    <i class="bi bi-box-seam"></i>
    <span>Inventario</span>
</a>

<!-- CATÁLOGOS -->
<a href="<?= site_url('inventario/catalogos') ?>"
   class="<?= $segmentoActual === 'inventario'
        && $segundoSegmento === 'catalogos'
        ? 'activo' : '' ?>">

    <i class="bi bi-tags"></i>
    <span>Catálogos</span>
</a>


    <!-- COMPRAS -->
<a href="<?= site_url('compras') ?>"
   class="<?= $segmentoActual === 'compras' ? 'activo' : '' ?>">

    <i class="bi bi-bag"></i>
    <span>Compras</span>

</a>
    <!-- VENTAS -->

<a href="<?= site_url('ventas') ?>"
   class="<?= $segmentoActual === 'ventas' ? 'activo' : '' ?>">

    <i class="bi bi-cart3"></i>
    <span>Ventas</span>

</a>

    <!-- PERSONAS -->
    <a href="<?= site_url('personas') ?>"
       class="<?= $segmentoActual === 'personas' ? 'activo' : '' ?>">

        <i class="bi bi-people"></i>
        <span>Personas</span>
    </a>

    <!-- MENSUALIDADES -->
    <a href="<?= site_url('mensualidades') ?>"
       class="<?= $segmentoActual === 'mensualidades' ? 'activo' : '' ?>">

        <i class="bi bi-calendar-check"></i>
        <span>Mensualidades</span>
    </a>

    <!-- FINANZAS -->
    <a href="<?= site_url('finanzas') ?>"
       class="<?= $segmentoActual === 'finanzas' ? 'activo' : '' ?>">

        <i class="bi bi-wallet2"></i>
        <span>Finanzas</span>
    </a>

    <!-- REPORTES -->
    <a href="<?= site_url('reportes') ?>"
       class="<?= $segmentoActual === 'reportes' ? 'activo' : '' ?>">

        <i class="bi bi-bar-chart"></i>
        <span>Reportes</span>
    </a>

</nav>

    <div class="taller-sidebar-pie">
        <i class="bi bi-heart"></i>
        <span>Gestión del Taller</span>
    </div>

</aside>

<div class="taller-sidebar-overlay" id="tallerSidebarOverlay"></div>
