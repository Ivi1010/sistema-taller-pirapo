<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title><?= esc($titulo) ?></title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #333;
        }

        .contenedor {
            max-width: 1100px;
            margin: auto;
        }

        .encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        h1 {
            margin: 0;
        }

        .boton {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .boton-principal {
            background: #2563eb;
            color: white;
        }

        .boton-volver {
            background: #6c757d;
            color: white;
        }

        .mensaje {
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .mensaje-exito {
            background: #dcfce7;
            color: #166534;
        }

        .tabla-contenedor {
            background: white;
            border-radius: 8px;
            overflow-x: auto;
            border: 1px solid #ddd;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8fafc;
            padding: 14px;
            text-align: left;
            font-size: 13px;
            border-bottom: 1px solid #ddd;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .entrada {
            color: #166534;
            font-weight: bold;
        }

        .salida {
            color: #991b1b;
            font-weight: bold;
        }

        .vacio {
            text-align: center;
            padding: 40px;
            color: #6b7280;
        }

    </style>

</head>

<body>

<div class="contenedor">

    <div class="encabezado">

        <h1>Movimientos de inventario</h1>

        <div>

            <a
                href="<?= site_url('inventario/productos') ?>"
                class="boton boton-volver"
            >
                ← Productos
            </a>
            
             <a href="<?= base_url('inventario') ?>">Volver</a>

        </div>

    </div>


    <?php if (session()->getFlashdata('success')): ?>

        <div class="mensaje mensaje-exito">

            <?= esc(session()->getFlashdata('success')) ?>

        </div>

    <?php endif; ?>


    <div class="tabla-contenedor">

        <?php if (!empty($movimientos)): ?>

            <table>

                <thead>

                    <tr>

                        <th>Fecha</th>

                        <th>Producto</th>

                        <th>Tipo</th>

                        <th>Cantidad</th>

                        <th>Unidad</th>

                    </tr>

                </thead>

                <tbody>

                <?php foreach ($movimientos as $movimiento): ?>

                    <tr>

                        <td>
                            <?= esc($movimiento['fecha']) ?>
                        </td>

                        <td>
                            <?= esc($movimiento['nombre_producto']) ?>
                        </td>

                        <td>

                            <?php if ($movimiento['tipo_movimiento'] === 'Entrada'): ?>

                                <span class="entrada">
                                    Entrada
                                </span>

                            <?php else: ?>

                                <span class="salida">
                                    <?= esc($movimiento['tipo_movimiento']) ?>
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>
                            <?= number_format(
                                (float) $movimiento['cantidad'],
                                2,
                                ',',
                                '.'
                            ) ?>
                        </td>

                        <td>
                            <?= esc($movimiento['abreviatura']) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        <?php else: ?>

            <div class="vacio">

                <p>
                    Todavía no existen movimientos de inventario.
                </p>

            </div>

        <?php endif; ?>

    </div>

</div>

</body>

</html>