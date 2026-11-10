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
            max-width: 950px;
            margin: auto;
        }

        .encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0;
        }

        .botones {
            display: flex;
            gap: 10px;
        }

        .boton {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .boton-volver {
            background: #6c757d;
            color: white;
        }

        .boton-editar {
            background: #2563eb;
            color: white;
        }

        .tarjeta {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .tarjeta h2 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 20px;
        }

        .datos {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .dato {
            padding: 15px;
            background: #f8fafc;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
        }

        .dato strong {
            display: block;
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        .dato span {
            font-size: 16px;
            font-weight: bold;
        }

        .tabla-contenedor {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8fafc;
            padding: 13px;
            text-align: left;
            font-size: 13px;
            border-bottom: 1px solid #ddd;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .precio {
            font-weight: bold;
        }

        .si {
            color: #166534;
            font-weight: bold;
        }

        .no {
            color: #6b7280;
        }

        .vacio {
            padding: 25px;
            text-align: center;
            color: #6b7280;
            background: #f8fafc;
            border-radius: 6px;
        }

        @media (max-width: 700px) {

            body {
                padding: 15px;
            }

            .encabezado {
                flex-direction: column;
                align-items: flex-start;
            }

            .datos {
                grid-template-columns: 1fr;
            }

            .botones {
                width: 100%;
            }

            .boton {
                text-align: center;
            }

        }

    </style>

</head>

<body>

<div class="contenedor">

    <!-- ENCABEZADO -->

    <div class="encabezado">

        <h1>
            Detalle del producto
        </h1>

        <div class="botones">

            <a
                href="<?= site_url('inventario/productos') ?>"
                class="boton boton-volver"
            >
                ← Volver
            </a>

            <a
                href="<?= site_url(
                    'inventario/productos/editar/' .
                    $producto['id_producto']
                ) ?>"
                class="boton boton-editar"
            >
                ✏ Editar
            </a>

        </div>

    </div>


    <!-- INFORMACIÓN GENERAL -->

    <div class="tarjeta">

        <h2>
            Información general
        </h2>

        <div class="datos">

            <div class="dato">

                <strong>
                    Producto
                </strong>

                <span>
                    <?= esc($producto['nombre_producto']) ?>
                </span>

            </div>


            <div class="dato">

                <strong>
                    Categoría
                </strong>

                <span>
                    <?= esc($producto['nombre_categoria']) ?>
                </span>

            </div>


            <div class="dato">

                <strong>
                    Unidad de control
                </strong>

                <span>
                    <?= esc($producto['nombre_unidad']) ?>
                </span>

            </div>


            <div class="dato">

                <strong>
                    Id del producto
                </strong>

                <span>
                    #<?= esc($producto['id_producto']) ?>
                </span>

            </div>

        </div>

    </div>


    <!-- PRESENTACIONES -->

    <div class="tarjeta">

        <h2>
            Presentaciones y precios
        </h2>


        <?php if (!empty($producto['presentaciones'])): ?>

            <div class="tabla-contenedor">

                <table>

                    <thead>

                        <tr>

                            <th>
                                Presentación
                            </th>

                            <th>
                                Contenido
                            </th>

                            <th>
                                Precio de venta
                            </th>

                            <th>
                                Contenido variable
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php foreach (
                        $producto['presentaciones']
                        as $presentacion
                    ): ?>

                        <tr>

                            <td>
                                <?= esc(
                                    $presentacion[
                                        'nombre_presentacion'
                                    ]
                                ) ?>
                            </td>

                            <td>
                                <?= number_format(
                                    (float) $presentacion[
                                        'factor_conversion'
                                    ],
                                    2,
                                    ',',
                                    '.'
                                ) ?>

                                <?= esc(
                                    $producto['nombre_unidad']
                                ) ?>
                            </td>

                            <td class="precio">

                                Gs.
                                <?= number_format(
                                    (float) $presentacion[
                                        'precio_venta'
                                    ],
                                    0,
                                    ',',
                                    '.'
                                ) ?>

                            </td>

                            <td>

                                <?php if (
                                    $presentacion[
                                        'permite_contenido_variable'
                                    ]
                                ): ?>

                                    <span class="si">
                                        Sí
                                    </span>

                                <?php else: ?>

                                    <span class="no">
                                        No
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="vacio">

                Este producto todavía no tiene
                presentaciones registradas.

            </div>

        <?php endif; ?>

    </div>

</div>

</body>

</html>