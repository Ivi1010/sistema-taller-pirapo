
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar aporte municipal</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            padding: 30px;
            color: #333;
        }

        .contenedor {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 28px;
            border-radius: 12px;
        }

        label {
            display: block;
            margin-top: 20px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            font-family: Arial, sans-serif;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .botones {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .boton {
            padding: 11px 16px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .guardar {
            background: #2563eb;
            color: white;
        }

        .volver {
            background: #e5e7eb;
            color: #333;
        }

        .mensaje-error {
            padding: 12px;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 6px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="contenedor">

    <h2>Registrar aporte municipal</h2>

    <p>Completá los datos del aporte recibido.</p>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="mensaje-error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('finanzas/aportes/guardar') ?>" method="post">

        <?= csrf_field() ?>

        <label for="fecha_aporte">Fecha del aporte</label>

        <input
            type="date"
            id="fecha_aporte"
            name="fecha_aporte"
            value="<?= old('fecha_aporte', date('Y-m-d')) ?>"
            required
        >

        <label for="monto">Monto recibido (G.)</label>

        <input
            type="number"
            id="monto"
            name="monto"
            min="0.01"
            step="0.01"
            value="<?= old('monto') ?>"
            placeholder="Ej.: 500000"
            required
        >

        <label for="descripcion">Descripción</label>

        <textarea
            id="descripcion"
            name="descripcion"
            placeholder="Detalle del aporte recibido..."
        ><?= esc(old('descripcion') ?? '') ?></textarea>

        <div class="botones">

            <button type="submit" class="boton guardar">
                Guardar aporte
            </button>

            <a
                href="<?= base_url('finanzas/aportes') ?>"
                class="boton volver">
                Cancelar
            </a>

        </div>

    </form>

</div>

</body>
</html>
