<?php
$ventas = $ventas ?? [];

$totalVendido = 0;
$totalPendiente = 0;

foreach ($ventas as $v) {
    $totalVendido += (float) ($v['total'] ?? 0);
    $totalPendiente += (float) ($v['saldo_pendiente'] ?? 0);
}

// Normaliza el estado (Pagado / Pagada -> pagada).
$normalizarEstado = function ($estado) {
    $estado = trim((string) $estado);

    if (in_array($estado, ['Pagado', 'Pagada'], true)) {
        return 'pagada';
    }

    return $estado === 'Parcial' ? 'parcial' : 'pendiente';
};

$clasesEstado = [
    'pagada'    => 'inv-estado-disponible',
    'parcial'   => 'inv-estado-bajo',
    'pendiente' => 'inv-estado-agotado',
];

$etiquetasEstado = [
    'pagada'    => 'Pagada',
    'parcial'   => 'Parcial',
    'pendiente' => 'Pendiente',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Ventas') ?></title>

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
            <h1>Ventas</h1>
            <p class="inv-subtitulo-pagina">Ventas realizadas y estado de cobro de cada una.</p>
        </div>

        <div class="inv-acciones-cab">
            <a href="<?= base_url('ventas/crear') ?>" class="inv-btn inv-btn-primario">
                <i class="bi bi-plus-circle"></i> Registrar venta
            </a>
            <a href="<?= base_url('inventario') ?>" class="inv-btn">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?php foreach (['success', 'mensaje'] as $clave): ?>
        <?php if (session()->getFlashdata($clave)): ?>
            <div class="inv-mensaje inv-mensaje-ok"><?= esc(session()->getFlashdata($clave)) ?></div>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="inv-mensaje inv-mensaje-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <!-- RESUMEN -->
    <section class="inv-resumen">
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Ventas</span>
            <span class="inv-kpi-valor"><?= count($ventas) ?></span>
        </div>
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Total vendido</span>
            <span class="inv-kpi-valor" style="font-size:20px;">Gs. <?= number_format($totalVendido, 0, ',', '.') ?></span>
        </div>
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Por cobrar</span>
            <span class="inv-kpi-valor" style="font-size:20px;color:<?= $totalPendiente > 0 ? '#a52d3c' : '#287344' ?>;">
                Gs. <?= number_format($totalPendiente, 0, ',', '.') ?>
            </span>
        </div>
    </section>

    <?php if (!empty($ventas)): ?>

        <!-- BÚSQUEDA Y FILTROS -->
        <div class="tx-filtros">
            <input type="search" class="tx-buscar" data-buscar
                   placeholder="Buscar por cliente, cédula o número...">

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

        <div class="inv-resumen-linea" data-contador><?= count($ventas) ?> registros</div>

        <div class="inv-tabla-wrap" data-lista>
            <table class="inv-tabla">
                <thead>
                    <tr>
                        <th>N.º</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Cédula</th>
                        <th class="num">Total</th>
                        <th>Estado</th>
                        <th class="centro">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($ventas as $venta): ?>

                    <?php
                        $clave = $normalizarEstado($venta['estado_pago'] ?? 'Pendiente');
                        $estadoVenta = trim((string) ($venta['estado_pago'] ?? 'Pendiente'));

                        $nombreCliente = trim(($venta['nombre'] ?? '') . ' ' . ($venta['apellido'] ?? ''));

                        if ($nombreCliente === '') {
                            $nombreCliente = 'Sin cliente asignado';
                        }

                        $puedePagar = $clave !== 'pagada'
                            && !empty($venta['id_cuenta_cobrar'])
                            && (float) ($venta['saldo_pendiente'] ?? 0) > 0;

                        $textoFila = mb_strtolower(
                            $venta['id_venta'] . ' #' . $venta['id_venta'] . ' ' . $nombreCliente . ' ' . ($venta['cedula'] ?? ''),
                            'UTF-8'
                        );
                    ?>

                    <tr data-estado="<?= $clave ?>" data-texto="<?= esc($textoFila) ?>">

                        <td><span class="tx-numero">#<?= esc($venta['id_venta']) ?></span></td>

                        <td>
                            <?= !empty($venta['fecha_venta'])
                                ? esc(date('d/m/Y', strtotime($venta['fecha_venta'])))
                                : '—' ?>
                        </td>

                        <td><strong><?= esc($nombreCliente) ?></strong></td>

                        <td><?= esc($venta['cedula'] ?? '—') ?></td>

                        <td class="num tx-monto tx-monto-fuerte">
                            Gs. <?= number_format((float) $venta['total'], 0, ',', '.') ?>
                        </td>

                        <td>
                            <span class="inv-estado <?= $clasesEstado[$clave] ?>">
                                <?= esc($etiquetasEstado[$clave]) ?>
                            </span>
                        </td>

                        <td class="centro">
                            <div class="inv-acciones-fila">
                                <a class="inv-icono-link"
                                   href="<?= base_url('ventas/ver/' . $venta['id_venta']) ?>"
                                   title="Ver detalle">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <?php if ($puedePagar): ?>
                                    <a class="inv-icono-link"
                                       href="<?= base_url('finanzas/cuentas-por-cobrar/pagar/' . $venta['id_cuenta_cobrar']) ?>"
                                       title="<?= $estadoVenta === 'Parcial' ? 'Cobrar saldo' : 'Registrar cobro' ?>">
                                        <i class="bi bi-credit-card"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>
                </tbody>
            </table>

            <div class="tx-sin-coincidencias" data-sin-coincidencias hidden>
                No hay ventas que coincidan con la búsqueda o el filtro.
            </div>
        </div>

    <?php else: ?>

        <div class="inv-sin-resultados">
            <i class="bi bi-bag-x"></i>
            <h3>Todavía no hay ventas registradas</h3>
            <p>Cuando registres una venta, aparecerá en este listado y descontará stock del inventario.</p>

            <a href="<?= base_url('ventas/crear') ?>" class="inv-btn inv-btn-primario">
                <i class="bi bi-plus-circle"></i> Registrar la primera venta
            </a>
        </div>

    <?php endif; ?>

</div>

<script src="<?= base_url('assets/js/validaciones.js') ?>"></script>

</body>
</html>