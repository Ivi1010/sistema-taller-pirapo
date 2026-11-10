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
            color: #222;
        }

        .contenedor {
            max-width: 700px;
            margin: auto;
        }

        .encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        h1 {
            margin: 0;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
        }

        .campo {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
        }

        select,
        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
            background: white;
        }

        .ayuda {
            color: #6c757d;
            font-size: 13px;
            margin-top: 4px;
        }

        .acciones {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 7px;
            padding: 10px 16px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-volver {
            background: #6c757d;
            color: white;
        }

        .btn-guardar {
            background: #198754;
            color: white;
        }

        .alerta {
            background: #f8d7da;
            color: #842029;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

    </style>

</head>

<body>

<div class="contenedor">

    <div class="encabezado">

        <h1>Registrar entrada</h1>

        <a
            href="<?= site_url('inventario/movimientos') ?>"
            class="btn btn-volver"
        >
            ← Volver
        </a>

    </div>


    <?php if (session()->getFlashdata('error')): ?>

        <div class="alerta">

            <?= esc(session()->getFlashdata('error')) ?>

        </div>

    <?php endif; ?>


    <div class="card">

        <form
            action="<?= site_url('inventario/movimientos/entrada/guardar') ?>"
            method="post"
        >

            <?= csrf_field() ?>


            <div class="campo">

                <label for="id_producto">
                    Producto
                </label>

                <select
                    id="id_producto"
                    name="id_producto"
                    required
                >

                    <option value="">
                        Seleccione un producto
                    </option>

                    <?php foreach ($productos as $producto): ?>

                        <option
                            value="<?= $producto['id_producto'] ?>"
                            <?= old('id_producto') == $producto['id_producto']
                                ? 'selected'
                                : '' ?>
                        >

                            <?= esc($producto['nombre_producto']) ?>

                            —
                            <?= esc($producto['nombre_unidad']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <span class="ayuda">
                    Seleccione el producto que ingresará al inventario.
                </span>

            </div>


            <div class="campo">

                <label for="cantidad">
                    Cantidad
                </label>

                <input
                    type="number"
                    id="cantidad"
                    name="cantidad"
                    min="0.01"
                    step="0.01"
                    value="<?= old('cantidad') ?>"
                    placeholder="Ej.: 50"
                    required
                >

                <span class="ayuda">
                    Ingrese la cantidad en la unidad de control del producto.
                </span>

            </div>


            <div class="campo">

                <label for="fecha">
                    Fecha
                </label>

                <input
                    type="date"
                    id="fecha"
                    name="fecha"
                    value="<?= old('fecha', date('Y-m-d')) ?>"
                    required
                >

            </div>


            <div class="acciones">

                <a
                    href="<?= site_url('inventario/movimientos') ?>"
                    class="btn btn-volver"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="btn btn-guardar"
                >
                    Registrar entrada
                </button>

            </div>

        </form>

    </div>

</div>

</body>

</html>