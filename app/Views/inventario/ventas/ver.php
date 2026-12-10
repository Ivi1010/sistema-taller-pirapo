<?php
$venta    = $venta ?? [];
$detalles = $detalles ?? [];
$estado   = (string) ($venta['estado_pago'] ?? 'Pendiente');
$clsBadge = $estado === 'Pagado' ? 'estado-ok' : ($estado === 'Parcial' ? 'estado-alerta' : 'estado-error');
$cliente  = trim((string) ($venta['nombre_cliente'] ?? trim(($venta['nombre'] ?? '') . ' ' . ($venta['apellido'] ?? ''))));
$doc      = ($venta['tipo_persona'] ?? 'Fisica') === 'Juridica' ? ($venta['ruc'] ?? '') : ($venta['cedula'] ?? '');
$saldo    = isset($venta['saldo_pendiente']) && $venta['saldo_pendiente'] !== null ? (float) $venta['saldo_pendiente'] : null;
?>
<?= view('layouts/_head', ['titulo' => $titulo ?? 'Detalle de venta', 'extraCss' => ['assets/css/transacciones.css']]) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Ventas</span>
            <h1>Venta #<?= esc($venta['id_venta'] ?? '') ?></h1>
            <p>
                Cliente: <strong><?= esc($cliente !== '' ? $cliente : 'Cliente') ?></strong>
                <?= $doc !== '' ? ' · ' . esc($doc) : '' ?>
                · Fecha: <?= !empty($venta['fecha_venta']) ? esc(date('d/m/Y', strtotime($venta['fecha_venta']))) : '—' ?>
            </p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('ventas') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <div class="grid-kpi">
        <article class="tarjeta-kpi kpi-bordo">
            <span class="kpi-etiqueta">Total de la venta</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($venta['total'] ?? 0)) ?></strong>
        </article>
        <article class="tarjeta-kpi">
            <span class="kpi-etiqueta">Estado de cobro</span>
            <strong class="kpi-valor"><span class="estado-badge <?= $clsBadge ?>"><?= esc($estado) ?></span></strong>
        </article>
        <?php if ($saldo !== null): ?>
            <article class="tarjeta-kpi <?= $saldo > 0 ? 'kpi-advertencia' : 'kpi-exito' ?>">
                <span class="kpi-etiqueta">Saldo pendiente</span>
                <strong class="kpi-valor"><?= esc(formatear_gs($saldo)) ?></strong>
            </article>
        <?php endif; ?>
    </div>

    <section class="tarjeta-sistema">
        <div class="tarjeta-cabecera">
            <div class="tarjeta-icono"><i class="bi bi-bag-check"></i></div>
            <div>
                <h2>Productos incluidos en la venta</h2>
                <p>Detalle de presentaciones vendidas e importes calculados.</p>
            </div>
        </div>

        <?php if (!empty($detalles)): ?>
            <div class="tabla-contenedor">
                <table class="tabla-sistema">
                    <thead>
                        <tr>
                            <th>Producto / Presentación</th>
                            <th class="num">Cantidad</th>
                            <th class="num">Precio unitario</th>
                            <th class="num">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detalles as $d): ?>
                            <?php
                            $cant    = (float) ($d['cantidad'] ?? 0);
                            $precio  = (float) ($d['precio'] ?? 0);
                            $porc    = (float) ($d['porcentaje_descuento'] ?? 0);
                            $desc    = (float) ($d['monto_descuento'] ?? 0);
                            $sub     = round(($cant * $precio) - $desc, 2);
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
                                <td class="num">
                                    <?= esc(formatear_gs($precio)) ?>
                                    <?php if ($desc > 0): ?>
                                        <small class="d-block text-success">-<?= esc(rtrim(rtrim(number_format($porc, 2, ',', '.'), '0'), ',')) ?>% (-<?= esc(formatear_gs($desc)) ?>)</small>
                                    <?php endif; ?>
                                </td>
                                <td class="num"><strong><?= esc(formatear_gs($sub)) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="estado-vacio"><p>No hay detalles registrados para esta venta.</p></div>
        <?php endif; ?>
    </section>

<?= view('layouts/_pie') ?>
