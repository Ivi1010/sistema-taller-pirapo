<?php
$nombreUsuario      = (string) (session()->get('nombre_usuario') ?? 'Usuario');
$rolUsuario         = (string) (session()->get('rol') ?? '');
$esAdmin            = ($rolUsuario === 'Administrador');
$esEncargadaAlumnas = ($rolUsuario === 'Encargada de Alumnas');
$esEncargadaVentas  = ($rolUsuario === 'Encargada de Ventas');

$descripcionHero = 'Panel central para organizar alumnas, mensualidades, inventario de insumos, compras, ventas, finanzas municipales y reportes del taller.';
if ($esEncargadaAlumnas) {
    $descripcionHero = 'Panel de gestión para registrar alumnas, asignar su nivel de curso, controlar mensualidades y consultar reportes de formación.';
} elseif ($esEncargadaVentas) {
    $descripcionHero = 'Panel comercial para registrar ventas de materiales, consultar existencias y precios de productos, administrar clientes y gestionar cuentas por cobrar.';
}
?>
<?= view('layouts/_head', ['titulo' => 'Inicio']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <?= view('layouts/_alertas') ?>

    <section class="bienvenida-hero">
        <div class="bienvenida-texto">
            <span class="etiqueta-hero">Taller de Confección Pirapó</span>
            <h1>Bienvenida, <?= esc($nombreUsuario) ?></h1>
            <p><?= esc($descripcionHero) ?></p>
        </div>
        <div class="bienvenida-rol">
            <span class="badge-rol-hero">
                <i class="bi bi-person-badge"></i>
                Rol activo: <strong><?= esc($rolUsuario !== '' ? $rolUsuario : 'Usuario') ?></strong>
            </span>
        </div>
    </section>

    <section aria-label="Accesos rápidos a módulos">
        <div class="encabezado-seccion">
            <h2>Módulos del sistema</h2>
            <p>Seleccioná el área en la que querés trabajar.</p>
        </div>

        <div class="grid-modulos">
            <?php if ($esAdmin || $esEncargadaAlumnas): ?>
                <a href="<?= base_url('personas') ?>" class="modulo-card">
                    <div class="modulo-icono"><i class="bi bi-people"></i></div>
                    <div class="modulo-detalle">
                        <h3><?= $esAdmin ? 'Personas y Niveles' : 'Alumnas y Niveles' ?></h3>
                        <p><?= $esAdmin ? 'Alumnas, proveedores, clientes, contactos y niveles de curso del taller.' : 'Registro de alumnas y administración de niveles de curso disponibles.' ?></p>
                    </div>
                    <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
                </a>

                <a href="<?= base_url('mensualidades') ?>" class="modulo-card">
                    <div class="modulo-icono"><i class="bi bi-calendar2-check"></i></div>
                    <div class="modulo-detalle">
                        <h3>Mensualidades</h3>
                        <p>Control de cuotas mensuales, estados de cuenta y registro de pagos.</p>
                    </div>
                    <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
                </a>
            <?php endif; ?>

            <?php if ($esEncargadaVentas): ?>
                <a href="<?= base_url('personas') ?>" class="modulo-card">
                    <div class="modulo-icono"><i class="bi bi-people"></i></div>
                    <div class="modulo-detalle">
                        <h3>Clientes</h3>
                        <p>Registro y consulta de clientes para la venta de materiales del taller.</p>
                    </div>
                    <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
                </a>

                <a href="<?= base_url('inventario/productos') ?>" class="modulo-card">
                    <div class="modulo-icono"><i class="bi bi-box-seam"></i></div>
                    <div class="modulo-detalle">
                        <h3>Productos y precios</h3>
                        <p>Consulta de telas, hilos, variantes disponibles, stock y precios de venta.</p>
                    </div>
                    <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
                </a>

                <a href="<?= base_url('ventas') ?>" class="modulo-card">
                    <div class="modulo-icono"><i class="bi bi-receipt-cutoff"></i></div>
                    <div class="modulo-detalle">
                        <h3>Ventas de materiales</h3>
                        <p>Registro de ventas al contado o a crédito con descuento automático de stock.</p>
                    </div>
                    <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
                </a>

                <a href="<?= base_url('finanzas/cuentas-por-cobrar') ?>" class="modulo-card">
                    <div class="modulo-icono"><i class="bi bi-cash-coin"></i></div>
                    <div class="modulo-detalle">
                        <h3>Cuentas por cobrar</h3>
                        <p>Seguimiento de saldos pendientes y registro de cobros por ventas a crédito.</p>
                    </div>
                    <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
                </a>
            <?php endif; ?>

            <?php if ($esAdmin): ?>
                <a href="<?= base_url('inventario') ?>" class="modulo-card">
                    <div class="modulo-icono"><i class="bi bi-box-seam"></i></div>
                    <div class="modulo-detalle">
                        <h3>Inventario</h3>
                        <p>Telas, hilos, insumos, variantes, presentaciones y movimientos de stock.</p>
                    </div>
                    <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
                </a>

                <a href="<?= base_url('compras') ?>" class="modulo-card">
                    <div class="modulo-icono"><i class="bi bi-bag-plus"></i></div>
                    <div class="modulo-detalle">
                        <h3>Compras</h3>
                        <p>Adquisición de insumos, pagos a proveedores y saldos pendientes.</p>
                    </div>
                    <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
                </a>

                <a href="<?= base_url('ventas') ?>" class="modulo-card">
                    <div class="modulo-icono"><i class="bi bi-receipt-cutoff"></i></div>
                    <div class="modulo-detalle">
                        <h3>Ventas</h3>
                        <p>Registro de ventas de materiales, contado o a crédito con descuento automático de stock.</p>
                    </div>
                    <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
                </a>

                <a href="<?= base_url('finanzas') ?>" class="modulo-card">
                    <div class="modulo-icono"><i class="bi bi-wallet2"></i></div>
                    <div class="modulo-detalle">
                        <h3>Finanzas</h3>
                        <p>Balance general, aportes municipales, gastos y cuentas por cobrar.</p>
                    </div>
                    <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
                </a>
            <?php endif; ?>

            <a href="<?= base_url('reportes') ?>" class="modulo-card">
                <div class="modulo-icono"><i class="bi bi-bar-chart-line"></i></div>
                <div class="modulo-detalle">
                    <h3>Reportes</h3>
                    <p>
                        <?php if ($esEncargadaAlumnas): ?>
                            Informes listos para imprimir sobre alumnas y estado de mensualidades.
                        <?php elseif ($esEncargadaVentas): ?>
                            Informes listos para imprimir sobre ventas de materiales y stock disponible.
                        <?php else: ?>
                            Informes listos para imprimir sobre alumnas, mensualidades, inventario y movimientos.
                        <?php endif; ?>
                    </p>
                </div>
                <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
            </a>

            <?php if ($esAdmin): ?>
                <a href="<?= base_url('usuarios') ?>" class="modulo-card">
                    <div class="modulo-icono"><i class="bi bi-shield-lock"></i></div>
                    <div class="modulo-detalle">
                        <h3>Usuarios</h3>
                        <p>Administración de cuentas de acceso, roles y contraseñas.</p>
                    </div>
                    <span class="modulo-flecha"><i class="bi bi-arrow-right"></i></span>
                </a>
            <?php endif; ?>
        </div>
    </section>

<?= view('layouts/_pie') ?>
