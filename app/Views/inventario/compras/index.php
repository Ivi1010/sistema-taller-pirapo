<?php
$compras      = $compras ?? [];
$totalCompras = 0.0;
$totalPagado  = 0.0;
$totalSaldo   = 0.0;

foreach ($compras as $c) {
    $totalCompras += (float) ($c['total'] ?? 0);
    $totalPagado  += (float) ($c['monto_pagado'] ?? 0);
    $totalSaldo   += max(0.0, (float) ($c['saldo_pendiente'] ?? 0));
}
?>
<?= view('layouts/_head', ['titulo' => $titulo ?? 'Compras', 'extraCss' => ['assets/css/transacciones.css']]) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Inventario y Comercio</span>
            <h1>Compras a proveedores</h1>
            <p>Control de adquisiciones de insumos, pagos realizados y saldos pendientes.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('inventario') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Inventario
            </a>
            <a href="<?= base_url('compras/crear') ?>" class="btn-taller btn-taller-primario">
                <i class="bi bi-plus-circle"></i> Registrar compra
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <div class="grid-kpi">
        <article class="tarjeta-kpi kpi-bordo">
            <span class="kpi-etiqueta">Total comprado</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($totalCompras)) ?></strong>
        </article>
        <article class="tarjeta-kpi kpi-exito">
            <span class="kpi-etiqueta">Total pagado</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($totalPagado)) ?></strong>
        </article>
        <article class="tarjeta-kpi <?= $totalSaldo > 0 ? 'kpi-error' : 'kpi-exito' ?>">
            <span class="kpi-etiqueta">Saldo pendiente a proveedores</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($totalSaldo)) ?></strong>
        </article>
    </div>

    <section class="tarjeta-sistema" data-lista>
        <div class="barra-filtros">
            <div class="buscador-caja">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" data-buscar placeholder="Buscar compra por número, proveedor o fecha..." aria-label="Buscar compra">
            </div>

            <div class="grupo-pildoras" role="group" aria-label="Filtrar por estado">
                <button type="button" class="pildora-filtro activa" data-filtro="">Todas</button>
                <button type="button" class="pildora-filtro" data-filtro="Pagada">Pagadas</button>
                <button type="button" class="pildora-filtro" data-filtro="Parcial">Parciales</button>
                <button type="button" class="pildora-filtro" data-filtro="Pendiente">Pendientes</button>
            </div>

            <span class="badge-conteo" data-contador></span>
        </div>

        <?php if (!empty($compras)): ?>
            <div class="tabla-contenedor">
                <table class="tabla-sistema">
                    <thead>
                        <tr>
                            <th>Compra</th>
                            <th>Fecha</th>
                            <th>Proveedor</th>
                            <th class="num">Total</th>
                            <th class="num">Pagado</th>
                            <th class="num">Saldo</th>
                            <th>Estado</th>
                            <th class="centro">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($compras as $c): ?>
                            <?php
                            $estado   = (string) ($c['estado_pago'] ?? 'Pendiente');
                            $saldo    = max(0.0, (float) ($c['saldo_pendiente'] ?? 0));
                            $clsBadge = $estado === 'Pagada' ? 'estado-ok' : ($estado === 'Parcial' ? 'estado-alerta' : 'estado-error');
                            $fechaFmt = !empty($c['fecha_compra']) ? date('d/m/Y', strtotime($c['fecha_compra'])) : '—';
                            $provTxt  = trim((string) ($c['proveedor'] ?? 'Sin proveedor'));
                            $busq     = mb_strtolower('#' . $c['id_compra'] . ' ' . $provTxt . ' ' . $fechaFmt . ' ' . $estado, 'UTF-8');
                            ?>
                            <tr data-estado="<?= esc($estado) ?>" data-texto="<?= esc($busq) ?>">
                                <td class="id-registro">#<?= esc($c['id_compra']) ?></td>
                                <td><?= esc($fechaFmt) ?></td>
                                <td><strong><?= esc($provTxt !== '' ? $provTxt : 'Proveedor') ?></strong></td>
                                <td class="num"><?= esc(formatear_gs($c['total'] ?? 0)) ?></td>
                                <td class="num"><?= esc(formatear_gs($c['monto_pagado'] ?? 0)) ?></td>
                                <td class="num"><strong><?= esc(formatear_gs($saldo)) ?></strong></td>
                                <td>
                                    <span class="estado-badge <?= $clsBadge ?>"><?= esc($estado) ?></span>
                                </td>
                                <td>
                                    <div class="acciones-fila centro">
                                        <a href="<?= base_url('compras/ver/' . $c['id_compra']) ?>"
                                           class="btn-taller btn-taller-suave btn-taller-sm">
                                            <i class="bi bi-eye"></i> Detalle
                                        </a>
                                        <?php if ($saldo > 0): ?>
                                            <a href="<?= base_url('compras/pagar/' . $c['id_compra']) ?>"
                                               class="btn-taller btn-taller-primario btn-taller-sm">
                                                <i class="bi bi-cash"></i> Pagar
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="estado-vacio" data-sin-coincidencias hidden>
                <i class="bi bi-search"></i>
                <p>No se encontraron compras con los filtros aplicados.</p>
            </div>
        <?php else: ?>
            <div class="estado-vacio">
                <i class="bi bi-bag-plus"></i>
                <p>Todavía no hay compras registradas en el taller.</p>
                <a href="<?= base_url('compras/crear') ?>" class="btn-taller btn-taller-primario">
                    <i class="bi bi-plus-circle"></i> Registrar primera compra
                </a>
            </div>
        <?php endif; ?>
    </section>

<?= view('layouts/_pie', ['extraJs' => ['assets/js/transacciones.js']]) ?>
