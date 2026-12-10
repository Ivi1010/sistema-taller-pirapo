<?php
$cuentas            = $cuentas ?? [];
$totalPendiente     = (float) ($totalPendiente ?? 0);
$cantidadPendientes = (int) ($cantidadPendientes ?? 0);
$rolUsuario         = (string) (session()->get('rol') ?? '');
$esAdmin            = ($rolUsuario === 'Administrador');
$puedeCobrar        = in_array($rolUsuario, ['Administrador', 'Encargada de Ventas'], true);
?>
<?= view('layouts/_head', ['titulo' => 'Cuentas por cobrar']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Finanzas</span>
            <h1>Cuentas por cobrar</h1>
            <p>Seguimiento de ventas realizadas a crédito y registro de cobros recibidos.</p>
        </div>

        <div class="acciones-encabezado">
            <?php if ($esAdmin): ?>
                <a href="<?= base_url('finanzas') ?>" class="btn-taller btn-taller-suave">
                    <i class="bi bi-arrow-left"></i> Volver a Finanzas
                </a>
            <?php else: ?>
                <a href="<?= base_url('ventas') ?>" class="btn-taller btn-taller-suave">
                    <i class="bi bi-arrow-left"></i> Ir a Ventas
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <div class="grid-kpi">
        <article class="tarjeta-kpi kpi-bordo">
            <span class="kpi-etiqueta">Total cuentas registradas</span>
            <strong class="kpi-valor"><?= count($cuentas) ?></strong>
        </article>
        <article class="tarjeta-kpi kpi-advertencia">
            <span class="kpi-etiqueta">Cuentas con saldo pendiente</span>
            <strong class="kpi-valor"><?= $cantidadPendientes ?></strong>
        </article>
        <article class="tarjeta-kpi kpi-error">
            <span class="kpi-etiqueta">Saldo total por cobrar</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($totalPendiente)) ?></strong>
        </article>
    </div>

    <section class="tarjeta-sistema">
        <div class="barra-filtros">
            <div class="buscador-caja">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search"
                       data-tabla-buscar="#tablaCuentasCobrar"
                       placeholder="Buscar por cliente, cédula/RUC o venta..."
                       aria-label="Buscar cuenta por cobrar">
            </div>

            <div class="grupo-pildoras" role="group" aria-label="Filtrar por estado">
                <button type="button" class="pildora-filtro activa" data-filtro-tabla="#tablaCuentasCobrar" data-estado="todos">Todas</button>
                <button type="button" class="pildora-filtro" data-filtro-tabla="#tablaCuentasCobrar" data-estado="pendiente">Pendientes</button>
                <button type="button" class="pildora-filtro" data-filtro-tabla="#tablaCuentasCobrar" data-estado="pagada">Pagadas</button>
            </div>
        </div>

        <?php if (!empty($cuentas)): ?>
            <div class="tabla-contenedor">
                <table class="tabla-sistema" id="tablaCuentasCobrar">
                    <thead>
                        <tr>
                            <th>Cuenta / Venta</th>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th class="num">Total venta</th>
                            <th class="num">Saldo pendiente</th>
                            <th>Estado</th>
                            <?php if ($puedeCobrar): ?>
                                <th class="centro">Acciones</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cuentas as $c): ?>
                            <?php
                            $saldo     = (float) ($c['saldo_pendiente'] ?? 0);
                            $cliente   = trim((string) ($c['nombre_cliente'] ?? trim(($c['nombre'] ?? '') . ' ' . ($c['apellido'] ?? ''))));
                            $documento = ($c['tipo_persona'] ?? 'Fisica') === 'Juridica' ? ($c['ruc'] ?? '') : ($c['cedula'] ?? '');
                            $esPagada  = $saldo <= 0;
                            $estadoTxt = (string) ($c['estado'] ?? ($esPagada ? 'Pagada' : 'Pendiente'));
                            $fechaFmt  = !empty($c['fecha_generacion']) ? date('d/m/Y', strtotime($c['fecha_generacion'])) : '—';
                            ?>
                            <tr data-fila-dato
                                data-estado="<?= $esPagada ? 'pagada' : 'pendiente' ?>"
                                data-busqueda="<?= esc(mb_strtolower($cliente . ' ' . $documento . ' ' . $c['id_venta'] . ' ' . $estadoTxt, 'UTF-8')) ?>">
                                <td class="id-registro">
                                    #<?= esc($c['id_cuenta_cobrar']) ?>
                                    <small class="d-block texto-suave">Venta #<?= esc($c['id_venta']) ?></small>
                                </td>
                                <td>
                                    <strong><?= esc($cliente !== '' ? $cliente : 'Cliente') ?></strong>
                                    <?php if ($documento !== ''): ?>
                                        <small class="d-block texto-suave"><?= esc($documento) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($fechaFmt) ?></td>
                                <td class="num"><?= esc(formatear_gs($c['monto_total'] ?? 0)) ?></td>
                                <td class="num"><strong><?= esc(formatear_gs($saldo)) ?></strong></td>
                                <td>
                                    <span class="estado-badge <?= $esPagada ? 'estado-ok' : 'estado-alerta' ?>">
                                        <?= esc($estadoTxt) ?>
                                    </span>
                                </td>
                                <?php if ($puedeCobrar): ?>
                                    <td>
                                        <div class="acciones-fila centro">
                                            <?php if (!$esPagada): ?>
                                                <a href="<?= base_url('finanzas/cuentas-por-cobrar/pagar/' . $c['id_cuenta_cobrar']) ?>"
                                                   class="btn-taller btn-taller-primario btn-taller-sm">
                                                    <i class="bi bi-cash"></i> Registrar cobro
                                                </a>
                                            <?php else: ?>
                                                <a href="<?= base_url('ventas/ver/' . $c['id_venta']) ?>"
                                                   class="btn-taller btn-taller-suave btn-taller-sm">
                                                    <i class="bi bi-eye"></i> Ver venta
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="estado-vacio fila-oculta" data-vacio-para="#tablaCuentasCobrar">
                <i class="bi bi-search"></i>
                <p>No hay cuentas por cobrar que coincidan con los filtros.</p>
            </div>
        <?php else: ?>
            <div class="estado-vacio">
                <i class="bi bi-cash-coin"></i>
                <p>No existen cuentas por cobrar registradas.</p>
            </div>
        <?php endif; ?>
    </section>

<?= view('layouts/_pie') ?>
