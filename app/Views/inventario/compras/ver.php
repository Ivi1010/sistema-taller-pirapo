<?php
$compra         = $compra ?? [];
$detalles       = $detalles ?? [];
$pagos          = $pagos ?? [];
$totalPagado    = (float) ($totalPagado ?? 0);
$saldoPendiente = (float) ($saldoPendiente ?? 0);
$totalCompra    = (float) ($compra['total'] ?? 0);
$estadoPago     = $saldoPendiente <= 0 ? 'Pagada' : ($totalPagado > 0 ? 'Parcial' : 'Pendiente');
$clsBadge       = $estadoPago === 'Pagada' ? 'estado-ok' : ($estadoPago === 'Parcial' ? 'estado-alerta' : 'estado-error');
?>
<?= view('layouts/_head', ['titulo' => $titulo ?? 'Detalle de compra', 'extraCss' => ['assets/css/transacciones.css']]) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Compras</span>
            <h1>Compra #<?= esc($compra['id_compra'] ?? '') ?></h1>
            <p>
                Proveedor: <strong><?= esc($compra['proveedor'] ?? 'Sin proveedor') ?></strong>
                · Fecha: <?= !empty($compra['fecha_compra']) ? esc(date('d/m/Y', strtotime($compra['fecha_compra']))) : '—' ?>
            </p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('compras') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
            <?php if ($saldoPendiente > 0): ?>
                <a href="<?= base_url('compras/pagar/' . $compra['id_compra']) ?>" class="btn-taller btn-taller-primario">
                    <i class="bi bi-cash"></i> Registrar pago
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <div class="grid-kpi">
        <article class="tarjeta-kpi kpi-bordo">
            <span class="kpi-etiqueta">Total compra</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($totalCompra)) ?></strong>
        </article>
        <article class="tarjeta-kpi kpi-exito">
            <span class="kpi-etiqueta">Total pagado</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($totalPagado)) ?></strong>
        </article>
        <article class="tarjeta-kpi <?= $saldoPendiente > 0 ? 'kpi-error' : 'kpi-exito' ?>">
            <span class="kpi-etiqueta">Saldo pendiente</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($saldoPendiente)) ?></strong>
        </article>
        <article class="tarjeta-kpi">
            <span class="kpi-etiqueta">Estado</span>
            <strong class="kpi-valor"><span class="estado-badge <?= $clsBadge ?>"><?= esc($estadoPago) ?></span></strong>
        </article>
    </div>

    <div class="grid-dos-columnas">
        <section class="tarjeta-sistema">
            <div class="tarjeta-cabecera">
                <div class="tarjeta-icono"><i class="bi bi-box-seam"></i></div>
                <div>
                    <h2>Materiales incluidos</h2>
                    <p>Detalle de productos ingresados al stock.</p>
                </div>
            </div>

            <?php if (!empty($detalles)): ?>
                <div class="tabla-contenedor">
                    <table class="tabla-sistema">
                        <thead>
                            <tr>
                                <th>Producto / Presentación</th>
                                <th class="num">Cantidad</th>
                                <th class="num">Precio</th>
                                <th class="num">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($detalles as $d): ?>
                                <?php
                                $cant    = (float) ($d['cantidad'] ?? 0);
                                $precio  = (float) ($d['precio_unitario'] ?? $d['precio'] ?? 0);
                                $sub     = (float) ($d['subtotal'] ?? ($cant * $precio));
                                $varTxt  = implode(' · ', array_filter([
                                    $d['nombre_marca'] ?? '',
                                    $d['nombre_color'] ?? '',
                                    !empty($d['codigo_variante']) ? 'Cód. ' . $d['codigo_variante'] : '',
                                ]));
                                ?>
                                <tr>
                                    <td>
                                        <strong><?= esc($d['nombre_producto'] ?? '') ?></strong>
                                        <small class="d-block texto-suave">
                                            <?= esc($d['nombre_presentacion'] ?? 'Presentación') ?>
                                            <?= $varTxt !== '' ? ' · ' . esc($varTxt) : '' ?>
                                        </small>
                                    </td>
                                    <td class="num"><?= esc(rtrim(rtrim(number_format($cant, 2, ',', '.'), '0'), ',')) ?></td>
                                    <td class="num"><?= esc(formatear_gs($precio)) ?></td>
                                    <td class="num"><strong><?= esc(formatear_gs($sub)) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="estado-vacio"><p>No hay líneas de detalle registradas.</p></div>
            <?php endif; ?>
        </section>

        <section class="tarjeta-sistema">
            <div class="tarjeta-cabecera">
                <div class="tarjeta-icono"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <h2>Pagos realizados</h2>
                    <p>Historial de abonos registrados al proveedor.</p>
                </div>
            </div>

            <?php if (!empty($pagos)): ?>
                <div class="tabla-contenedor">
                    <table class="tabla-sistema">
                        <thead>
                            <tr>
                                <th>Fecha de pago</th>
                                <th class="num">Monto abonado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pagos as $p): ?>
                                <tr>
                                    <td><?= !empty($p['fecha_pago']) ? esc(date('d/m/Y', strtotime($p['fecha_pago']))) : '—' ?></td>
                                    <td class="num"><strong><?= esc(formatear_gs($p['monto_pagado'] ?? 0)) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="estado-vacio"><p>Aún no se registraron pagos sobre esta compra.</p></div>
            <?php endif; ?>
        </section>
    </div>

<?= view('layouts/_pie') ?>
