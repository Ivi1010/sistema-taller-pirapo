<?php
$compras = $compras ?? [];

$totalComprado = 0;
$totalPagadoGeneral = 0;
$totalSaldo = 0;

foreach ($compras as $c) {
    $totalComprado += (float) ($c['total'] ?? 0);
    $totalPagadoGeneral += (float) ($c['monto_pagado'] ?? 0);
    $totalSaldo += (float) ($c['saldo_pendiente'] ?? 0);
}

$clasesEstado = [
    'Pagada'    => 'inv-estado-disponible',
    'Parcial'   => 'inv-estado-bajo',
    'Pendiente' => 'inv-estado-agotado',
];

$iconosEstado = [
    'Pagada'    => 'bi-check-circle-fill',
    'Parcial'   => 'bi-clock-history',
    'Pendiente' => 'bi-exclamation-circle',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Compras') ?></title>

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
            <h1>Compras</h1>
            <p class="inv-subtitulo-pagina">Compras a proveedores y control de los pagos pendientes.</p>
        </div>

        <div class="inv-acciones-cab">
            <a href="<?= base_url('compras/crear') ?>" class="inv-btn inv-btn-primario">
                <i class="bi bi-plus-circle"></i> Registrar compra
            </a>
            <a href="<?= base_url('inventario') ?>" class="inv-btn">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="inv-mensaje inv-mensaje-ok"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="inv-mensaje inv-mensaje-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <!-- RESUMEN -->
    <section class="inv-resumen">
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Compras</span>
            <span class="inv-kpi-valor"><?= count($compras) ?></span>
        </div>
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Total comprado</span>
            <span class="inv-kpi-valor" style="font-size:20px;">Gs. <?= number_format($totalComprado, 0, ',', '.') ?></span>
        </div>
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Total pagado</span>
            <span class="inv-kpi-valor" style="font-size:20px;color:#287344;">Gs. <?= number_format($totalPagadoGeneral, 0, ',', '.') ?></span>
        </div>
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Saldo pendiente</span>
            <span class="inv-kpi-valor" style="font-size:20px;color:#a52d3c;">Gs. <?= number_format($totalSaldo, 0, ',', '.') ?></span>
        </div>
    </section>

    <?php if (!empty($compras)): ?>

        <!-- BÚSQUEDA Y FILTROS -->
        <div class="tx-filtros">
            <input type="search" class="tx-buscar" data-buscar
                   placeholder="Buscar por proveedor o número...">

            <div class="inv-pildoras">
                <button type="button" class="inv-pildora activa" data-filtro="">Todas</button>
                <button type="button" class="inv-pildora" data-filtro="pendiente">
                    <span class="inv-punto inv-punto-sin_stock"></span> Pendientes
                </button>
                <button type="button" class="inv-pildora" data-filtro="parcial">
                    <span class="inv-punto inv-punto-bajo"></span> Parciales
                </button>
                <button type="button" class="inv-pildora" data-filtro="pagada">
                    <span class="inv-punto inv-punto-disponible"></span> Pagadas
                </button>
            </div>
        </div>

        <div class="inv-resumen-linea" data-contador><?= count($compras) ?> registros</div>

        <div class="inv-tabla-wrap" data-lista>
            <table class="inv-tabla">
                <thead>
                    <tr>
                        <th>N.º</th>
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
                <?php foreach ($compras as $compra): ?>

                    <?php
                        $estado = $compra['estado_pago'] ?? 'Pendiente';
                        $proveedor = trim((string) ($compra['proveedor'] ?? ''));

                        if ($proveedor === '') {
                            $proveedor = 'Sin proveedor asignado';
                        }

                        $saldo = (float) ($compra['saldo_pendiente'] ?? 0);
                        $textoFila = mb_strtolower('#' . $compra['id_compra'] . ' ' . $compra['id_compra'] . ' ' . $proveedor, 'UTF-8');
                    ?>

                    <tr data-estado="<?= esc(mb_strtolower($estado, 'UTF-8')) ?>"
                        data-texto="<?= esc($textoFila) ?>">

                        <td><span class="tx-numero">#<?= esc($compra['id_compra']) ?></span></td>

                        <td>
                            <?= !empty($compra['fecha_compra'])
                                ? esc(date('d/m/Y', strtotime($compra['fecha_compra'])))
                                : '—' ?>
                        </td>

                        <td><strong><?= esc($proveedor) ?></strong></td>

                        <td class="num tx-monto tx-monto-fuerte">
                            Gs. <?= number_format((float) $compra['total'], 0, ',', '.') ?>
                        </td>

                        <td class="num tx-monto tx-monto-ok">
                            Gs. <?= number_format((float) ($compra['monto_pagado'] ?? 0), 0, ',', '.') ?>
                        </td>

                        <td class="num tx-monto <?= $saldo > 0 ? 'tx-monto-mal' : '' ?>">
                            Gs. <?= number_format($saldo, 0, ',', '.') ?>
                        </td>

                        <td>
                            <span class="inv-estado <?= $clasesEstado[$estado] ?? 'inv-estado-agotado' ?>">
                                <i class="bi <?= $iconosEstado[$estado] ?? 'bi-exclamation-circle' ?>"></i>
                                <?= esc($estado) ?>
                            </span>
                        </td>

                        <td class="centro">
                            <div class="inv-acciones-fila">
                                <a class="inv-icono-link"
                                   href="<?= base_url('compras/ver/' . $compra['id_compra']) ?>"
                                   title="Ver detalle">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <?php if ($saldo > 0): ?>
                                    <a class="inv-icono-link"
                                       href="<?= base_url('compras/pagar/' . $compra['id_compra']) ?>"
                                       title="Registrar pago">
                                        <i class="bi bi-cash-coin"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>
                </tbody>
            </table>

            <div class="tx-sin-coincidencias" data-sin-coincidencias hidden>
                No hay compras que coincidan con la búsqueda o el filtro.
            </div>
        </div>

    <?php else: ?>

        <div class="inv-sin-resultados">
            <i class="bi bi-cart-x"></i>
            <h3>Todavía no hay compras registradas</h3>
            <p>Cuando registres una compra, aparecerá en este listado y sumará stock al inventario.</p>

            <a href="<?= base_url('compras/crear') ?>" class="inv-btn inv-btn-primario">
                <i class="bi bi-plus-circle"></i> Registrar la primera compra
            </a>
        </div>

    <?php endif; ?>

</div>

<script src="<?= base_url('assets/js/validaciones.js') ?>"></script>

</body>
</html>