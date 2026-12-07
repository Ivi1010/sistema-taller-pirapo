<?php
$compra = $compra ?? [];
$totalPagado = (float) ($totalPagado ?? 0);
$saldoPendiente = (float) ($saldoPendiente ?? 0);
$proveedor = trim((string) ($compra['proveedor'] ?? ''));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Registrar pago') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/inventario.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/transacciones.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<?= view('layouts/_barra_superior') ?>
<?= view('layouts/_menu') ?>

<div class="contenedor inv-pagina">

    <div class="inv-encabezado">
        <div>
            <span class="inv-etiqueta">INVENTARIO</span>
            <h1>Registrar pago al proveedor</h1>
            <p class="inv-subtitulo-pagina">
                Compra #<?= esc($compra['id_compra']) ?><?= $proveedor !== '' ? ' — ' . esc($proveedor) : '' ?>
            </p>
        </div>

        <div class="inv-acciones-cab">
            <a href="<?= base_url('compras/ver/' . $compra['id_compra']) ?>" class="inv-btn">
                <i class="bi bi-arrow-left"></i> Volver al detalle
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="inv-mensaje inv-mensaje-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <!-- RESUMEN -->
    <section class="inv-resumen">
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Total de la compra</span>
            <span class="inv-kpi-valor" style="font-size:20px;">Gs. <?= number_format((float) ($compra['total'] ?? 0), 0, ',', '.') ?></span>
        </div>
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Ya pagado</span>
            <span class="inv-kpi-valor" style="font-size:20px;color:#287344;">Gs. <?= number_format($totalPagado, 0, ',', '.') ?></span>
        </div>
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Saldo pendiente</span>
            <span class="inv-kpi-valor" style="font-size:20px;color:#a52d3c;">Gs. <?= number_format($saldoPendiente, 0, ',', '.') ?></span>
        </div>
    </section>

    <!-- FORMULARIO -->
    <section class="inv-card">
        <div class="inv-card-cab">
            <span class="inv-paso"><i class="bi bi-cash-coin"></i></span>
            <div>
                <h2>Nuevo pago</h2>
                <p>El monto no puede superar el saldo pendiente de la compra.</p>
            </div>
        </div>

        <form action="<?= base_url('compras/pagar/guardar') ?>" method="post" id="formPago">

            <?= csrf_field() ?>

            <input type="hidden" name="id_compra" value="<?= esc($compra['id_compra']) ?>">

            <div class="inv-grid">

                <div class="inv-campo">
                    <label for="fecha_pago">Fecha del pago <span class="inv-obligatorio">*</span></label>
                    <input type="date" id="fecha_pago" name="fecha_pago"
                           value="<?= esc(old('fecha_pago', date('Y-m-d'))) ?>" required>
                </div>

                <div class="inv-campo">
                    <label for="monto_pagado">Monto a abonar <span class="inv-obligatorio">*</span></label>
                    <div class="tx-prefijo">
                        <span>Gs.</span>
                        <input type="number" id="monto_pagado" name="monto_pagado"
                               min="1" max="<?= esc($saldoPendiente) ?>" step="1"
                               value="<?= esc(old('monto_pagado')) ?>"
                               placeholder="Ingresá el monto" required>
                    </div>
                </div>

            </div>

            <div class="tx-limite" style="margin-top:16px;">
                <span>Saldo que quedará después de este pago</span>
                <strong id="saldo-despues">Gs. <?= number_format($saldoPendiente, 0, ',', '.') ?></strong>
            </div>

            <div class="inv-barra-guardar">
                <a href="<?= base_url('compras/ver/' . $compra['id_compra']) ?>" class="inv-btn">Cancelar</a>
                <button type="submit" class="inv-btn inv-btn-primario">
                    <i class="bi bi-check-circle"></i> Registrar pago
                </button>
            </div>

        </form>
    </section>

</div>

<script src="<?= base_url('assets/js/validaciones.js') ?>"></script>

</body>
</html>