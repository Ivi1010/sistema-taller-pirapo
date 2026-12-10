<?php
$ventas       = $ventas ?? [];
$totalVentas  = 0.0;
$totalCredito = 0.0;

foreach ($ventas as $v) {
    $totalVentas += (float) ($v['total'] ?? 0);
    if (($v['estado_pago'] ?? '') !== 'Pagado') {
        $totalCredito += (float) ($v['saldo_pendiente'] ?? $v['total'] ?? 0);
    }
}
?>
<?= view('layouts/_head', ['titulo' => $titulo ?? 'Ventas', 'extraCss' => ['assets/css/transacciones.css']]) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Inventario y Comercio</span>
            <h1>Ventas de insumos</h1>
            <p>Historial de ventas realizadas al contado o a crédito con descuento automático de inventario.</p>
        </div>

        <div class="acciones-encabezado">
            <?php $esAdmin = ((session()->get('rol') ?? '') === 'Administrador'); ?>
            <a href="<?= base_url($esAdmin ? 'inventario' : 'finanzas/cuentas-por-cobrar') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> <?= $esAdmin ? 'Inventario' : 'Cuentas por cobrar' ?>
            </a>
            <a href="<?= base_url('ventas/crear') ?>" class="btn-taller btn-taller-primario">
                <i class="bi bi-plus-circle"></i> Registrar venta
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <div class="grid-kpi">
        <article class="tarjeta-kpi kpi-bordo">
            <span class="kpi-etiqueta">Cantidad de ventas</span>
            <strong class="kpi-valor"><?= count($ventas) ?></strong>
        </article>
        <article class="tarjeta-kpi kpi-exito">
            <span class="kpi-etiqueta">Total vendido</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($totalVentas)) ?></strong>
        </article>
        <article class="tarjeta-kpi <?= $totalCredito > 0 ? 'kpi-advertencia' : 'kpi-exito' ?>">
            <span class="kpi-etiqueta">Saldo pendiente de cobro</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($totalCredito)) ?></strong>
        </article>
    </div>

    <section class="tarjeta-sistema" data-lista>
        <div class="barra-filtros">
            <div class="buscador-caja">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" data-buscar placeholder="Buscar venta por número, cliente, documento o fecha..." aria-label="Buscar venta">
            </div>

            <div class="grupo-pildoras" role="group" aria-label="Filtrar por estado">
                <button type="button" class="pildora-filtro activa" data-filtro="">Todas</button>
                <button type="button" class="pildora-filtro" data-filtro="Pagado">Pagadas</button>
                <button type="button" class="pildora-filtro" data-filtro="Parcial">Parciales</button>
                <button type="button" class="pildora-filtro" data-filtro="Pendiente">Pendientes</button>
            </div>

            <span class="badge-conteo" data-contador></span>
        </div>

        <?php if (!empty($ventas)): ?>
            <div class="tabla-contenedor">
                <table class="tabla-sistema">
                    <thead>
                        <tr>
                            <th>Venta</th>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th class="num">Total</th>
                            <th>Estado de cobro</th>
                            <th class="centro">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ventas as $v): ?>
                            <?php
                            $estado   = (string) ($v['estado_pago'] ?? 'Pendiente');
                            $clsBadge = $estado === 'Pagado' ? 'estado-ok' : ($estado === 'Parcial' ? 'estado-alerta' : 'estado-error');
                            $cliente  = trim((string) ($v['nombre_cliente'] ?? trim(($v['nombre'] ?? '') . ' ' . ($v['apellido'] ?? ''))));
                            $doc      = ($v['tipo_persona'] ?? 'Fisica') === 'Juridica' ? ($v['ruc'] ?? '') : ($v['cedula'] ?? '');
                            $fechaFmt = !empty($v['fecha_venta']) ? date('d/m/Y', strtotime($v['fecha_venta'])) : '—';
                            $busq     = mb_strtolower('#' . $v['id_venta'] . ' ' . $cliente . ' ' . $doc . ' ' . $fechaFmt . ' ' . $estado, 'UTF-8');
                            ?>
                            <tr data-estado="<?= esc($estado) ?>" data-texto="<?= esc($busq) ?>">
                                <td class="id-registro">#<?= esc($v['id_venta']) ?></td>
                                <td><?= esc($fechaFmt) ?></td>
                                <td>
                                    <strong><?= esc($cliente !== '' ? $cliente : 'Cliente') ?></strong>
                                    <?php if ($doc !== ''): ?>
                                        <small class="d-block texto-suave"><?= esc($doc) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="num"><strong><?= esc(formatear_gs($v['total'] ?? 0)) ?></strong></td>
                                <td>
                                    <span class="estado-badge <?= $clsBadge ?>"><?= esc($estado) ?></span>
                                </td>
                                <td>
                                    <div class="acciones-fila centro">
                                        <a href="<?= base_url('ventas/ver/' . $v['id_venta']) ?>"
                                           class="btn-taller btn-taller-suave btn-taller-sm">
                                            <i class="bi bi-eye"></i> Detalle
                                        </a>
                                        <?php if (!empty($v['id_cuenta_cobrar']) && $estado !== 'Pagado'): ?>
                                            <a href="<?= base_url('finanzas/cuentas-por-cobrar/pagar/' . $v['id_cuenta_cobrar']) ?>"
                                               class="btn-taller btn-taller-primario btn-taller-sm">
                                                <i class="bi bi-cash"></i> Cobrar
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
                <p>No se encontraron ventas con ese filtro.</p>
            </div>
        <?php else: ?>
            <div class="estado-vacio">
                <i class="bi bi-receipt-cutoff"></i>
                <p>Todavía no hay ventas registradas.</p>
                <a href="<?= base_url('ventas/crear') ?>" class="btn-taller btn-taller-primario">
                    <i class="bi bi-plus-circle"></i> Registrar primera venta
                </a>
            </div>
        <?php endif; ?>
    </section>

<?= view('layouts/_pie', ['extraJs' => ['assets/js/transacciones.js']]) ?>
