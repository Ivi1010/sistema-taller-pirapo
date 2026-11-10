
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
<title>Listado de ventas</title>   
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

        a.boton {
            display: inline-block;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .mensaje {
            background: #dcfce7;
            padding: 12px;
            margin-top: 15px;
            border-radius: 6px;
            color: #166534;
        }
    </style>
</head>
<body>

<div class="contenedor">

    <h2>Listado de ventas</h2>

    <?php if (session()->getFlashdata('mensaje')): ?>
        <div class="mensaje">
            <?= esc(session()->getFlashdata('mensaje')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="mensaje">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <a href="<?= base_url('inventario/ventas/crear') ?>" class="boton">
        + Registrar venta
    </a>

    <table>
        <thead>
            <tr>
                <th>N.º</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Cédula</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($ventas)): ?>
                <?php foreach ($ventas as $venta): ?>
                    <tr>
                        <td><?= esc($venta['id_venta']) ?></td>
                        <td><?= esc($venta['fecha_venta']) ?></td>
                        <td><?= esc($venta['nombre'] . ' ' . $venta['apellido']) ?></td>
                        <td><?= esc($venta['cedula']) ?></td>
                        <td>G. <?= number_format($venta['total'], 0, ',', '.') ?></td>
                        <td><?= esc($venta['estado_pago']) ?></td>
                        <td>
                            <a href="<?= base_url('inventario/ventas/ver/' . $venta['id_venta']) ?>"class="boton">Ver detalle</a>                       
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">Todavía no hay ventas registradas.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <br>
    <a href="<?= base_url('inventario') ?>">Volver</a>

</div>

</body>
</html>
