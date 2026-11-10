
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar gasto</title>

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

        input, textarea, select {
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

        .sin-aportes {
            padding: 15px;
            background: #fff7ed;
            color: #9a3412;
            border-radius: 6px;
            margin-top: 15px;
        }

        .informacion {
            margin-top: 10px;
            padding: 12px;
            background: #f1f3f5;
            border-radius: 6px;
            line-height: 1.6;
        }
    </style>
</head>

<body>

<div class="contenedor">

    <h2>Registrar gasto</h2>

    <p>Registrá los gastos realizados con el aporte municipal seleccionado.</p>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="mensaje-error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($aportes)): ?>

        <form action="<?= base_url('finanzas/gastos/guardar') ?>" method="post">

            <?= csrf_field() ?>

            <label for="id_aporte">Aporte municipal</label>

            <select id="id_aporte" name="id_aporte" required>
                <option value="">Seleccioná un aporte</option>

                <?php foreach ($aportes as $aporte): ?>
                    <option
                        value="<?= esc($aporte['id_aporte']) ?>"
                        data-saldo="<?= esc($aporte['saldo_disponible']) ?>"
                        <?= old('id_aporte') == $aporte['id_aporte'] ? 'selected' : '' ?>
                    >
                        Aporte #<?= esc($aporte['id_aporte']) ?>
                        - <?= date('d/m/Y', strtotime($aporte['fecha_aporte'])) ?>
                        - Saldo: G. <?= number_format((float) $aporte['saldo_disponible'], 0, ',', '.') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <div class="informacion" id="informacion-saldo">
                Seleccioná un aporte para consultar su saldo disponible.
            </div>

            <label for="fecha_gasto">Fecha del gasto</label>

            <input
                type="date"
                id="fecha_gasto"
                name="fecha_gasto"
                value="<?= esc(old('fecha_gasto', date('Y-m-d'))) ?>"
                required
            >

            <label for="monto">Monto del gasto (G.)</label>

            <input
                type="number"
                id="monto"
                name="monto"
                min="0.01"
                step="0.01"
                value="<?= esc(old('monto')) ?>"
                placeholder="Ej.: 150000"
                required
            >

            <label for="descripcion">Descripción</label>

            <textarea
                id="descripcion"
                name="descripcion"
                placeholder="Detalle del gasto realizado..."
            ><?= esc(old('descripcion') ?? '') ?></textarea>

            <div class="botones">

                <button type="submit" class="boton guardar">
                    Guardar gasto
                </button>

                <a
                    href="<?= base_url('finanzas/gastos') ?>"
                    class="boton volver">
                    Cancelar
                </a>

            </div>

        </form>

    <?php else: ?>

        <div class="sin-aportes">
            No hay aportes municipales con saldo disponible para registrar gastos.
            Primero debés registrar un aporte municipal o verificar sus saldos.
        </div>

    <?php endif; ?>

</div>

<script>
    const selectorAporte = document.getElementById('id_aporte');
    const informacionSaldo = document.getElementById('informacion-saldo');

    if (selectorAporte) {
        selectorAporte.addEventListener('change', function () {
            const opcion = this.options[this.selectedIndex];

            if (!this.value) {
                informacionSaldo.textContent =
                    'Seleccioná un aporte para consultar su saldo disponible.';
                return;
            }

            const saldo = Number(opcion.dataset.saldo);

            informacionSaldo.textContent =
                'Saldo disponible de este aporte: G. ' +
                saldo.toLocaleString('es-PY');
        });
    }
</script>

</body>
</html>
