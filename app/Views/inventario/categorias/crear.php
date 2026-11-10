<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($titulo ?? 'Registrar categoría') ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f6f8;
        }

        .contenedor {
            width: 90%;
            max-width: 600px;
            margin: 40px auto;
        }

        .tarjeta {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        h1 {
            margin-top: 0;
            color: #333;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            box-sizing: border-box;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .botones {
            display: flex;
            gap: 10px;
        }

        button,
        .volver {
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        button {
            background-color: #198754;
            color: white;
        }

        .volver {
            background-color: #6c757d;
            color: white;
        }

        .mensaje {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
            background-color: #f8d7da;
            color: #842029;
        }
    </style>
</head>

<body>

<div class="contenedor">

    <div class="tarjeta">

        <h1>➕ Registrar categoría</h1>

        <?php if (session()->getFlashdata('error')): ?>

            <div class="mensaje">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>

        <?php endif; ?>

        <form action="<?= base_url('inventario/categorias/guardar') ?>" method="post">

            <?= csrf_field() ?>

            <label for="nombre_categoria">
                Nombre de la categoría
            </label>

            <input
                type="text"
                id="nombre_categoria"
                name="nombre_categoria"
                value="<?= old('nombre_categoria') ?>"
                placeholder="Ej.: Telas"
                required
            >

            <div class="botones">

                <button type="submit">
                    Guardar categoría
                </button>

                <a
                    href="<?= base_url('inventario/categorias') ?>"
                    class="volver"
                >
                    Cancelar
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>