<?php
$totalMensualidades     = (float) ($totalMensualidades ?? 0);
$totalVentas            = (float) ($totalVentas ?? 0);
$totalCobrosDeudas      = (float) ($totalCobrosDeudas ?? 0);
$totalAportes           = (float) ($totalAportes ?? 0);
$totalPagosCompras      = (float) ($totalPagosCompras ?? 0);
$totalGastos            = (float) ($totalGastos ?? 0);
$totalIngresos          = (float) ($totalIngresos ?? 0);
$totalEgresos           = (float) ($totalEgresos ?? 0);
$saldoCaja              = (float) ($saldoCaja ?? 0);
$totalPorCobrar         = (float) ($totalPorCobrar ?? 0);
$totalDeudasProveedores = (float) ($totalDeudasProveedores ?? 0);
$saldoAportes           = (float) ($saldoAportes ?? 0);
$anioActual             = (int) ($anioActual ?? date('Y'));
$datosMensuales         = $datosMensuales ?? ['meses' => [], 'ingresos' => [], 'egresos' => []];
$datosIngresos          = $datosIngresos ?? [];

$configGraficos = [
    'flujo' => [
        'etiquetas' => $datosMensuales['meses'] ?? [],
        'ingresos'  => $datosMensuales['ingresos'] ?? [],
        'egresos'   => $datosMensuales['egresos'] ?? [],
    ],
    'composicion' => [
        'etiquetas' => array_keys($datosIngresos),
        'valores'   => array_values($datosIngresos),
    ],
];
?>
<?= view('layouts/_head', ['titulo' => 'Finanzas']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Finanzas y Reportes</span>
            <h1>Resumen financiero</h1>
            <p>Balance consolidado de ingresos, egresos, aportes municipales y cuentas pendientes del taller.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('finanzas/aportes') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-building-check"></i> Aportes
            </a>
            <a href="<?= base_url('finanzas/gastos') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-receipt"></i> Gastos
            </a>
            <a href="<?= base_url('finanzas/cuentas-por-cobrar') ?>" class="btn-taller btn-taller-primario">
                <i class="bi bi-cash-coin"></i> Cuentas por cobrar
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <section class="hero-saldo-caja">
        <div>
            <span class="hero-etiqueta">Saldo general de caja disponible</span>
            <strong class="hero-monto"><?= esc(formatear_gs($saldoCaja)) ?></strong>
            <p class="mb-0">Resultado acumulado de ingresos cobrados menos egresos efectivamente pagados.</p>
        </div>
        <div class="hero-saldo-metas">
            <div>
                <small>Ingresos totales</small>
                <strong><?= esc(formatear_gs($totalIngresos)) ?></strong>
            </div>
            <div>
                <small>Egresos totales</small>
                <strong><?= esc(formatear_gs($totalEgresos)) ?></strong>
            </div>
        </div>
    </section>

    <div class="grid-kpi">
        <article class="tarjeta-kpi kpi-exito">
            <span class="kpi-etiqueta">Saldo disponible de aportes</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($saldoAportes)) ?></strong>
        </article>
        <article class="tarjeta-kpi kpi-advertencia">
            <span class="kpi-etiqueta">Cuentas por cobrar</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($totalPorCobrar)) ?></strong>
        </article>
        <article class="tarjeta-kpi kpi-error">
            <span class="kpi-etiqueta">Deudas con proveedores</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($totalDeudasProveedores)) ?></strong>
        </article>
    </div>

    <div class="grid-graficos">
        <section class="tarjeta-sistema tarjeta-grafico grafico-ancho">
            <div class="tarjeta-cabecera">
                <div class="tarjeta-icono"><i class="bi bi-bar-chart"></i></div>
                <div>
                    <h2>Flujo mensual <?= esc($anioActual) ?></h2>
                    <p>Comparativa mensual de ingresos y egresos del ejercicio actual.</p>
                </div>
            </div>
            <div class="area-grafico area-grafico-alto">
                <canvas id="graficoFlujoMensual"></canvas>
            </div>
        </section>

        <section class="tarjeta-sistema tarjeta-grafico">
            <div class="tarjeta-cabecera">
                <div class="tarjeta-icono"><i class="bi bi-pie-chart"></i></div>
                <div>
                    <h2>Origen de ingresos</h2>
                    <p>Distribución acumulada por concepto.</p>
                </div>
            </div>
            <div class="area-grafico">
                <canvas id="graficoComposicion"></canvas>
            </div>
        </section>
    </div>

    <div class="grid-dos-columnas">
        <section class="tarjeta-sistema">
            <div class="tarjeta-cabecera">
                <div class="tarjeta-icono"><i class="bi bi-arrow-down-left-circle"></i></div>
                <div>
                    <h2>Detalle de ingresos</h2>
                    <p>Recursos ingresados al taller.</p>
                </div>
            </div>

            <div class="lista-conceptos">
                <div class="fila-concepto">
                    <span>Mensualidades de alumnas</span>
                    <strong class="valor-ingreso"><?= esc(formatear_gs($totalMensualidades)) ?></strong>
                </div>
                <div class="fila-concepto">
                    <span>Ventas directas (contado)</span>
                    <strong class="valor-ingreso"><?= esc(formatear_gs($totalVentas)) ?></strong>
                </div>
                <div class="fila-concepto">
                    <span>Cobros de cuentas a crédito</span>
                    <strong class="valor-ingreso"><?= esc(formatear_gs($totalCobrosDeudas)) ?></strong>
                </div>
                <div class="fila-concepto">
                    <span>Aportes municipales recibidos</span>
                    <strong class="valor-ingreso"><?= esc(formatear_gs($totalAportes)) ?></strong>
                </div>
                <div class="fila-concepto fila-concepto-total">
                    <span>Total ingresos</span>
                    <strong class="valor-ingreso"><?= esc(formatear_gs($totalIngresos)) ?></strong>
                </div>
            </div>
        </section>

        <section class="tarjeta-sistema">
            <div class="tarjeta-cabecera">
                <div class="tarjeta-icono"><i class="bi bi-arrow-up-right-circle"></i></div>
                <div>
                    <h2>Detalle de egresos</h2>
                    <p>Salidas de dinero registradas.</p>
                </div>
            </div>

            <div class="lista-conceptos">
                <div class="fila-concepto">
                    <span>Pagos realizados a proveedores</span>
                    <strong class="valor-egreso"><?= esc(formatear_gs($totalPagosCompras)) ?></strong>
                </div>
                <div class="fila-concepto">
                    <span>Gastos operativos con aportes</span>
                    <strong class="valor-egreso"><?= esc(formatear_gs($totalGastos)) ?></strong>
                </div>
                <div class="fila-concepto fila-concepto-total">
                    <span>Total egresos</span>
                    <strong class="valor-egreso"><?= esc(formatear_gs($totalEgresos)) ?></strong>
                </div>
            </div>
        </section>
    </div>

    <div class="grid-accesos-finanzas">
        <a href="<?= base_url('finanzas/aportes/crear') ?>" class="acceso-financiero">
            <i class="bi bi-plus-circle"></i>
            <div>
                <strong>Registrar aporte municipal</strong>
                <small>Ingresar fondos municipales asignados al taller.</small>
            </div>
        </a>
        <a href="<?= base_url('finanzas/gastos/crear') ?>" class="acceso-financiero">
            <i class="bi bi-receipt-cutoff"></i>
            <div>
                <strong>Registrar gasto</strong>
                <small>Imputar gastos operativos contra un aporte con saldo.</small>
            </div>
        </a>
        <a href="<?= base_url('finanzas/cuentas-por-cobrar') ?>" class="acceso-financiero">
            <i class="bi bi-cash-stack"></i>
            <div>
                <strong>Gestionar cobranzas</strong>
                <small>Registrar pagos de ventas realizadas a crédito.</small>
            </div>
        </a>
    </div>

    <script type="application/json" id="datos-graficos"><?= json_encode($configGraficos, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?></script>

<?= view('layouts/_pie', ['conGraficos' => true, 'extraJs' => ['assets/js/graficos.js']]) ?>
