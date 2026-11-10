
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de gastos</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            padding: 30px;
            color: #333;
        }

        .contenedor {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 28px;
            border-radius: 12px;
        }

        .resumen {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin: 25px 0;
        }

        .tarjeta {
            flex: 1;
            min-width: 200px;
            padding: 20px;
            background: #f1f3f5;
            border-radius: 10px;
        }

        .tarjeta h3 {
            margin-top: 0;
            color: #555;
            font-size: 16px;
        }

        .tarjeta p {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 0;
        }

        .boton {
            display: inline-block;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }

        .mensaje {
            padding: 12px;
            background: #dcfce7;
            color: #166534;
            border-radius: 6px;
            margin: 15px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f1f3f5;
        }

        .sin-datos {
            text-align: center;
            padding: 20px;
        }

        .saldo {
            color: #166534;
            font-weight: bold;
        }

        .gastado {
            color: #b45309;
            font-weight: bold;
        }

        .subtitulo {
            margin-top: 35px;
        }
    </style>
</head>

<body>

<div class="contenedor">

    <h2>Gestión de gastos</h2>

    <p>Control de los gastos realizados con los aportes recibidos de la Municipalidad.</p>

    <?php if (session()->getFlashdata('mensaje')): ?>
        <div class="mensaje">
            <?= esc(session()->getFlashdata('mensaje')) ?>
        </div>
    <?php endif; ?>

    <a href="<?= base_url('finanzas/gastos/crear') ?>" class="boton">
        Registrar gasto
    </a>

    <div class="resumen">

        <div class="tarjeta">
            <h3>Total de aportes recibidos</h3>
            <p>G. <?= number_format((float) $totalAportes, 0, ',', '.') ?></p>
        </div>

        <div class="tarjeta">
            <h3>Total gastado</h3>
            <p>G. <?= number_format((float) $totalGastos, 0, ',', '.') ?></p>
        </div>

        <div class="tarjeta">
            <h3>Saldo disponible</h3>
            <p>G. <?= number_format((float) $saldoTotal, 0, ',', '.') ?></p>
        </div>

        <div class="tarjeta">
            <h3>Cantidad de gastos</h3>
            <p><?= esc((string) $cantidadGastos) ?></p>
        </div>

    </div>

    <h3>Control de aportes municipales</h3>

    <div style="overflow-x: auto;">

        <table>
            <thead>
                <tr>
                    <th>N.º de aporte</th>
                    <th>Fecha de recepción</th>
                    <th>Monto recibido</th>
                    <th>Total gastado</th>
                    <th>Saldo disponible</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($aportes)): ?>

                    <?php foreach ($aportes as $aporte): ?>
                        <tr>
                            <td><?= esc($aporte['id_aporte']) ?></td>

                            <td>
                                <?= date('d/m/Y', strtotime($aporte['fecha_aporte'])) ?>
                            </td>

                            <td>
                                G. <?= number_format((float) $aporte['monto'], 0, ',', '.') ?>
                            </td>

                            <td class="gastado">
                                G. <?= number_format((float) $aporte['total_gastado'], 0, ',', '.') ?>
                            </td>

                            <td class="saldo">
                                G. <?= number_format((float) $aporte['saldo_disponible'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="sin-datos">
                            No hay aportes municipales registrados.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

    <h3 class="subtitulo">Historial de gastos registrados</h3>

    <div style="overflow-x: auto;">

        <table>
            <thead>
                <tr>
                    <th>N.º de gasto</th>
                    <th>N.º de aporte</th>
                    <th>Fecha del gasto</th>
                    <th>Descripción</th>
                    <th>Monto</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($gastos)): ?>

                    <?php foreach ($gastos as $gasto): ?>
                        <tr>
                            <td><?= esc($gasto['id_gasto']) ?></td>

                            <td>
                                <?= esc($gasto['id_aporte']) ?>
                            </td>

                            <td>
                                <?= date('d/m/Y', strtotime($gasto['fecha_gasto'])) ?>
                            </td>

                            <td>
                                <?= esc($gasto['descripcion'] ?? 'Sin descripción') ?>
                            </td>

                            <td>
                                G. <?= number_format((float) $gasto['monto'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="sin-datos">
                            No hay gastos registrados.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
