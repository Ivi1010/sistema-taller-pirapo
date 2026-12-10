<?php $esAdmin = ((session()->get('rol') ?? '') === 'Administrador'); ?>
<?= view('layouts/_head', ['titulo' => 'Inventario', 'extraCss' => ['assets/css/inventario.css']]) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Inventario y Comercio</span>
            <h1>Gestión de inventario</h1>
            <p>Organización de insumos, variantes de telas y mercerías, movimientos de stock y operaciones comerciales.</p>
        </div>

        <div class="acciones-encabezado">
            <?php if ($esAdmin): ?>
                <a href="<?= base_url('inventario/productos/crear') ?>" class="btn-taller btn-taller-primario">
                    <i class="bi bi-plus-circle"></i> Nuevo producto
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <div class="grid-modulos">
        <a href="<?= base_url('inventario/productos') ?>" class="modulo-card">
            <div class="modulo-icono"><i class="bi bi-box-seam"></i></div>
            <div class="modulo-detalle">
                <h3>Productos y stock</h3>
                <p>Consultar existencias actuales, variantes por marca o color, y presentaciones de venta.</p>
            </div>
            <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
        </a>

        <a href="<?= base_url('inventario/movimientos') ?>" class="modulo-card">
            <div class="modulo-icono"><i class="bi bi-arrow-left-right"></i></div>
            <div class="modulo-detalle">
                <h3>Movimientos de stock</h3>
                <p>Historial de entradas y salidas en la unidad de control de cada material.</p>
            </div>
            <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
        </a>

        <a href="<?= base_url('inventario/catalogos') ?>" class="modulo-card">
            <div class="modulo-icono"><i class="bi bi-tags"></i></div>
            <div class="modulo-detalle">
                <h3>Catálogos</h3>
                <p>Categorías de insumos, unidades de medida, marcas y colores disponibles.</p>
            </div>
            <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
        </a>

        <?php if ($esAdmin): ?>
            <a href="<?= base_url('inventario/movimientos/entrada') ?>" class="modulo-card">
                <div class="modulo-icono"><i class="bi bi-box-arrow-in-down"></i></div>
                <div class="modulo-detalle">
                    <h3>Entrada manual</h3>
                    <p>Registrar ajustes o ingresos directos de stock sobre una variante.</p>
                </div>
                <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
            </a>

            <a href="<?= base_url('compras') ?>" class="modulo-card">
                <div class="modulo-icono"><i class="bi bi-bag-plus"></i></div>
                <div class="modulo-detalle">
                    <h3>Compras a proveedores</h3>
                    <p>Registrar compras de materiales, pagos realizados y saldos pendientes con proveedores.</p>
                </div>
                <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
            </a>

            <a href="<?= base_url('ventas') ?>" class="modulo-card">
                <div class="modulo-icono"><i class="bi bi-receipt-cutoff"></i></div>
                <div class="modulo-detalle">
                    <h3>Ventas de insumos</h3>
                    <p>Ventas al contado o a crédito con descuento automático del stock disponible.</p>
                </div>
                <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
            </a>
        <?php endif; ?>
    </div>

<?= view('layouts/_pie') ?>
