<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($titulo ?? 'Categorías') ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f6f8;
        }

        .contenedor {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
        }

        .encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0;
            color: #333;
        }

        .boton {
            display: inline-block;
            padding: 10px 16px;
            background-color: #198754;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .boton:hover {
            background-color: #157347;
        }

        .mensaje {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .exito {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        .error {
            background-color: #f8d7da;
            color: #842029;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #343a40;
            color: white;
        }

        .vacio {
            text-align: center;
            color: #777;
            padding: 25px;
        }
    </style>
</head>

<body>

<div class="contenedor">

    <div class="encabezado">
        <h1>📦 Categorías de productos</h1>

        <a href="<?= base_url('inventario/categorias/crear') ?>" class="boton">
            + Registrar categoría
        </a>
            <a href="<?= base_url('inventario/productos') ?>">Volver</a>

    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="mensaje exito">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="mensaje error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre de categoría</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($categorias)): ?>

                <?php foreach ($categorias as $categoria): ?>

                    <tr>
                        <td><?= esc($categoria['id_categoria']) ?></td>

                        <td>
                            <?= esc($categoria['nombre_categoria']) ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="2" class="vacio">
                        No hay categorías registradas.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>

</body>
</html>