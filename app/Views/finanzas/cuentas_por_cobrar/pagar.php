
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar pago de deuda</title>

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

        .dato {
            margin: 15px 0;
            padding: 12px;
            background: #f1f3f5;
            border-radius: 7px;
        }

        label {
            display: block;
            margin-top: 20px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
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

    <h2>Registrar pago de deuda</h2>

    <p>Ingresá el monto recibido del cliente.</p>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="mensaje-error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="dato">
        <strong>Cliente:</strong>
        <?= esc($cuenta['nombre'] . ' ' . $cuenta['apellido']) ?>
    </div>

    <div class="dato">
        <strong>Cédula:</strong>
        <?= esc($cuenta['cedula']) ?>
    </div>

    <div class="dato">
        <strong>N.º de venta:</strong>
        <?= esc($cuenta['id_venta']) ?>
    </div>

    <div class="dato">
        <strong>Monto total:</strong>
        G. <?= number_format((float) $cuenta['monto_total'], 0, ',', '.') ?>
    </div>

    <div class="dato">
        <strong>Saldo pendiente:</strong>
        G. <?= number_format((float) $cuenta['saldo_pendiente'], 0, ',', '.') ?>
    </div>

    <form action="<?= base_url('finanzas/cuentas-por-cobrar/pagar/guardar') ?>" method="post">

        <?= csrf_field() ?>

        <input
            type="hidden"
            name="id_cuenta_cobrar"
            value="<?= esc($cuenta['id_cuenta_cobrar']) ?>"
        >

        <label for="monto_pagado">Monto recibido (G.)</label>

        <input
            type="number"
            id="monto_pagado"
            name="monto_pagado"
            min="0.01"
            max="<?= esc($cuenta['saldo_pendiente']) ?>"
            step="0.01"
            value="<?= old('monto_pagado') ?>"
            required
        >

        <div class="botones">

            <button type="submit" class="boton guardar">
                Guardar pago
            </button>

            <a
                href="<?= base_url('finanzas/cuentas-por-cobrar') ?>"
                class="boton volver">
                Cancelar
            </a>

        </div>

    </form>

</div>

</body>
</html>
