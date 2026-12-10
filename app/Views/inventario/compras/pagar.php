<?php
$compra         = $compra ?? [];
$totalPagado    = (float) ($totalPagado ?? 0);
$saldoPendiente = (float) ($saldoPendiente ?? 0);
?>
<?= view('layouts/_head', ['titulo' => $titulo ?? 'Registrar pago a proveedor', 'extraCss' => ['assets/css/transacciones.css']]) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Compras</span>
            <h1>Registrar pago a proveedor</h1>
            <p>Compra #<?= esc($compra['id_compra'] ?? '') ?> · Proveedor: <strong><?= esc($compra['proveedor'] ?? 'Proveedor') ?></strong></p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('compras/ver/' . ($compra['id_compra'] ?? '')) ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver al detalle
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <section class="tarjeta-sistema tarjeta-formulario-angosta">
        <div class="ficha-resumen mb-4">
            <div>
                <small class="texto-suave">Total de la compra</small>
                <strong class="d-block"><?= esc(formatear_gs($compra['total'] ?? 0)) ?></strong>
            </div>
            <div>
                <small class="texto-suave">Pagado hasta hoy</small>
                <strong class="d-block"><?= esc(formatear_gs($totalPagado)) ?></strong>
            </div>
            <div>
                <small class="texto-suave">Saldo pendiente</small>
                <strong class="d-block text-danger"><?= esc(formatear_gs($saldoPendiente)) ?></strong>
            </div>
        </div>

        <form action="<?= base_url('compras/pagar/guardar') ?>" method="post" id="formPago" data-sin-validacion>
            <?= csrf_field() ?>
            <input type="hidden" name="id_compra" value="<?= esc($compra['id_compra']) ?>">

            <div class="grid-formulario">
                <div class="campo-grupo">
                    <label for="fecha_pago">Fecha de pago <span class="requerido">*</span></label>
                    <input type="date"
                           id="fecha_pago"
                           name="fecha_pago"
                           value="<?= esc(old('fecha_pago', date('Y-m-d'))) ?>"
                           required>
                </div>

                <div class="campo-grupo">
                    <label for="monto_pagado">Monto a pagar (Gs.) <span class="requerido">*</span></label>
                    <div class="input-prefijo-gs">
                        <span class="prefijo">Gs.</span>
                        <input type="text"
                               inputmode="numeric"
                               id="monto_pagado"
                               name="monto_pagado"
                               data-moneda-gs
                               data-min="1"
                               data-max="<?= esc((string) round($saldoPendiente)) ?>"
                               value="<?= esc(old('monto_pagado') !== null ? formatear_input_gs(old('monto_pagado')) : formatear_input_gs($saldoPendiente)) ?>"
                               placeholder="Ej: 150.000"
                               required>
                    </div>
                </div>
            </div>

            <div class="ficha-resumen mt-4">
                <span>Saldo pendiente luego de este pago</span>
                <strong id="saldo-despues">Gs. 0</strong>
            </div>

            <div class="barra-acciones-form">
                <a href="<?= base_url('compras/ver/' . ($compra['id_compra'] ?? '')) ?>" class="btn-taller btn-taller-suave">Cancelar</a>
                <button type="submit" class="btn-taller btn-taller-primario">
                    <i class="bi bi-check-circle"></i> Guardar pago
                </button>
            </div>
        </form>
    </section>

<?= view('layouts/_pie', ['extraJs' => ['assets/js/transacciones.js']]) ?>
