
<?php
    $formato = function ($monto) {
        return 'G. ' . number_format((float) $monto, 0, ',', '.');
    };
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finanzas | Taller de Confección</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        
/* GRÁFICOS FINANCIEROS */

.graficos {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    margin-top: 20px;
}

.grafico {
    background: white;
    border: 1px solid #e9ebf1;
    border-radius: 12px;
    padding: 22px;
    min-width: 0;
}

.grafico-completo {
    grid-column: span 2;
}

.grafico h3 {
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 5px;
}

.grafico p {
    color: #929bad;
    font-size: 12px;
    margin-bottom: 18px;
}

.contenedor-grafico {
    position: relative;
    width: 100%;
    height: 280px;
}

@media (max-width: 850px) {
    .graficos {
        grid-template-columns: 1fr;
    }

    .grafico-completo {
        grid-column: span 1;
    }
}

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f6fa;
            font-family: Arial, sans-serif;
            color: #273043;
        }

        .contenedor {
            max-width: 1250px;
            margin: 0 auto;
            padding: 30px 24px;
        }

        .encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .encabezado h2 {
            font-size: 27px;
            font-weight: 700;
            margin: 0 0 6px;
        }

        .encabezado p {
            color: #788195;
            margin: 0;
            font-size: 14px;
        }

        .subtitulo {
            font-size: 17px;
            font-weight: 700;
            margin: 28px 0 15px;
        }

        .tarjetas {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 17px;
        }

        .tarjeta {
            background: white;
            border-radius: 12px;
            padding: 21px;
            border: 1px solid #e9ebf1;
            box-shadow: 0 3px 12px rgba(30, 40, 70, 0.04);
        }

        .tarjeta-principal {
            grid-column: span 3;
            background: #263b66;
            color: white;
            padding: 25px;
        }

        .tarjeta-principal .etiqueta,
        .tarjeta-principal .descripcion {
            color: #d4dced;
        }

        .etiqueta {
            color: #788195;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .monto {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .tarjeta-principal .monto {
            font-size: 34px;
        }

        .descripcion {
            color: #929bad;
            font-size: 12px;
        }

        .icono {
            width: 39px;
            height: 39px;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 19px;
            margin-bottom: 16px;
        }

        .verde {
            background: #e7f7ef;
            color: #15965b;
        }

        .rojo {
            background: #ffeded;
            color: #d94c4c;
        }

        .azul {
            background: #eaf0ff;
            color: #4266c5;
        }

        .naranja {
            background: #fff2e4;
            color: #dc8628;
        }

        .violeta {
            background: #f1ebff;
            color: #8055c7;
        }

        .amarillo {
            background: #fff8df;
            color: #b58b17;
        }

        .seccion {
            background: white;
            border: 1px solid #e9ebf1;
            border-radius: 12px;
            padding: 22px;
            margin-top: 20px;
        }

        .seccion h3 {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .fila-movimiento {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #edf0f4;
        }

        .fila-movimiento:last-child {
            border-bottom: none;
        }

        .nombre-movimiento {
            font-size: 14px;
            font-weight: 600;
        }

        .detalle-movimiento {
            font-size: 12px;
            color: #929bad;
            margin-top: 4px;
        }

        .valor {
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
        }

        .valor-ingreso {
            color: #15965b;
        }

        .valor-egreso {
            color: #d94c4c;
        }

        .accesos {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 13px;
        }

        .acceso {
            text-decoration: none;
            color: #273043;
            background: #f8f9fc;
            border: 1px solid #edf0f4;
            border-radius: 10px;
            padding: 16px;
            transition: 0.2s;
        }

        .acceso:hover {
            background: #eef2fb;
            border-color: #cbd5ed;
            transform: translateY(-2px);
            color: #263b66;
        }

        .acceso strong {
            display: block;
            font-size: 13px;
            margin-top: 9px;
        }

        .acceso span {
            font-size: 22px;
        }

        .nota {
            margin-top: 18px;
            font-size: 12px;
            color: #929bad;
        }

        @media (max-width: 850px) {
            .tarjetas {
                grid-template-columns: repeat(2, 1fr);
            }

            .tarjeta-principal {
                grid-column: span 2;
            }

            .accesos {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            .contenedor {
                padding: 20px 14px;
            }

            .tarjetas {
                grid-template-columns: 1fr;
            }

            .tarjeta-principal {
                grid-column: span 1;
            }

            .accesos {
                grid-template-columns: 1fr 1fr;
            }

            .monto {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<div class="contenedor">

    <div class="encabezado">
        <div>
            <h2>Panel financiero</h2>
            <p>Resumen de los movimientos económicos del taller.</p>
        </div>
    </div>

    <!-- RESUMEN PRINCIPAL -->
    <div class="tarjetas">

        <div class="tarjeta tarjeta-principal">
            <div class="etiqueta">Saldo de caja</div>

            <div class="monto">
                <?= esc($formato($saldoCaja)) ?>
            </div>

            <div class="descripcion">
                Resultado de los ingresos recibidos menos los egresos registrados.
            </div>
        </div>

        <div class="tarjeta">
            <div class="icono verde">↗</div>
            <div class="etiqueta">Total de ingresos</div>
            <div class="monto"><?= esc($formato($totalIngresos)) ?></div>
            <div class="descripcion">Dinero recibido por el taller.</div>
        </div>

        <div class="tarjeta">
            <div class="icono rojo">↙</div>
            <div class="etiqueta">Total de egresos</div>
            <div class="monto"><?= esc($formato($totalEgresos)) ?></div>
            <div class="descripcion">Pagos a proveedores y gastos.</div>
        </div>

        <div class="tarjeta">
            <div class="icono azul">◷</div>
            <div class="etiqueta">Cuentas por cobrar</div>
            <div class="monto"><?= esc($formato($totalPorCobrar)) ?></div>
            <div class="descripcion">Dinero pendiente de cobro a clientes.</div>
        </div>

        <div class="tarjeta">
            <div class="icono naranja">▤</div>
            <div class="etiqueta">Deudas con proveedores</div>
            <div class="monto"><?= esc($formato($totalDeudasProveedores)) ?></div>
            <div class="descripcion">Saldo pendiente de pago por compras.</div>
        </div>

        <div class="tarjeta">
            <div class="icono violeta">▣</div>
            <div class="etiqueta">Aportes municipales</div>
            <div class="monto"><?= esc($formato($totalAportes)) ?></div>
            <div class="descripcion">Total recibido de la Municipalidad.</div>
        </div>

        <div class="tarjeta">
            <div class="icono amarillo">◈</div>
            <div class="etiqueta">Saldo de aportes</div>
            <div class="monto"><?= esc($formato($saldoAportes)) ?></div>
            <div class="descripcion">Aportes recibidos menos gastos asociados.</div>
        </div>

    </div>

<!-- GRÁFICOS FINANCIEROS -->
<div class="graficos">

    <div class="grafico">
        <h3>Distribución de ingresos</h3>
        <p>Origen de los ingresos registrados.</p>

        <div class="contenedor-grafico">
            <canvas id="graficoIngresos"></canvas>
        </div>
    </div>

    <div class="grafico">
        <h3>Composición de egresos</h3>
        <p>Distribución de los pagos y gastos realizados.</p>

        <div class="contenedor-grafico">
            <canvas id="graficoEgresos"></canvas>
        </div>
    </div>

    <div class="grafico grafico-completo">
        <h3>Ingresos y egresos mensuales</h3>
        <p>Movimientos financieros correspondientes al año <?= esc($anioActual) ?>.</p>

        <div class="contenedor-grafico">
            <canvas id="graficoMensual"></canvas>
        </div>
    </div>

</div>

    <!-- DESGLOSE DE MOVIMIENTOS -->
    <div class="seccion">
        <h3>Detalle de ingresos</h3>

        <div class="fila-movimiento">
            <div>
                <div class="nombre-movimiento">Mensualidades</div>
                <div class="detalle-movimiento">Pagos registrados por las alumnas.</div>
            </div>
            <div class="valor valor-ingreso">
                + <?= esc($formato($totalMensualidades)) ?>
            </div>
        </div>

        <div class="fila-movimiento">
            <div>
                <div class="nombre-movimiento">Ventas de materiales</div>
                <div class="detalle-movimiento">Ventas pagadas directamente.</div>
            </div>
            <div class="valor valor-ingreso">
                + <?= esc($formato($totalVentas)) ?>
            </div>
        </div>

        <div class="fila-movimiento">
            <div>
                <div class="nombre-movimiento">Cobros de deudas</div>
                <div class="detalle-movimiento">Pagos recibidos de cuentas pendientes.</div>
            </div>
            <div class="valor valor-ingreso">
                + <?= esc($formato($totalCobrosDeudas)) ?>
            </div>
        </div>

        <div class="fila-movimiento">
            <div>
                <div class="nombre-movimiento">Aportes municipales</div>
                <div class="detalle-movimiento">Fondos recibidos de la Municipalidad.</div>
            </div>
            <div class="valor valor-ingreso">
                + <?= esc($formato($totalAportes)) ?>
            </div>
        </div>
    </div>

    <div class="seccion">
        <h3>Detalle de egresos</h3>

        <div class="fila-movimiento">
            <div>
                <div class="nombre-movimiento">Pagos a proveedores</div>
                <div class="detalle-movimiento">Pagos realizados por las compras.</div>
            </div>
            <div class="valor valor-egreso">
                − <?= esc($formato($totalPagosCompras)) ?>
            </div>
        </div>

        <div class="fila-movimiento">
            <div>
                <div class="nombre-movimiento">Gastos del taller</div>
                <div class="detalle-movimiento">Gastos documentados con cargo a los aportes.</div>
            </div>
            <div class="valor valor-egreso">
                − <?= esc($formato($totalGastos)) ?>
            </div>
        </div>
    </div>

    <!-- ACCESOS A LOS MÓDULOS -->
    <div class="seccion">
        <h3>Gestión financiera</h3>

        <div class="accesos">

            <a href="<?= base_url('finanzas/cuentas-por-cobrar') ?>" class="acceso">
                <span>📋</span>
                <strong>Cuentas por cobrar</strong>
            </a>

            <a href="<?= base_url('finanzas/aportes') ?>" class="acceso">
                <span>🏛️</span>
                <strong>Aportes municipales</strong>
            </a>

            <a href="<?= base_url('finanzas/gastos') ?>" class="acceso">
                <span>💰</span>
                <strong>Registro de gastos</strong>
            </a>

            <a href="<?= base_url('inventario/compras') ?>" class="acceso">
                <span>🛒</span>
                <strong>Compras y pagos</strong>
            </a>

        </div>
    </div>

    <p class="nota">
        Los importes corresponden a los movimientos registrados en el sistema.
        Los saldos pendientes de cobro y pago se presentan por separado del saldo de caja.
    </p>

</div>

<!-- Chart.js -->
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

    // Configuración general.
    Chart.defaults.font.family = 'Arial, sans-serif';
    Chart.defaults.color = '#788195';

    // 1. Gráfico de distribución de ingresos.
    new Chart(document.getElementById('graficoIngresos'), {
        type: 'doughnut',

        data: {
            labels: Object.keys(datosIngresos),

            datasets: [{
                data: Object.values(datosIngresos),

                backgroundColor: [
                    '#8D4965',
                    '#C47B98',
                    '#D9A5B8',
                    '#E8C6D2'
                ],

                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom'
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const valor = context.raw || 0;

                            return context.label + ': G. ' +
                                new Intl.NumberFormat('es-PY').format(valor);
                        }
                    }
                }
            }
        }
    });

    // 2. Gráfico de composición de egresos.
    new Chart(document.getElementById('graficoEgresos'), {
        type: 'doughnut',

        data: {
            labels: Object.keys(datosEgresos),

            datasets: [{
                data: Object.values(datosEgresos),

                backgroundColor: [
                    '#8D4965',
                    '#D9A5B8'
                ],

                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom'
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const valor = context.raw || 0;

                            return context.label + ': G. ' +
                                new Intl.NumberFormat('es-PY').format(valor);
                        }
                    }
                }
            }
        }
    });

    // 3. Gráfico de ingresos y egresos mensuales.
    new Chart(document.getElementById('graficoMensual'), {
        type: 'bar',

        data: {
            labels: datosMensuales.meses,

            datasets: [
                {
                    label: 'Ingresos',

                    data: datosMensuales.ingresos,

                    backgroundColor: '#8D4965',
                    borderRadius: 5
                },

                {
                    label: 'Egresos',

                    data: datosMensuales.egresos,

                    backgroundColor: '#D9A5B8',
                    borderRadius: 5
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
                    position: 'bottom'
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': G. ' +
                                new Intl.NumberFormat('es-PY').format(context.raw);
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        callback: function(valor) {
                            return 'G. ' +
                                new Intl.NumberFormat('es-PY').format(valor);
                        }
                    }
                }
            }
        }
    });
</script>
</body>
</html>

</body>
</html>
