<?php
$compra = $compra ?? [];
$detalles = $detalles ?? [];
$pagos = $pagos ?? [];

$totalCompra = (float) ($compra['total'] ?? 0);
$pagado = (float) ($totalPagado ?? 0);
$saldo = (float) ($saldoPendiente ?? max(0, $totalCompra - $pagado));

if ($saldo <= 0) {
    $estado = 'Pagada';
    $claseEstado = 'inv-estado-disponible';
    $iconoEstado = 'bi-check-circle-fill';
} elseif ($pagado > 0) {
    $estado = 'Parcial';
    $claseEstado = 'inv-estado-bajo';
    $iconoEstado = 'bi-clock-history';
} else {
    $estado = 'Pendiente';
    $claseEstado = 'inv-estado-agotado';
    $iconoEstado = 'bi-exclamation-circle';
}

$nombreProveedor = trim((string) ($compra['proveedor'] ?? ''));

if ($nombreProveedor === '') {
    $nombreProveedor = 'Sin proveedor asignado';
}

$esJuridica = ($compra['tipo_persona'] ?? '') === 'Juridica';

// Variante de una línea (si el controlador la envía).
$etiquetaVariante = function (array $detalle) {
    return trim(implode(' · ', array_filter([
        $detalle['nombre_marca'] ?? '',
        $detalle['nombre_color'] ?? '',
        $detalle['codigo_variante'] ?? '',
    ])));
};
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Detalle de compra') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/inventario.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/transacciones.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<?= view('layouts/_barra_superior') ?>
<?= view('layouts/_menu') ?>

<div class="contenedor inv-pagina">

    <div class="inv-encabezado">
        <div>
            <span class="inv-etiqueta">INVENTARIO</span>
            <h1>Compra #<?= esc($compra['id_compra']) ?></h1>
            <p class="inv-subtitulo-pagina">Materiales, pagos y saldo de la compra.</p>
        </div>

        <div class="inv-acciones-cab">
            <?php if ($saldo > 0): ?>
                <a href="<?= base_url('compras/pagar/' . $compra['id_compra']) ?>" class="inv-btn inv-btn-primario">
                    <i class="bi bi-cash-coin"></i> Registrar pago
                </a>
            <?php endif; ?>
            <a href="<?= base_url('compras') ?>" class="inv-btn">
                <i class="bi bi-arrow-left"></i> Volver al listado
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="inv-mensaje inv-mensaje-ok"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="inv-mensaje inv-mensaje-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <!-- RESUMEN DE IMPORTES -->
    <section class="inv-resumen">
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Total</span>
            <span class="inv-kpi-valor" style="font-size:20px;">Gs. <?= number_format($totalCompra, 0, ',', '.') ?></span>
        </div>
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Pagado</span>
            <span class="inv-kpi-valor" style="font-size:20px;color:#287344;">Gs. <?= number_format($pagado, 0, ',', '.') ?></span>
        </div>
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Saldo pendiente</span>
            <span class="inv-kpi-valor" style="font-size:20px;color:<?= $saldo > 0 ? '#a52d3c' : '#287344' ?>;">
                Gs. <?= number_format($saldo, 0, ',', '.') ?>
            </span>
        </div>
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Estado</span>
            <span class="inv-kpi-valor" style="font-size:16px;">
                <span class="inv-estado <?= $claseEstado ?>">
                    <i class="bi <?= $iconoEstado ?>"></i> <?= esc($estado) ?>
                </span>
            </span>
        </div>
    </section>

    <!-- DATOS DE LA COMPRA -->
    <section class="inv-card">
        <div class="inv-card-cab">
            <div>
                <h2>Datos de la compra</h2>
                <p>Proveedor y fecha.</p>
            </div>
        </div>

        <div class="tx-datos">
            <div class="tx-dato">
                <span>Proveedor</span>
                <strong><?= esc($nombreProveedor) ?></strong>
            </div>
            <div class="tx-dato">
                <span><?= $esJuridica ? 'RUC' : 'Cédula' ?></span>
                <strong><?= esc($esJuridica ? ($compra['ruc'] ?? '—') : ($compra['cedula'] ?? '—')) ?></strong>
            </div>
            <div class="tx-dato">
                <span>Fecha de compra</span>
                <strong>
                    <?= !empty($compra['fecha_compra'])
                        ? esc(date('d/m/Y', strtotime($compra['fecha_compra'])))
                        : '—' ?>
                </strong>
            </div>
            <div class="tx-dato">
                <span>Teléfono</span>
                <strong><?= esc($compra['telefono'] ?? '—') ?></strong>
            </div>
            <div class="tx-dato">
                <span>Dirección</span>
                <strong><?= esc($compra['direccion'] ?? '—') ?></strong>
            </div>
        </div>
    </section>

    <!-- MATERIALES -->
    <section class="inv-card">
        <div class="inv-card-cab">
            <div>
                <h2>Materiales comprados</h2>
                <p><?= count($detalles) ?> <?= count($detalles) === 1 ? 'material' : 'materiales' ?></p>
            </div>
        </div>

        <?php if (!empty($detalles)): ?>
            <div class="inv-tabla-wrap">
                <table class="inv-tabla" style="min-width:640px;">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Presentación</th>
                            <th class="num">Cantidad</th>
                            <th class="num">Precio</th>
                            <th class="num">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detalles as $detalle): ?>
                            <?php $variante = $etiquetaVariante($detalle); ?>
                            <tr>
                                <td>
                                    <strong><?= esc($detalle['nombre_producto']) ?></strong>
                                    <?php if ($variante !== ''): ?>
                                        <span class="inv-prod-sub"><?= esc($variante) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= esc($detalle['nombre_presentacion']
                                        ?? $detalle['abreviatura']
                                        ?? $detalle['nombre_unidad']
                                        ?? '—') ?>
                                </td>
                                <td class="num"><?= esc($detalle['cantidad']) ?></td>
                                <td class="num tx-monto">Gs. <?= number_format((float) $detalle['precio'], 0, ',', '.') ?></td>
                                <td class="num tx-monto tx-monto-fuerte">
                                    Gs. <?= number_format((float) $detalle['cantidad'] * (float) $detalle['precio'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="tx-total" style="margin:16px 0 0;">
                <span>Total de la compra</span>
                <strong>Gs. <?= number_format($totalCompra, 0, ',', '.') ?></strong>
            </div>
        <?php else: ?>
            <div class="inv-vacio">Esta compra no tiene materiales registrados.</div>
        <?php endif; ?>
    </section>

    <!-- PAGOS -->
    <section class="inv-card">
        <div class="inv-card-cab">
            <div>
                <h2>Pagos realizados</h2>
                <p><?= count($pagos) ?> <?= count($pagos) === 1 ? 'pago' : 'pagos' ?></p>
            </div>

            <?php if ($saldo > 0): ?>
                <a href="<?= base_url('compras/pagar/' . $compra['id_compra']) ?>" class="inv-btn">
                    <i class="bi bi-cash-coin"></i> Registrar pago
                </a>
            <?php endif; ?>
        </div>

        <?php if (!empty($pagos)): ?>
            <div class="inv-tabla-wrap">
                <table class="inv-tabla" style="min-width:420px;">
                    <thead>
                        <tr>
                            <th>N.º de pago</th>
                            <th>Fecha</th>
                            <th class="num">Monto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pagos as $pago): ?>
                            <tr>
                                <td><span class="tx-numero">#<?= esc($pago['id_pago_compra']) ?></span></td>
                                <td>
                                    <?= !empty($pago['fecha_pago'])
                                        ? esc(date('d/m/Y', strtotime($pago['fecha_pago'])))
                                        : '—' ?>
                                </td>
                                <td class="num tx-monto tx-monto-ok">
                                    Gs. <?= number_format((float) $pago['monto_pagado'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="inv-vacio">Todavía no se registraron pagos para esta compra.</div>
        <?php endif; ?>
    </section>

</div>

</body>
</html>