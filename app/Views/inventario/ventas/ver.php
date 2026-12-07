<?php
$venta = $venta ?? [];
$detalles = $detalles ?? [];

$estadoVenta = trim((string) ($venta['estado_pago'] ?? 'Pendiente'));

if (in_array($estadoVenta, ['Pagado', 'Pagada'], true)) {
    $claseEstado = 'inv-estado-disponible';
    $estadoTexto = 'Pagada';
} elseif ($estadoVenta === 'Parcial') {
    $claseEstado = 'inv-estado-bajo';
    $estadoTexto = 'Parcial';
} else {
    $claseEstado = 'inv-estado-agotado';
    $estadoTexto = 'Pendiente';
}

$nombreCliente = trim(($venta['nombre'] ?? '') . ' ' . ($venta['apellido'] ?? ''));

if ($nombreCliente === '') {
    $nombreCliente = 'Sin cliente asignado';
}

$etiquetaVariante = function (array $detalle) {
    return trim(implode(' · ', array_filter([
        $detalle['nombre_marca'] ?? '',
        $detalle['nombre_color'] ?? '',
        $detalle['codigo_variante'] ?? '',
    ])));
};

// Subtotal de una línea (descuenta el monto de descuento si el controlador lo envía).
$subtotalLinea = function (array $detalle) {
    return ((float) $detalle['cantidad'] * (float) $detalle['precio'])
        - (float) ($detalle['monto_descuento'] ?? 0);
};

$totalLineas = 0;
$hayDescuento = false;

foreach ($detalles as $d) {
    $totalLineas += $subtotalLinea($d);

    if ((float) ($d['monto_descuento'] ?? 0) > 0) {
        $hayDescuento = true;
    }
}

$totalVenta = isset($venta['total']) ? (float) $venta['total'] : $totalLineas;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Detalle de venta') ?></title>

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
            <h1>Venta #<?= esc($venta['id_venta']) ?></h1>
            <p class="inv-subtitulo-pagina">Productos vendidos y estado de cobro.</p>
        </div>

        <div class="inv-acciones-cab">
            <a href="<?= base_url('ventas') ?>" class="inv-btn">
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

    <!-- DATOS DE LA VENTA -->
    <section class="inv-card">
        <div class="inv-card-cab">
            <div>
                <h2>Datos de la venta</h2>
                <p>Cliente, fecha y estado del pago.</p>
            </div>
        </div>

        <div class="tx-datos">
            <div class="tx-dato">
                <span>Cliente</span>
                <strong><?= esc($nombreCliente) ?></strong>
            </div>
            <div class="tx-dato">
                <span>Cédula</span>
                <strong><?= esc($venta['cedula'] ?? '—') ?></strong>
            </div>
            <div class="tx-dato">
                <span>Fecha de venta</span>
                <strong>
                    <?= !empty($venta['fecha_venta'])
                        ? esc(date('d/m/Y', strtotime($venta['fecha_venta'])))
                        : '—' ?>
                </strong>
            </div>
            <div class="tx-dato">
                <span>Estado del pago</span>
                <strong><span class="inv-estado <?= $claseEstado ?>"><?= esc($estadoTexto) ?></span></strong>
            </div>
            <div class="tx-dato">
                <span>Total</span>
                <strong>Gs. <?= number_format($totalVenta, 0, ',', '.') ?></strong>
            </div>
        </div>
    </section>

    <!-- PRODUCTOS -->
    <section class="inv-card">
        <div class="inv-card-cab">
            <div>
                <h2>Productos vendidos</h2>
                <p><?= count($detalles) ?> <?= count($detalles) === 1 ? 'producto' : 'productos' ?></p>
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
                            <?php if ($hayDescuento): ?>
                                <th class="num">Descuento</th>
                            <?php endif; ?>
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
                                <td><?= esc($detalle['nombre_presentacion'] ?? '—') ?></td>
                                <td class="num"><?= esc($detalle['cantidad']) ?></td>
                                <td class="num tx-monto">Gs. <?= number_format((float) $detalle['precio'], 0, ',', '.') ?></td>
                                <?php if ($hayDescuento): ?>
                                    <td class="num tx-monto tx-monto-ok">
                                        <?= (float) ($detalle['monto_descuento'] ?? 0) > 0
                                            ? '− Gs. ' . number_format((float) $detalle['monto_descuento'], 0, ',', '.')
                                            : '—' ?>
                                    </td>
                                <?php endif; ?>
                                <td class="num tx-monto tx-monto-fuerte">
                                    Gs. <?= number_format($subtotalLinea($detalle), 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="tx-total" style="margin:16px 0 0;">
                <span>Total de la venta</span>
                <strong>Gs. <?= number_format($totalVenta, 0, ',', '.') ?></strong>
            </div>
        <?php else: ?>
            <div class="inv-vacio">Esta venta no tiene productos registrados.</div>
        <?php endif; ?>
    </section>

</div>

</body>
</html>