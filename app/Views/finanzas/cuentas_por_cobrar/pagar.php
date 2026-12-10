<?php
$cuenta    = $cuenta ?? [];
$saldo     = (float) ($cuenta['saldo_pendiente'] ?? 0);
$cliente   = trim((string) ($cuenta['nombre_cliente'] ?? trim(($cuenta['nombre'] ?? '') . ' ' . ($cuenta['apellido'] ?? ''))));
$documento = ($cuenta['tipo_persona'] ?? 'Fisica') === 'Juridica' ? ($cuenta['ruc'] ?? '') : ($cuenta['cedula'] ?? '');
?>
<?= view('layouts/_head', ['titulo' => 'Registrar cobro']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Finanzas</span>
            <h1>Registrar cobro de cuenta</h1>
            <p>Ingresá el importe abonado por el cliente en Guaraníes.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('finanzas/cuentas-por-cobrar') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <section class="tarjeta-sistema tarjeta-formulario-angosta">
        <div class="ficha-resumen mb-4">
            <div>
                <small class="texto-suave">Cliente · Venta #<?= esc($cuenta['id_venta'] ?? '') ?></small>
                <h2 class="h5 mb-0"><?= esc($cliente !== '' ? $cliente : 'Cliente') ?></h2>
                <?php if ($documento !== ''): ?>
                    <small class="texto-suave">Documento: <?= esc($documento) ?></small>
                <?php endif; ?>
            </div>
            <div class="text-end">
                <small class="texto-suave">Saldo pendiente actual</small>
                <strong class="d-block fs-5 text-danger"><?= esc(formatear_gs($saldo)) ?></strong>
            </div>
        </div>

        <form action="<?= base_url('finanzas/cuentas-por-cobrar/pagar/guardar') ?>" method="post" id="formPagoCuenta">
            <?= csrf_field() ?>
            <input type="hidden" name="id_cuenta_cobrar" value="<?= esc($cuenta['id_cuenta_cobrar']) ?>">

            <div class="grid-formulario">
                <div class="campo-grupo campo-grupo-completo">
                    <label for="monto_pagado">Monto cobrado (Gs.) <span class="requerido">*</span></label>
                    <div class="input-prefijo-gs">
                        <span class="prefijo">Gs.</span>
                        <input type="text"
                               inputmode="numeric"
                               id="monto_pagado"
                               name="monto_pagado"
                               data-moneda-gs
                               data-min="1"
                               data-max="<?= esc((string) round($saldo)) ?>"
                               value="<?= esc(old('monto_pagado') !== null ? formatear_input_gs(old('monto_pagado')) : formatear_input_gs($saldo)) ?>"
                               placeholder="Ej: 50.000"
                               required>
                    </div>
                </div>
            </div>

            <div class="ficha-resumen mt-4">
                <div>
                    <small class="texto-suave">Monto total original</small>
                    <strong class="d-block"><?= esc(formatear_gs($cuenta['monto_total'] ?? 0)) ?></strong>
                </div>
                <div>
                    <small class="texto-suave">Saldo restante luego del cobro</small>
                    <strong class="d-block" id="saldoCuentaRestante">Gs. 0</strong>
                </div>
            </div>

            <div class="barra-acciones-form">
                <a href="<?= base_url('finanzas/cuentas-por-cobrar') ?>" class="btn-taller btn-taller-suave">Cancelar</a>
                <button type="submit" class="btn-taller btn-taller-primario">
                    <i class="bi bi-check-circle"></i> Guardar cobro
                </button>
            </div>
        </form>
    </section>

<?= view('layouts/_pie', ['extraJs' => ['assets/js/modulos.js']]) ?>
