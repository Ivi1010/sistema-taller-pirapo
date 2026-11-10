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
            max-width: 1250px;
            margin: auto;
        }

        .encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .encabezado h1 {
            margin: 0;
            font-size: 28px;
        }

        .botones {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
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

        .boton-secundario {
            background: #e5e7eb;
            color: #333;
        }

        .busqueda {
            background: white;
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
        }

        .form-busqueda {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .campo-busqueda {
            flex: 1;
            min-width: 250px;
            padding: 11px 13px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .boton-buscar {
            padding: 11px 18px;
            border: none;
            border-radius: 6px;
            background: #374151;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .boton-limpiar {
            display: inline-flex;
            align-items: center;
            padding: 11px 15px;
            border-radius: 6px;
            background: #e5e7eb;
            color: #333;
            text-decoration: none;
            font-size: 14px;
        }

        .filtros {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding-bottom: 5px;
            margin-bottom: 20px;
        }

        .filtro {
            flex-shrink: 0;
            padding: 9px 16px;
            border: 1px solid #d1d5db;
            border-radius: 20px;
            background: white;
            color: #374151;
            text-decoration: none;
            font-size: 14px;
        }

        .filtro:hover {
            background: #f3f4f6;
        }

        .filtro.activo {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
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

        .mensaje-error {
            background: #fee2e2;
            color: #991b1b;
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
            min-width: 950px;
        }

        th {
            background: #f8fafc;
            padding: 14px;
            text-align: left;
            font-size: 13px;
            border-bottom: 1px solid #ddd;
            white-space: nowrap;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover {
            background: #fafafa;
        }

        .nombre-producto {
            font-weight: bold;
            color: #111827;
        }

        .stock {
            font-weight: bold;
        }

        .estado {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .estado-disponible {
            background: #dcfce7;
            color: #166534;
        }

        .estado-bajo {
            background: #fef3c7;
            color: #92400e;
        }

        .estado-sin-stock {
            background: #fee2e2;
            color: #991b1b;
        }

        .acciones {
            display: flex;
            gap: 6px;
        }

        .accion {
            padding: 7px 10px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            border: 1px solid #ddd;
            color: #374151;
            background: white;
        }

        .accion:hover {
            background: #f3f4f6;
        }

        .sin-resultados {
            text-align: center;
            padding: 40px 20px;
            color: #6b7280;
        }

        .contador {
            margin-bottom: 10px;
            color: #6b7280;
            font-size: 14px;
        }

        @media (max-width: 700px) {

            body {
                padding: 15px;
            }

            .encabezado {
                align-items: flex-start;
                flex-direction: column;
            }

            .encabezado h1 {
                font-size: 24px;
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

        <h1>Productos</h1>

        <div class="botones">

            <a
                href="<?= base_url('inventario/productos/crear') ?>"
                class="boton boton-principal"
            >
                + Agregar producto
            </a>

            <a
                href="<?= base_url('inventario/categorias') ?>"
                class="boton boton-secundario"
            >
                Categorías
            </a>
            <a href="<?= base_url('inventario') ?>">Volver</a>

        </div>

    </div>


    <!-- MENSAJES -->

    <?php if (session()->getFlashdata('success')): ?>

        <div class="mensaje mensaje-exito">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>

    <?php endif; ?>


    <?php if (session()->getFlashdata('error')): ?>

        <div class="mensaje mensaje-error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>

    <?php endif; ?>


    <!-- BUSCADOR -->

    <div class="busqueda">

        <form
            method="get"
            action="<?= base_url('inventario/productos') ?>"
            class="form-busqueda"
        >

            <input
                type="text"
                name="buscar"
                class="campo-busqueda"
                placeholder="Buscar producto o categoría..."
                value="<?= esc($buscar ?? '') ?>"
            >

            <?php if (!empty($categoriaSeleccionada)): ?>

                <input
                    type="hidden"
                    name="categoria"
                    value="<?= esc($categoriaSeleccionada) ?>"
                >

            <?php endif; ?>

            <button
                type="submit"
                class="boton-buscar"
            >
                Buscar
            </button>

            <?php if (
                !empty($buscar) ||
                !empty($categoriaSeleccionada)
            ): ?>

                <a
                    href="<?= base_url('inventario/productos') ?>"
                    class="boton-limpiar"
                >
                    Limpiar
                </a>

            <?php endif; ?>

        </form>

    </div>


    <!-- FILTROS -->

    <div class="filtros">

        <a
            href="<?= base_url('inventario/productos') ?>"
            class="filtro <?= empty($categoriaSeleccionada) ? 'activo' : '' ?>"
        >
            Todos
        </a>


        <?php foreach ($categorias as $categoria): ?>

            <a
                href="<?= base_url(
                    'inventario/productos?categoria='
                    . $categoria['id_categoria']
                ) ?>"
                class="filtro <?= (
                    (string) $categoriaSeleccionada ===
                    (string) $categoria['id_categoria']
                ) ? 'activo' : '' ?>"
            >
                <?= esc($categoria['nombre_categoria']) ?>
            </a>

        <?php endforeach; ?>

    </div>


    <!-- CONTADOR -->

    <div class="contador">

        <?= count($productos) ?>

        <?= count($productos) === 1
            ? 'producto encontrado'
            : 'productos encontrados'
        ?>

    </div>


    <!-- TABLA -->

    <div class="tabla-contenedor">

        <?php if (!empty($productos)): ?>

            <table>

                <thead>

                    <tr>

                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Unidad</th>
                        <th>Stock disponible</th>
                        <th>Presentaciones</th>
                        <th>Acciones</th>

                    </tr>

                </thead>

                <tbody>

                <?php foreach ($productos as $producto): ?>

                    <?php

                    $stock = (float) $producto['stock_actual'];

                    if ($stock == floor($stock)) {

                        $stockFormateado = number_format(
                            $stock,
                            0,
                            ',',
                            '.'
                        );

                    } else {

                        $stockFormateado = number_format(
                            $stock,
                            2,
                            ',',
                            '.'
                        );

                    }

                    ?>

                    <tr>

                        <td>

                            <span class="nombre-producto">
                                <?= esc(
                                    $producto['nombre_producto']
                                ) ?>
                            </span>

                        </td>

                        <td>
                            <?= esc(
                                $producto['nombre_categoria']
                            ) ?>
                        </td>

                        <td>
                            <?= esc(
                                $producto['unidad_medida']
                            ) ?>
                        </td>

                        <td>

                            <span class="stock">

                                <?= $stockFormateado ?>

                                <?= esc(
                                    $producto['unidad_medida']
                                ) ?>

                            </span>

                        </td>

<td>

    <?php if (!empty($producto['presentaciones'])): ?>

        <?php foreach ($producto['presentaciones'] as $presentacion): ?>

            <div style="margin-bottom: 5px;">

                <strong>
                    <?= esc($presentacion['nombre_presentacion']) ?>
                </strong>

                —
                
                ₲<?= number_format(
                    (float) $presentacion['precio_venta'],
                    0,
                    ',',
                    '.'
                ) ?>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <span style="color:#6b7280;">
            Sin presentación
        </span>

    <?php endif; ?>

</td>

                            <?php if (
                                $producto['estado_stock'] ===
                                'Disponible'
                            ): ?>

                                <span
                                    class="estado estado-disponible"
                                >
                                    Disponible
                                </span>

                            <?php elseif (
                                $producto['estado_stock'] ===
                                'Stock bajo'
                            ): ?>

                                <span
                                    class="estado estado-bajo"
                                >
                                    Stock bajo
                                </span>

                            <?php else: ?>

                                <span
                                    class="estado estado-sin-stock"
                                >
                                    Sin stock
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <div class="acciones">

<a
    href="<?= site_url(
        'inventario/productos/ver/' .
        $producto['id_producto']
    ) ?>"
    class="accion"
>
    Ver
</a>

<a
    href="<?= site_url(
        'inventario/productos/editar/' .
        $producto['id_producto']
    ) ?>"
    class="accion"
>
    Editar
</a>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        <?php else: ?>

            <div class="sin-resultados">

                <p>
                    No se encontraron productos.
                </p>

                <?php if (
                    !empty($buscar) ||
                    !empty($categoriaSeleccionada)
                ): ?>

                    <a
                        href="<?= base_url('inventario/productos') ?>"
                        class="boton boton-secundario"
                    >
                        Ver todos los productos
                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </div>

</div>

</body>

</html>