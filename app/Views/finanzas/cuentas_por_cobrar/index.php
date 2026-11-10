<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cuentas por cobrar</title>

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
            margin: 25px 0;
            flex-wrap: wrap;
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

        .estado {
            font-weight: bold;
        }

        .boton {
            display: inline-block;
            padding: 8px 12px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
        }

        .sin-datos {
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

<div class="contenedor">

    <h2>Cuentas por cobrar</h2>

    <p>Consulta y control de las ventas pendientes de pago.</p>

    <div class="resumen">

        <div class="tarjeta">
            <h3>Total pendiente de cobro</h3>
            <p>
                G. <?= number_format($totalPendiente, 0, ',', '.') ?>
            </p>
        </div>

        <div class="tarjeta">
            <h3>Cuentas con saldo pendiente</h3>
            <p><?= esc((string) $cantidadPendientes) ?></p>
        </div>

    </div>

    <h3>Listado de cuentas</h3>

    <div style="overflow-x: auto;">

        <table>
            <thead>
                <tr>
                    <th>N.º Cuenta</th>
                    <th>Cliente</th>
                    <th>Cédula</th>
                    <th>Fecha de venta</th>
                    <th>Monto total</th>
                    <th>Saldo pendiente</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($cuentas)): ?>

                    <?php foreach ($cuentas as $cuenta): ?>

                        <tr>
                            <td>
                                <?= esc($cuenta['id_cuenta_cobrar']) ?>
                            </td>

                            <td>
                                <?= esc($cuenta['nombre'] . ' ' . $cuenta['apellido']) ?>
                            </td>

                            <td><?= esc($cuenta['cedula']) ?></td>

                            <td><?= esc($cuenta['fecha_venta']) ?></td>

                            <td>
                                G. <?= number_format($cuenta['monto_total'], 0, ',', '.') ?>
                            </td>

                            <td>
                                G. <?= number_format($cuenta['saldo_pendiente'], 0, ',', '.') ?>
                            </td>

                            <td class="estado">
                                <?= esc($cuenta['estado']) ?>
                            </td>

                            <td>
                                <a
                                    href="<?= base_url('finanzas/cuentas-por-cobrar/pagar/' . $cuenta['id_cuenta_cobrar']) ?>"
                                    class="boton">
                                    Registrar pago
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="sin-datos">
                            No hay cuentas por cobrar registradas.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
