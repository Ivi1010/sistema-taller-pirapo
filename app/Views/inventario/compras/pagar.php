<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo) ?></title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            color: #1f2937;
        }

        .contenedor {
            max-width: 650px;
            margin: 40px auto;
            padding: 20px;
        }

        .tarjeta {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.06);
        }

        h1 { margin-top: 0; font-size: 25px; }

        .descripcion {
            color: #6b7280;
            margin-bottom: 25px;
        }

        .dato {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .dato span {
            display: block;
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .dato strong { font-size: 18px; }

        .saldo { color: #b91c1c; }

        label {
            display: block;
            font-weight: bold;
            font-size: 14px;
            margin: 18px 0 7px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
        }

        .ayuda {
            color: #6b7280;
            font-size: 12px;
            margin-top: 6px;
        }

        .botones {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .boton {
            flex: 1;
            display: inline-block;
            padding: 12px;
            border: none;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
        }

        .guardar {
            background: #2563eb;
            color: white;
        }

        .volver {
            background: #e5e7eb;
            color: #374151;
        }

        .mensaje {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            background: #fee2e2;
            color: #991b1b;
            font-size: 14px;
        }

        @media (max-width: 500px) {
            .botones { flex-direction: column; }
        }
    </style>
</head>

<body>
<div class="contenedor">
    <div class="tarjeta">

        <h1>💳 Registrar pago al proveedor</h1>
        <p class="descripcion">
            Registre el abono realizado correspondiente a esta compra.
        </p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="mensaje">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <div class="dato">
            <span>Número de compra</span>
            <strong>#<?= esc($compra['id_compra']) ?></strong>
        </div>

        <div class="dato">
            <span>Total de la compra</span>
            <strong>
                Gs. <?= number_format((float) $compra['total'], 0, ',', '.') ?>
            </strong>
        </div>

        <div class="dato">
            <span>Total abonado anteriormente</span>
            <strong>
                Gs. <?= number_format((float) $totalPagado, 0, ',', '.') ?>
            </strong>
        </div>

        <div class="dato">
            <span>Saldo pendiente</span>
            <strong class="saldo">
                Gs. <?= number_format((float) $saldoPendiente, 0, ',', '.') ?>
            </strong>
        </div>

        <form action="<?= base_url('inventario/compras/pagar/guardar') ?>" method="post">
            <?= csrf_field() ?>

            <input
                type="hidden"
                name="id_compra"
                value="<?= esc($compra['id_compra']) ?>"
            >

            <label for="fecha_pago">Fecha del pago</label>
            <input
                type="date"
                id="fecha_pago"
                name="fecha_pago"
                value="<?= esc(old('fecha_pago', date('Y-m-d'))) ?>"
                required
            >

            <label for="monto_pagado">Monto que se abonará (Gs.)</label>
            <input
                type="number"
                id="monto_pagado"
                name="monto_pagado"
                min="1"
                max="<?= esc($saldoPendiente) ?>"
                step="1"
                value="<?= esc(old('monto_pagado')) ?>"
                placeholder="Ingrese el monto del pago"
                required
            >

            <p class="ayuda">
                El monto no puede superar el saldo pendiente de la compra.
            </p>

            <div class="botones">
                <a
                    href="<?= base_url('inventario/compras/ver/' . $compra['id_compra']) ?>"
                    class="boton volver">
                    Cancelar
                </a>

                <button type="submit" class="boton guardar">
                    Registrar pago
                </button>
            </div>
        </form>

    </div>
</div>
</body>
</html>
