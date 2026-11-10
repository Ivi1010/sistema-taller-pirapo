
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= esc($titulo) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            padding: 30px;
            color: #333;
        }

        .contenedor {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 28px;
            border-radius: 12px;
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

        th { background: #f1f3f5; }

        .total {
            text-align: right;
            font-size: 22px;
            font-weight: bold;
            margin-top: 25px;
        }
    </style>
</head>
<body>

<div class="contenedor">

    <h2>Detalle de venta N.º <?= esc($venta['id_venta']) ?></h2>

    <p><strong>Fecha:</strong> <?= esc($venta['fecha_venta']) ?></p>

    <p><strong>Cliente:</strong>
        <?= esc($venta['nombre'] . ' ' . $venta['apellido']) ?>
    </p>

    <p><strong>Cédula:</strong> <?= esc($venta['cedula']) ?></p>

    <p><strong>Estado del pago:</strong> <?= esc($venta['estado_pago']) ?></p>

    <h3>Productos vendidos</h3>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Presentación</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($detalles as $detalle): ?>
                <tr>
                    <td><?= esc($detalle['nombre_producto']) ?></td>
                    <td><?= esc($detalle['nombre_presentacion'] ?? 'No especificada') ?></td>
                    <td><?= esc($detalle['cantidad']) ?></td>
                    <td>G. <?= number_format($detalle['precio'], 0, ',', '.') ?></td>
                    <td>
                        G. <?= number_format(
                            $detalle['cantidad'] * $detalle['precio'],
                            0,
                            ',',
                            '.'
                        ) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="total">
        Total: G. <?= number_format($venta['total'], 0, ',', '.') ?>
    </div>

    <br>
    <a href="<?= base_url('inventario/ventas') ?>">Volver a ventas</a>

</div>

</body>
</html>
