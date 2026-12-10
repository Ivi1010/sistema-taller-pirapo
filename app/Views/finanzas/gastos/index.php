<?php
$aportes        = $aportes ?? [];
$gastos         = $gastos ?? [];
$totalAportes   = (float) ($totalAportes ?? 0);
$totalGastos    = (float) ($totalGastos ?? 0);
$saldoTotal     = (float) ($saldoTotal ?? 0);
$cantidadGastos = (int) ($cantidadGastos ?? count($gastos));
?>
<?= view('layouts/_head', ['titulo' => 'Gastos del taller']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Finanzas</span>
            <h1>Control de gastos</h1>
            <p>Seguimiento de gastos cubiertos con los aportes municipales recibidos.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('finanzas') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver a Finanzas
            </a>
            <a href="<?= base_url('finanzas/gastos/crear') ?>" class="btn-taller btn-taller-primario">
                <i class="bi bi-plus-circle"></i> Registrar gasto
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <div class="grid-kpi">
        <article class="tarjeta-kpi kpi-bordo">
            <span class="kpi-etiqueta">Total aportes</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($totalAportes)) ?></strong>
        </article>
        <article class="tarjeta-kpi kpi-error">
            <span class="kpi-etiqueta">Total gastado (<?= $cantidadGastos ?>)</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($totalGastos)) ?></strong>
        </article>
        <article class="tarjeta-kpi kpi-exito">
            <span class="kpi-etiqueta">Saldo disponible</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($saldoTotal)) ?></strong>
        </article>
    </div>

    <div class="grid-dos-columnas">
        <section class="tarjeta-sistema">
            <div class="tarjeta-cabecera">
                <div class="tarjeta-icono"><i class="bi bi-wallet"></i></div>
                <div>
                    <h2>Disponibilidad por aporte</h2>
                    <p>Saldo restante en cada aporte municipal.</p>
                </div>
            </div>

            <?php if (!empty($aportes)): ?>
                <div class="tabla-contenedor">
                    <table class="tabla-sistema">
                        <thead>
                            <tr>
                                <th>Aporte</th>
                                <th>Fecha</th>
                                <th class="num">Recibido</th>
                                <th class="num">Disponible</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($aportes as $ap): ?>
                                <?php $saldo = (float) ($ap['saldo_disponible'] ?? 0); ?>
                                <tr>
                                    <td class="id-registro">#<?= esc($ap['id_aporte']) ?></td>
                                    <td><?= !empty($ap['fecha_aporte']) ? esc(date('d/m/Y', strtotime($ap['fecha_aporte']))) : '—' ?></td>
                                    <td class="num"><?= esc(formatear_gs($ap['monto'] ?? 0)) ?></td>
                                    <td class="num">
                                        <span class="estado-badge <?= $saldo > 0 ? 'estado-ok' : 'estado-neutro' ?>">
                                            <?= esc(formatear_gs($saldo)) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="estado-vacio">
                    <p>No hay aportes municipales registrados.</p>
                </div>
            <?php endif; ?>
        </section>

        <section class="tarjeta-sistema">
            <div class="tarjeta-cabecera">
                <div class="tarjeta-icono"><i class="bi bi-receipt"></i></div>
                <div>
                    <h2>Historial de gastos</h2>
                    <p>Detalle de egresos ejecutados.</p>
                </div>
            </div>

            <div class="barra-filtros">
                <div class="buscador-caja">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="search"
                           data-tabla-buscar="#tablaGastos"
                           placeholder="Buscar gasto por descripción o fecha..."
                           aria-label="Buscar gasto">
                </div>
            </div>

            <?php if (!empty($gastos)): ?>
                <div class="tabla-contenedor">
                    <table class="tabla-sistema" id="tablaGastos">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Descripción</th>
                                <th>Aporte</th>
                                <th class="num">Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($gastos as $g): ?>
                                <?php $fFmt = !empty($g['fecha_gasto']) ? date('d/m/Y', strtotime($g['fecha_gasto'])) : '—'; ?>
                                <tr data-fila-dato
                                    data-busqueda="<?= esc(mb_strtolower($fFmt . ' ' . ($g['descripcion'] ?? ''), 'UTF-8')) ?>">
                                    <td><?= esc($fFmt) ?></td>
                                    <td><?= esc($g['descripcion'] ?? 'Sin descripción') ?></td>
                                    <td class="id-registro">#<?= esc($g['id_aporte']) ?></td>
                                    <td class="num"><strong><?= esc(formatear_gs($g['monto'] ?? 0)) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="estado-vacio fila-oculta" data-vacio-para="#tablaGastos">
                    <i class="bi bi-search"></i>
                    <p>No se encontraron gastos con ese filtro.</p>
                </div>
            <?php else: ?>
                <div class="estado-vacio">
                    <i class="bi bi-receipt"></i>
                    <p>Todavía no hay gastos registrados.</p>
                </div>
            <?php endif; ?>
        </section>
    </div>

<?= view('layouts/_pie') ?>
