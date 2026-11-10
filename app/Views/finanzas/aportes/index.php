
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Aportes municipales</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            padding: 30px;
            color: #333;
        }

        .contenedor {
            max-width: 1100px;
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
            min-width: 220px;
            padding: 20px;
            background: #f1f3f5;
            border-radius: 10px;
        }

        .tarjeta h3 {
            margin-top: 0;
            color: #555;
        }

        .tarjeta p {
            font-size: 24px;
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
    </style>
</head>

<body>

<div class="contenedor">

    <h2>Aportes municipales</h2>

    <p>Consulta y registro de los aportes económicos recibidos por el taller.</p>

    <?php if (session()->getFlashdata('mensaje')): ?>
        <div class="mensaje">
            <?= esc(session()->getFlashdata('mensaje')) ?>
        </div>
    <?php endif; ?>

    <a href="<?= base_url('finanzas/aportes/crear') ?>" class="boton">
        Registrar aporte
    </a>

    <div class="resumen">

        <div class="tarjeta">
            <h3>Total de aportes registrados</h3>
            <p>G. <?= number_format((float) $totalAportes, 0, ',', '.') ?></p>
        </div>

        <div class="tarjeta">
            <h3>Cantidad de aportes</h3>
            <p><?= esc((string) $cantidadAportes) ?></p>
        </div>

    </div>

    <h3>Historial de aportes</h3>

    <div style="overflow-x: auto;">

        <table>
            <thead>
                <tr>
                    <th>N.º</th>
                    <th>Fecha</th>
                    <th>Monto</th>
                    <th>Descripción</th>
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

                            <td>
                                <?= esc($aporte['descripcion'] ?? 'Sin descripción') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="sin-datos">
                            No hay aportes municipales registrados.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
