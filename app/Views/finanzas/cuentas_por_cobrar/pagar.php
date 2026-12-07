
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrar pago de deuda</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="pagina-pagar-deuda">
    <?= view('layouts/_barra_superior') ?>
    <?= view('layouts/_menu') ?>

    <div class="contenedor-pagar-deuda">

        <!-- ENCABEZADO -->
        <div class="encabezado-pagar-deuda">

            <div class="titulo-pagar-deuda">

                <div class="icono-pagar-deuda">
                    <i class="bi bi-cash-coin"></i>
                </div>

                <div>
                    <span class="etiqueta-pagar-deuda">GESTIÓN FINANCIERA</span>
                    <h2>Registrar pago de deuda</h2>
                    <p>Registrá el monto recibido del cliente.</p>
                </div>

            </div>

            <a href="<?= base_url('finanzas/cuentas-por-cobrar') ?>" class="boton-volver-cuentas">
                <i class="bi bi-arrow-left"></i>
                Volver a cuentas
            </a>

        </div>


        <!-- MENSAJE DE ERROR -->
        <?php if (session()->getFlashdata('error')): ?>

            <div class="mensaje-error-deuda">
                <i class="bi bi-exclamation-circle"></i>
                <?= esc(session()->getFlashdata('error')) ?>
            </div>

        <?php endif; ?>


        <!-- INFORMACIÓN DEL CLIENTE -->
        <div class="tarjeta-informacion-deuda">

            <div class="encabezado-informacion-deuda">
                <div class="icono-cliente-deuda">
                    <i class="bi bi-person"></i>
                </div>

                <div>
                    <span>INFORMACIÓN DEL CLIENTE</span>
                    <h3>Detalle de la cuenta</h3>
                </div>
            </div>


            <div class="datos-cliente-deuda">

                <div class="dato-deuda">
                    <span><i class="bi bi-person-badge"></i> Cliente</span>
                    <strong><?= esc($cuenta['nombre'] . ' ' . $cuenta['apellido']) ?></strong>
                </div>

                <div class="dato-deuda">
                    <span><i class="bi bi-card-text"></i> Cédula</span>
                    <strong><?= esc($cuenta['cedula']) ?></strong>
                </div>

                <div class="dato-deuda">
                    <span><i class="bi bi-receipt"></i> N.º de venta</span>
                    <strong>#<?= esc($cuenta['id_venta']) ?></strong>
                </div>

            </div>

        </div>


        <!-- RESUMEN DE LA DEUDA -->
        <div class="resumen-deuda">

            <div class="tarjeta-monto-deuda">
                <span>MONTO TOTAL DE LA VENTA</span>

                <strong>
                    G. <?= number_format((float) $cuenta['monto_total'], 0, ',', '.') ?>
                </strong>
            </div>


            <div class="tarjeta-saldo-deuda">
                <span>SALDO PENDIENTE</span>

                <strong>
                    G. <?= number_format((float) $cuenta['saldo_pendiente'], 0, ',', '.') ?>
                </strong>

                <small>
                    <i class="bi bi-clock-history"></i>
                    Importe pendiente de pago
                </small>
            </div>

        </div>


        <!-- FORMULARIO -->
        <div class="formulario-pagar-deuda">

            <div class="encabezado-formulario-deuda">
                <div>
                    <span class="etiqueta-pagar-deuda">NUEVO REGISTRO</span>
                    <h3>Datos del pago</h3>
                    <p>Ingresá el importe que recibiste del cliente.</p>
                </div>

                <i class="bi bi-wallet2"></i>
            </div>


            <form action="<?= base_url('finanzas/cuentas-por-cobrar/pagar/guardar') ?>" method="post">

                <?= csrf_field() ?>

                <input
                    type="hidden"
                    name="id_cuenta_cobrar"
                    value="<?= esc($cuenta['id_cuenta_cobrar']) ?>"
                >


                <div class="campo-monto-deuda">

                    <label for="monto_pagado">
                        <i class="bi bi-cash"></i>
                        Monto recibido (Gs.)
                    </label>

                    <div class="input-monto-deuda">
                        <span>G.</span>

                        <input
                            type="number"
                            id="monto_pagado"
                            name="monto_pagado"
                            min="0.01"
                            max="<?= esc($cuenta['saldo_pendiente']) ?>"
                            step="0.01"
                            value="<?= old('monto_pagado') ?>"
                            placeholder="Ej.: 50000"
                            required
                        >
                    </div>

                    <small>
                        El monto no puede superar el saldo pendiente de la cuenta.
                    </small>

                </div>


                <div class="aviso-pago-deuda">
                    <i class="bi bi-info-circle"></i>
                    <p>Verificá el importe recibido antes de guardar. El pago se registrará en la cuenta correspondiente.</p>
                </div>


                <!-- BOTONES -->
                <div class="acciones-pago-deuda">

                    <a
                        href="<?= base_url('finanzas/cuentas-por-cobrar') ?>"
                        class="boton-cancelar-deuda"
                    >
                        <i class="bi bi-x-circle"></i>
                        Cancelar
                    </a>

                    <button type="submit" class="boton-guardar-deuda">
                        <i class="bi bi-check-circle"></i>
                        Guardar pago
                    </button>

                </div>

            </form>

        </div>


        <!-- NOTA -->
        <div class="nota-pagar-deuda">
            <i class="bi bi-shield-check"></i>
            <span>Revisá los datos antes de confirmar el registro del pago.</span>
        </div>

    </div>

</body>
</html>
