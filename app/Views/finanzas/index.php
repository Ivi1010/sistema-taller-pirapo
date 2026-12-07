
<?php
    $formato = function ($monto) {
        return 'Gs. ' . number_format((float) $monto, 0, ',', '.');
    };
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel financiero | Taller de Confección</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <?= view('layouts/_barra_superior') ?>
    <?= view('layouts/_menu') ?>

<div class="contenedor pagina-finanzas">

    <!-- ENCABEZADO -->
    <div class="encabezado encabezado-finanzas">
        <div class="encabezado-finanzas-texto">
            <span class="subtitulo-finanzas">
                <i class="bi bi-wallet2"></i>
                ADMINISTRACIÓN ECONÓMICA
            </span>

            <h2>Panel financiero</h2>

            <p>
                Resumen y seguimiento de los movimientos económicos del taller.
            </p>
        </div>
<a href="<?= base_url('inicio') ?>" class="boton-cancelar-aporte">
    <i class="bi bi-arrow-left"></i>
    Volver al inicio
</a>
        <div class="icono-encabezado-finanzas">
            <i class="bi bi-graph-up-arrow"></i>
        </div>
    </div>

    <!-- SALDO PRINCIPAL -->
    <section class="saldo-principal-finanzas">

        <div class="saldo-principal-contenido">
            <div class="saldo-principal-etiqueta">
                <span class="saldo-principal-icono">
                    <i class="bi bi-wallet2"></i>
                </span>

                <span>SALDO ACTUAL DE CAJA</span>
            </div>

            <div class="saldo-principal-monto">
                <?= esc($formato($saldoCaja)) ?>
            </div>

            <p>
                Resultado de los ingresos recibidos menos los egresos registrados.
            </p>
        </div>

        <div class="saldo-principal-decoracion">
            <i class="bi bi-currency-exchange"></i>
        </div>

    </section>

    <!-- TARJETAS DE RESUMEN -->
    <section class="resumen-finanzas">

        <div class="tarjeta-finanzas tarjeta-ingresos">
            <div class="tarjeta-finanzas-superior">
                <span class="tarjeta-finanzas-icono">
                    <i class="bi bi-arrow-down-left-circle"></i>
                </span>
                <span class="tarjeta-finanzas-etiqueta">Ingresos</span>
            </div>

            <div class="tarjeta-finanzas-titulo">Total de ingresos</div>

            <div class="tarjeta-finanzas-monto">
                <?= esc($formato($totalIngresos)) ?>
            </div>

            <div class="tarjeta-finanzas-descripcion">
                Dinero recibido por el taller.
            </div>
        </div>

        <div class="tarjeta-finanzas tarjeta-egresos">
            <div class="tarjeta-finanzas-superior">
                <span class="tarjeta-finanzas-icono">
                    <i class="bi bi-arrow-up-right-circle"></i>
                </span>
                <span class="tarjeta-finanzas-etiqueta">Egresos</span>
            </div>

            <div class="tarjeta-finanzas-titulo">Total de egresos</div>

            <div class="tarjeta-finanzas-monto">
                <?= esc($formato($totalEgresos)) ?>
            </div>

            <div class="tarjeta-finanzas-descripcion">
                Pagos a proveedores y gastos.
            </div>
        </div>

        <div class="tarjeta-finanzas tarjeta-cobros">
            <div class="tarjeta-finanzas-superior">
                <span class="tarjeta-finanzas-icono">
                    <i class="bi bi-clock-history"></i>
                </span>
                <span class="tarjeta-finanzas-etiqueta">Pendiente</span>
            </div>

            <div class="tarjeta-finanzas-titulo">Cuentas por cobrar</div>

            <div class="tarjeta-finanzas-monto">
                <?= esc($formato($totalPorCobrar)) ?>
            </div>

            <div class="tarjeta-finanzas-descripcion">
                Dinero pendiente de cobro a clientes.
            </div>
        </div>

        <div class="tarjeta-finanzas tarjeta-proveedores">
            <div class="tarjeta-finanzas-superior">
                <span class="tarjeta-finanzas-icono">
                    <i class="bi bi-receipt"></i>
                </span>
                <span class="tarjeta-finanzas-etiqueta">Pendiente</span>
            </div>

            <div class="tarjeta-finanzas-titulo">Deudas con proveedores</div>

            <div class="tarjeta-finanzas-monto">
                <?= esc($formato($totalDeudasProveedores)) ?>
            </div>

            <div class="tarjeta-finanzas-descripcion">
                Saldo pendiente de pago por compras.
            </div>
        </div>

        <div class="tarjeta-finanzas tarjeta-aportes">
            <div class="tarjeta-finanzas-superior">
                <span class="tarjeta-finanzas-icono">
                    <i class="bi bi-bank"></i>
                </span>
                <span class="tarjeta-finanzas-etiqueta">Municipalidad</span>
            </div>

            <div class="tarjeta-finanzas-titulo">Aportes municipales</div>

            <div class="tarjeta-finanzas-monto">
                <?= esc($formato($totalAportes)) ?>
            </div>

            <div class="tarjeta-finanzas-descripcion">
                Total recibido de la Municipalidad.
            </div>
        </div>

        <div class="tarjeta-finanzas tarjeta-saldo-aportes">
            <div class="tarjeta-finanzas-superior">
                <span class="tarjeta-finanzas-icono">
                    <i class="bi bi-piggy-bank"></i>
                </span>
                <span class="tarjeta-finanzas-etiqueta">Disponible</span>
            </div>

            <div class="tarjeta-finanzas-titulo">Saldo de aportes</div>

            <div class="tarjeta-finanzas-monto">
                <?= esc($formato($saldoAportes)) ?>
            </div>

            <div class="tarjeta-finanzas-descripcion">
                Aportes recibidos menos gastos asociados.
            </div>
        </div>

    </section>

    <!-- GRÁFICOS -->
    <section class="seccion-finanzas">

        <div class="titulo-seccion-finanzas">
            <div>
                <span class="seccion-finanzas-etiqueta">ANÁLISIS FINANCIERO</span>
                <h3>Comportamiento económico</h3>
                <p>Visualización de los ingresos y egresos registrados.</p>
            </div>

            <span class="titulo-seccion-icono">
                <i class="bi bi-bar-chart-line"></i>
            </span>
        </div>

        <div class="graficos-finanzas">

            <div class="grafico-finanzas">
                <div class="grafico-finanzas-encabezado">
                    <div>
                        <h4>Distribución de ingresos</h4>
                        <p>Origen de los ingresos registrados.</p>
                    </div>
                    <i class="bi bi-pie-chart"></i>
                </div>

                <div class="contenedor-grafico-finanzas">
                    <canvas id="graficoIngresos"></canvas>
                </div>
            </div>

            <div class="grafico-finanzas">
                <div class="grafico-finanzas-encabezado">
                    <div>
                        <h4>Composición de egresos</h4>
                        <p>Distribución de pagos y gastos realizados.</p>
                    </div>
                    <i class="bi bi-bar-chart-pie"></i>
                </div>

                <div class="contenedor-grafico-finanzas">
                    <canvas id="graficoEgresos"></canvas>
                </div>
            </div>

            <div class="grafico-finanzas grafico-finanzas-completo">
                <div class="grafico-finanzas-encabezado">
                    <div>
                        <h4>Ingresos y egresos mensuales</h4>
                        <p>
                            Movimientos financieros correspondientes al año
                            <?= esc($anioActual) ?>.
                        </p>
                    </div>
                    <i class="bi bi-calendar3"></i>
                </div>

                <div class="contenedor-grafico-finanzas grafico-mensual-finanzas">
                    <canvas id="graficoMensual"></canvas>
                </div>
            </div>

        </div>
    </section>

    <!-- DETALLE DE MOVIMIENTOS -->
    <section class="seccion-finanzas">

        <div class="titulo-seccion-finanzas">
            <div>
                <span class="seccion-finanzas-etiqueta">MOVIMIENTOS</span>
                <h3>Detalle financiero</h3>
                <p>Desglose de los conceptos que conforman el movimiento económico.</p>
            </div>

            <span class="titulo-seccion-icono">
                <i class="bi bi-list-columns-reverse"></i>
            </span>
        </div>

        <div class="detalle-financiero-grid">

            <!-- INGRESOS -->
            <div class="detalle-financiero-card">

                <div class="detalle-financiero-encabezado">
                    <span class="detalle-financiero-icono ingreso">
                        <i class="bi bi-arrow-down-left"></i>
                    </span>

                    <div>
                        <h4>Detalle de ingresos</h4>
                        <p>Entradas de dinero registradas.</p>
                    </div>
                </div>

                <div class="fila-financiera">
                    <div class="fila-financiera-concepto">
                        <span class="fila-financiera-punto ingreso"></span>
                        <div>
                            <strong>Mensualidades</strong>
                            <small>Pagos registrados por las alumnas.</small>
                        </div>
                    </div>

                    <span class="fila-financiera-valor ingreso">
                        + <?= esc($formato($totalMensualidades)) ?>
                    </span>
                </div>

                <div class="fila-financiera">
                    <div class="fila-financiera-concepto">
                        <span class="fila-financiera-punto ingreso"></span>
                        <div>
                            <strong>Ventas de materiales</strong>
                            <small>Ventas pagadas directamente.</small>
                        </div>
                    </div>

                    <span class="fila-financiera-valor ingreso">
                        + <?= esc($formato($totalVentas)) ?>
                    </span>
                </div>

                <div class="fila-financiera">
                    <div class="fila-financiera-concepto">
                        <span class="fila-financiera-punto ingreso"></span>
                        <div>
                            <strong>Cobros de deudas</strong>
                            <small>Pagos recibidos de cuentas pendientes.</small>
                        </div>
                    </div>

                    <span class="fila-financiera-valor ingreso">
                        + <?= esc($formato($totalCobrosDeudas)) ?>
                    </span>
                </div>

                <div class="fila-financiera">
                    <div class="fila-financiera-concepto">
                        <span class="fila-financiera-punto ingreso"></span>
                        <div>
                            <strong>Aportes municipales</strong>
                            <small>Fondos recibidos de la Municipalidad.</small>
                        </div>
                    </div>

                    <span class="fila-financiera-valor ingreso">
                        + <?= esc($formato($totalAportes)) ?>
                    </span>
                </div>

            </div>

            <!-- EGRESOS -->
            <div class="detalle-financiero-card">

                <div class="detalle-financiero-encabezado">
                    <span class="detalle-financiero-icono egreso">
                        <i class="bi bi-arrow-up-right"></i>
                    </span>

                    <div>
                        <h4>Detalle de egresos</h4>
                        <p>Salidas de dinero registradas.</p>
                    </div>
                </div>

                <div class="fila-financiera">
                    <div class="fila-financiera-concepto">
                        <span class="fila-financiera-punto egreso"></span>
                        <div>
                            <strong>Pagos a proveedores</strong>
                            <small>Pagos realizados por las compras.</small>
                        </div>
                    </div>

                    <span class="fila-financiera-valor egreso">
                        − <?= esc($formato($totalPagosCompras)) ?>
                    </span>
                </div>

                <div class="fila-financiera">
                    <div class="fila-financiera-concepto">
                        <span class="fila-financiera-punto egreso"></span>
                        <div>
                            <strong>Gastos del taller</strong>
                            <small>Gastos documentados con cargo a los aportes.</small>
                        </div>
                    </div>

                    <span class="fila-financiera-valor egreso">
                        − <?= esc($formato($totalGastos)) ?>
                    </span>
                </div>

            </div>

        </div>
    </section>

    <!-- ACCESOS A LOS MÓDULOS -->
    <section class="seccion-finanzas">

        <div class="titulo-seccion-finanzas">
            <div>
                <span class="seccion-finanzas-etiqueta">ACCESOS DIRECTOS</span>
                <h3>Gestión financiera</h3>
                <p>Seleccioná el módulo que deseas consultar o administrar.</p>
            </div>

            <span class="titulo-seccion-icono">
                <i class="bi bi-grid"></i>
            </span>
        </div>

        <div class="accesos-financieros">

            <a href="<?= base_url('finanzas/cuentas-por-cobrar') ?>" class="acceso-financiero">
                <span class="acceso-financiero-icono">
                    <i class="bi bi-clipboard2-check"></i>
                </span>

                <span class="acceso-financiero-texto">
                    <strong>Cuentas por cobrar</strong>
                    <small>Consultar saldos pendientes de clientes.</small>
                </span>

                <i class="bi bi-arrow-up-right acceso-financiero-flecha"></i>
            </a>

            <a href="<?= base_url('finanzas/aportes') ?>" class="acceso-financiero">
                <span class="acceso-financiero-icono">
                    <i class="bi bi-bank"></i>
                </span>

                <span class="acceso-financiero-texto">
                    <strong>Aportes municipales</strong>
                    <small>Registrar y consultar aportes recibidos.</small>
                </span>

                <i class="bi bi-arrow-up-right acceso-financiero-flecha"></i>
            </a>

            <a href="<?= base_url('finanzas/gastos') ?>" class="acceso-financiero">
                <span class="acceso-financiero-icono">
                    <i class="bi bi-receipt-cutoff"></i>
                </span>

                <span class="acceso-financiero-texto">
                    <strong>Registro de gastos</strong>
                    <small>Consultar y registrar gastos del taller.</small>
                </span>

                <i class="bi bi-arrow-up-right acceso-financiero-flecha"></i>
            </a>

<a href="<?= base_url('compras') ?>" class="acceso-financiero">    
                <span class="acceso-financiero-icono">
                    <i class="bi bi-cart3"></i>
                </span>

                <span class="acceso-financiero-texto">
                    <strong>Compras y pagos</strong>
                    <small>Consultar compras y pagos a proveedores.</small>
                </span>

                <i class="bi bi-arrow-up-right acceso-financiero-flecha"></i>
            </a>

        </div>
    </section>

    <!-- NOTA -->
    <div class="nota-finanzas">
        <i class="bi bi-info-circle"></i>

        <p>
            Los importes corresponden a los movimientos registrados en el sistema.
            Los saldos pendientes de cobro y pago se presentan por separado del saldo de caja.
        </p>
    </div>

</div>

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Datos obtenidos desde FinanzasController.
    const datosIngresos = <?= json_encode(
        $datosIngresos,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    const datosEgresos = <?= json_encode(
        $datosEgresos,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    const datosMensuales = <?= json_encode(
        $datosMensuales,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    Chart.defaults.font.family = "'DM Sans', sans-serif";
    Chart.defaults.color = '#887782';

    const formatoMoneda = function(valor) {
        return 'Gs. ' + new Intl.NumberFormat('es-PY').format(valor || 0);
    };

    // GRÁFICO DE INGRESOS
    new Chart(document.getElementById('graficoIngresos'), {
        type: 'doughnut',

        data: {
            labels: Object.keys(datosIngresos),

            datasets: [{
                data: Object.values(datosIngresos),

                backgroundColor: [
                    '#81465F',
                    '#B76E8C',
                    '#D59BAF',
                    '#E8C7D2'
                ],

                borderWidth: 3,
                borderColor: '#FFFFFF',
                hoverOffset: 7
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            cutout: '68%',

            plugins: {
                legend: {
                    position: 'bottom',

                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 18
                    }
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + formatoMoneda(context.raw);
                        }
                    }
                }
            }
        }
    });

    // GRÁFICO DE EGRESOS
    new Chart(document.getElementById('graficoEgresos'), {
        type: 'doughnut',

        data: {
            labels: Object.keys(datosEgresos),

            datasets: [{
                data: Object.values(datosEgresos),

                backgroundColor: [
                    '#81465F',
                    '#D59BAF'
                ],

                borderWidth: 3,
                borderColor: '#FFFFFF',
                hoverOffset: 7
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            cutout: '68%',

            plugins: {
                legend: {
                    position: 'bottom',

                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 18
                    }
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + formatoMoneda(context.raw);
                        }
                    }
                }
            }
        }
    });

    // GRÁFICO MENSUAL
    new Chart(document.getElementById('graficoMensual'), {
        type: 'bar',

        data: {
            labels: datosMensuales.meses,

            datasets: [
                {
                    label: 'Ingresos',
                    data: datosMensuales.ingresos,
                    backgroundColor: '#81465F',
                    borderRadius: 6,
                    maxBarThickness: 35
                },

                {
                    label: 'Egresos',
                    data: datosMensuales.egresos,
                    backgroundColor: '#D9A5B8',
                    borderRadius: 6,
                    maxBarThickness: 35
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            plugins: {
                legend: {
                    position: 'bottom',

                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 18
                    }
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + formatoMoneda(context.raw);
                        }
                    }
                }
            },

            scales: {
                x: {
                    grid: {
                        display: false
                    },

                    border: {
                        display: false
                    }
                },

                y: {
                    beginAtZero: true,

                    border: {
                        display: false
                    },

                    grid: {
                        color: '#F0E8EC'
                    },

                    ticks: {
                        callback: function(valor) {
                            return formatoMoneda(valor);
                        }
                    }
                }
            }
        }
    });
</script>

</body>
</html>