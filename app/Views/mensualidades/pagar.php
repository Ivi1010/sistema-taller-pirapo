
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrar pago de mensualidad</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <?= view('layouts/_barra_superior') ?>
    <?= view('layouts/_menu') ?>

<div class="pagina-pagar-mensualidad">

    <!-- ENCABEZADO -->
    <div class="encabezado-pagar-mensualidad">

        <div class="icono-encabezado-pago">
            <i class="bi bi-wallet2"></i>
        </div>

        <div>
            <span class="etiqueta-pago-mensualidad">GESTIÓN DE MENSUALIDADES</span>
            <h1>Registrar pago</h1>
            <p>Registrá el pago correspondiente a la mensualidad seleccionada</p>
        </div>

    </div>


    <!-- TARJETA PRINCIPAL -->
    <div class="tarjeta-pagar-mensualidad">

        <div class="cabecera-pagar-mensualidad">

            <div>
                <h2>Datos de la mensualidad</h2>
                <p>Verificá la información antes de registrar el pago</p>
            </div>

            <div class="icono-cabecera-pago">
                <i class="bi bi-receipt-cutoff"></i>
            </div>

        </div>


        <!-- INFORMACIÓN DE LA ALUMNA -->
        <div class="resumen-mensualidad-pago">

            <div class="dato-resumen-pago">

                <span class="etiqueta-resumen-pago">
                    <i class="bi bi-person"></i>
                    Alumna
                </span>

                <strong>
                    <?= esc(
                        $mensualidad['nombre'] . ' ' .
                        $mensualidad['apellido']
                    ) ?>
                </strong>

            </div>


            <div class="dato-resumen-pago">

                <span class="etiqueta-resumen-pago">
                    <i class="bi bi-mortarboard"></i>
                    Curso
                </span>

                <strong>
                    <?= esc($mensualidad['nombre_curso']) ?>
                </strong>

            </div>


            <div class="dato-resumen-pago dato-monto-resumen">

                <span class="etiqueta-resumen-pago">
                    <i class="bi bi-cash-coin"></i>
                    Monto de la mensualidad
                </span>

                <strong>
                    Gs. <?= number_format(
                        $mensualidad['monto'],
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

        </div>


        <!-- FORMULARIO -->
        <form
            action="<?= base_url('mensualidades/registrar-pago') ?>"
            method="post"
        >

            <?= csrf_field() ?>

            <input
                type="hidden"
                name="id_mensualidad"
                value="<?= esc($mensualidad['id_mensualidad']) ?>"
            >


            <div class="seccion-formulario-pago">

                <div class="titulo-seccion-pago">
                    <i class="bi bi-pencil-square"></i>
                    <div>
                        <h3>Información del pago</h3>
                        <p>Completá los datos del pago recibido</p>
                    </div>
                </div>


                <div class="campos-formulario-pago">

                    <!-- FECHA -->
                    <div class="campo-pago-mensualidad">

                        <label for="fecha_pago">
                            <i class="bi bi-calendar-event"></i>
                            Fecha de pago
                            <span>*</span>
                        </label>

                        <input
                            type="date"
                            id="fecha_pago"
                            name="fecha_pago"
                            value="<?= date('Y-m-d') ?>"
                            required
                        >

                        <small>Indicá la fecha en que se recibió el pago.</small>

                    </div>


                    <!-- MONTO -->
                    <div class="campo-pago-mensualidad">

                        <label for="monto_pagado">
                            <i class="bi bi-currency-exchange"></i>
                            Monto pagado
                            <span>*</span>
                        </label>

                        <div class="entrada-monto-pago">
                            <span>Gs.</span>

                            <input
                                type="number"
                                id="monto_pagado"
                                name="monto_pagado"
                                value="<?= esc($mensualidad['monto']) ?>"
                                min="1"
                                required
                            >
                        </div>

                        <small>Ingresá el importe recibido por la mensualidad.</small>

                    </div>

                </div>

            </div>


            <!-- AVISO -->
            <div class="aviso-pago-mensualidad">
                <i class="bi bi-info-circle"></i>
                <p>
                    Antes de confirmar, verificá que la fecha y el monto ingresados
                    correspondan al pago recibido.
                </p>
            </div>


            <!-- BOTONES -->
            <div class="acciones-pagar-mensualidad">

                <a
                    href="<?= base_url('mensualidades') ?>"
                    class="boton-cancelar-pago"
                >
                    <i class="bi bi-arrow-left"></i>
                    Cancelar
                </a>

                <button type="submit" class="boton-confirmar-pago">
                    <i class="bi bi-check-circle"></i>
                    Registrar pago
                </button>

            </div>

        </form>

    </div>


    <!-- PIE -->
    <div class="pie-pagar-mensualidad">
        <i class="bi bi-shield-check"></i>
        Confirmá que los datos sean correctos antes de guardar el pago.
    </div>

</div>

</body>
</html>
