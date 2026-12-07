
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Pagos de <?= esc($alumna['nombre'] . ' ' . $alumna['apellido']) ?>
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
</head>

<body>
    <?= view('layouts/_barra_superior') ?>
    <?= view('layouts/_menu') ?>

<?php
$nombreCompleto = trim($alumna['nombre'] . ' ' . $alumna['apellido']);

$meses = [
    1  => 'Enero',
    2  => 'Febrero',
    3  => 'Marzo',
    4  => 'Abril',
    5  => 'Mayo',
    6  => 'Junio',
    7  => 'Julio',
    8  => 'Agosto',
    9  => 'Septiembre',
    10 => 'Octubre',
    11 => 'Noviembre',
    12 => 'Diciembre'
];
?>

<div class="pagina-historial-alumna">

    <div class="historial-alumna-contenedor">

        <!-- ENCABEZADO -->

        <header class="encabezado-historial-alumna">

            <div class="encabezado-historial-texto">

                <span class="historial-alumna-etiqueta">
                    <i class="bi bi-wallet2"></i>
                    GESTIÓN DE MENSUALIDADES
                </span>

                <h1>Historial de pagos</h1>

                <p>
                    Consulta de mensualidades y situación financiera de la alumna.
                </p>

            </div>

            <a
                href="<?= base_url('mensualidades') ?>"
                class="btn-volver-historial"
            >
                <i class="bi bi-arrow-left"></i>
                Volver a mensualidades
            </a>

        </header>


        <!-- MENSAJES -->

        <?php if (session()->getFlashdata('success')): ?>

            <div class="alerta-historial alerta-historial-exito">
                <i class="bi bi-check-circle-fill"></i>
                <span><?= esc(session()->getFlashdata('success')) ?></span>
            </div>

        <?php endif; ?>


        <?php if (session()->getFlashdata('error')): ?>

            <div class="alerta-historial alerta-historial-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span><?= esc(session()->getFlashdata('error')) ?></span>
            </div>

        <?php endif; ?>


        <!-- DATOS DE LA ALUMNA -->

        <section class="ficha-alumna-historial">

            <div class="ficha-alumna-identidad">

                <div class="ficha-alumna-avatar">
                    <i class="bi bi-person"></i>
                </div>

                <div>
                    <span class="ficha-alumna-subtitulo">ALUMNA</span>
                    <h2><?= esc($nombreCompleto) ?></h2>
                    <p>
                        <i class="bi bi-book"></i>
                        <?= esc($alumna['nombre_curso']) ?>
                    </p>
                </div>

            </div>

            <div class="ficha-alumna-dato">

                <span>
                    <i class="bi bi-card-text"></i>
                    Cédula de identidad
                </span>

                <strong><?= esc($alumna['cedula']) ?></strong>

            </div>

        </section>


        <!-- RESUMEN FINANCIERO -->

        <section class="seccion-resumen-historial">

            <div class="titulo-seccion-historial">
                <div>
                    <h2>Resumen de mensualidades</h2>
                    <p>Estado general de las cuotas correspondientes a la alumna.</p>
                </div>
            </div>


            <div class="tarjetas-resumen-historial">

                <!-- TOTAL DE MENSUALIDADES -->

                <article class="tarjeta-historial tarjeta-historial-total">

                    <div class="tarjeta-historial-icono">
                        <i class="bi bi-calendar3"></i>
                    </div>

                    <div class="tarjeta-historial-contenido">
                        <span>Mensualidades</span>
                        <strong><?= esc($totalMensualidades) ?></strong>
                        <small>Febrero a noviembre</small>
                    </div>

                </article>


                <!-- PAGADAS -->

                <article class="tarjeta-historial tarjeta-historial-pagadas">

                    <div class="tarjeta-historial-icono">
                        <i class="bi bi-check-circle"></i>
                    </div>

                    <div class="tarjeta-historial-contenido">
                        <span>Pagadas</span>
                        <strong><?= esc($pagadas) ?></strong>
                        <small>Meses pagados</small>
                    </div>

                </article>


                <!-- PENDIENTES -->

                <article class="tarjeta-historial tarjeta-historial-pendientes">

                    <div class="tarjeta-historial-icono">
                        <i class="bi bi-clock-history"></i>
                    </div>

                    <div class="tarjeta-historial-contenido">
                        <span>Pendientes</span>
                        <strong><?= esc($pendientes) ?></strong>
                        <small>Meses restantes</small>
                    </div>

                </article>


                <!-- CUENTA PENDIENTE -->

                <article class="tarjeta-historial tarjeta-historial-deuda">

                    <div class="tarjeta-historial-icono">
                        <i class="bi bi-exclamation-circle"></i>
                    </div>

                    <div class="tarjeta-historial-contenido">
                        <span>Cuenta pendiente</span>

                        <strong class="monto-resumen-historial">
                            Gs. <?= number_format($cuentaPendiente, 0, ',', '.') ?>
                        </strong>

                        <small>Monto restante por pagar</small>
                    </div>

                </article>


                <!-- TOTAL PAGADO -->

                <article class="tarjeta-historial tarjeta-historial-recaudado">

                    <div class="tarjeta-historial-icono">
                        <i class="bi bi-cash-stack"></i>
                    </div>

                    <div class="tarjeta-historial-contenido">
                        <span>Total pagado</span>

                        <strong class="monto-resumen-historial">
                            Gs. <?= number_format($totalPagado, 0, ',', '.') ?>
                        </strong>

                        <small>Dinero abonado por la alumna</small>
                    </div>

                </article>

            </div>

        </section>


        <!-- HISTORIAL DE MENSUALIDADES -->

        <section class="panel-historial-mensualidades">

            <div class="encabezado-panel-historial">

                <div>
                    <span class="panel-historial-etiqueta">
                        REGISTRO DE CUOTAS
                    </span>

                    <h2>Historial de mensualidades</h2>

                    <p>
                        Consulta el estado de cada cuota y las acciones disponibles.
                    </p>
                </div>

                <div class="panel-historial-icono">
                    <i class="bi bi-receipt"></i>
                </div>

            </div>


            <div class="tabla-historial-contenedor">

                <table class="tabla-historial-mensualidades">

                    <thead>
                        <tr>
                            <th>Año</th>
                            <th>Mes</th>
                            <th>Monto</th>
                            <th>Vencimiento</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($mensualidades)): ?>

                        <?php foreach ($mensualidades as $mensualidad): ?>

                            <?php
                            $pago = $mensualidad['pago'] ?? null;

                            $pagoAnulado = (
                                $pago &&
                                $pago['estado'] === 'Anulado'
                            );

                            $pagoValido = (
                                $pago &&
                                $pago['estado'] === 'Pagado'
                            );

                            $nombreMes = $meses[$mensualidad['mes']] ?? 'Desconocido';
                            ?>

                            <tr>

                                <!-- AÑO -->

                                <td>
                                    <span class="dato-anio-historial">
                                        <?= esc($mensualidad['anio']) ?>
                                    </span>
                                </td>


                                <!-- MES -->

                                <td>
                                    <strong class="dato-mes-historial">
                                        <?= esc($nombreMes) ?>
                                    </strong>
                                </td>


                                <!-- MONTO -->

                                <td>
                                    <span class="dato-monto-historial">
                                        Gs. <?= number_format($mensualidad['monto'], 0, ',', '.') ?>
                                    </span>
                                </td>


                                <!-- VENCIMIENTO -->

                                <td>
                                    <span class="dato-vencimiento-historial">
                                        <i class="bi bi-calendar-event"></i>

                                        <?= date(
                                            'd/m/Y',
                                            strtotime($mensualidad['fecha_vencimiento'])
                                        ) ?>
                                    </span>
                                </td>


                                <!-- ESTADO -->

                                <td>

                                    <?php if ($pagoAnulado): ?>

                                        <span class="estado-historial estado-historial-anulado">
                                            <i class="bi bi-x-circle-fill"></i>
                                            Anulada
                                        </span>

                                        <?php if (!empty($pago['motivo_anulacion'])): ?>

                                            <span class="motivo-anulacion-historial">
                                                Motivo:
                                                <?= esc($pago['motivo_anulacion']) ?>
                                            </span>

                                        <?php endif; ?>


                                    <?php elseif (
                                        $mensualidad['estado'] === 'Pagada'
                                        && $pagoValido
                                    ): ?>

                                        <span class="estado-historial estado-historial-pagado">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Pagada
                                        </span>


                                    <?php elseif ($mensualidad['estado'] === 'Vencida'): ?>

                                        <span class="estado-historial estado-historial-vencido">
                                            <i class="bi bi-exclamation-circle-fill"></i>
                                            Vencida
                                        </span>


                                    <?php else: ?>

                                        <span class="estado-historial estado-historial-pendiente">
                                            <i class="bi bi-clock-fill"></i>
                                            Pendiente
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- ACCIONES -->

                                <td>

                                    <div class="acciones-historial-mensualidad">

                                        <?php if (
                                            $mensualidad['estado'] === 'Pagada'
                                            && $pagoValido
                                        ): ?>

                                            <a
                                                href="<?= base_url(
                                                    'mensualidades/editar/' .
                                                    $mensualidad['id_mensualidad']
                                                ) ?>"
                                                class="btn-editar-historial"
                                            >
                                                <i class="bi bi-pencil-square"></i>
                                                Editar
                                            </a>


                                            <button
                                                type="button"
                                                class="btn-anular-historial"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalAnular"
                                                data-id="<?= esc($mensualidad['id_mensualidad']) ?>"
                                                data-mes="<?= esc($nombreMes) ?>"
                                                data-anio="<?= esc($mensualidad['anio']) ?>"
                                            >
                                                <i class="bi bi-x-circle"></i>
                                                Anular
                                            </button>


                                        <?php elseif ($pagoAnulado): ?>

                                            <a
                                                href="<?= base_url(
                                                    'mensualidades/registrar/' .
                                                    $alumna['id_inscripcion']
                                                ) ?>"
                                                class="btn-registrar-pago-historial"
                                            >
                                                <i class="bi bi-cash-coin"></i>
                                                Registrar pago
                                            </a>


                                        <?php else: ?>

                                            <span class="sin-accion-historial">
                                                <i class="bi bi-dash-circle"></i>
                                                Sin pago registrado
                                            </span>

                                        <?php endif; ?>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6">

                                <div class="vacio-historial-mensualidades">

                                    <div class="vacio-historial-icono">
                                        <i class="bi bi-calendar2-x"></i>
                                    </div>

                                    <strong>Sin mensualidades registradas</strong>

                                    <p>
                                        Esta alumna todavía no tiene mensualidades para mostrar.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- NOTA INFORMATIVA -->

        <div class="nota-historial-mensualidades">
            <i class="bi bi-info-circle"></i>

            <span>
                Los pagos anulados se mantienen visibles en el historial para
                conservar el registro de las operaciones realizadas.
            </span>
        </div>

    </div>

</div>


<!-- MODAL PARA ANULAR PAGO -->

<div
    class="modal fade modal-anular-historial"
    id="modalAnular"
    tabindex="-1"
    aria-labelledby="modalAnularLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <div class="modal-titulo-anular">
                    <div class="modal-icono-anular">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>

                    <div>
                        <h5 class="modal-title" id="modalAnularLabel">
                            Anular pago
                        </h5>

                        <p>Confirmá los datos antes de continuar.</p>
                    </div>
                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar"
                ></button>

            </div>


            <form id="formAnular" method="post">

                <?= csrf_field() ?>

                <div class="modal-body">

                    <p class="texto-confirmacion-anular">
                        Estás por anular el pago correspondiente a:
                    </p>

                    <div class="mensualidad-seleccionada-anular">
                        <i class="bi bi-calendar2-check"></i>
                        <strong id="mensualidadSeleccionada"></strong>
                    </div>


                    <div class="campo-motivo-anular">

                        <label for="motivo_anulacion">
                            Motivo de la anulación
                            <span>*</span>
                        </label>

                        <textarea
                            name="motivo_anulacion"
                            id="motivo_anulacion"
                            rows="4"
                            maxlength="255"
                            required
                            placeholder="Ej.: Se registró una mensualidad por error."
                        ></textarea>

                        <small>
                            Indicá brevemente por qué se anula el pago.
                        </small>

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn-cancelar-anulacion"
                        data-bs-dismiss="modal"
                    >
                        Cancelar
                    </button>

                    <button type="submit" class="btn-confirmar-anulacion">
                        <i class="bi bi-x-circle"></i>
                        Sí, anular pago
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- BOOTSTRAP -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<!-- FUNCIONALIDAD DEL MODAL -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const modalAnular = document.getElementById('modalAnular');

    if (!modalAnular) {
        return;
    }

    modalAnular.addEventListener('show.bs.modal', function (event) {

        const boton = event.relatedTarget;

        const id = boton.getAttribute('data-id');
        const mes = boton.getAttribute('data-mes');
        const anio = boton.getAttribute('data-anio');

        document.getElementById('mensualidadSeleccionada').textContent =
            mes + ' de ' + anio;

        document.getElementById('formAnular').action =
            '<?= base_url('mensualidades/anular/') ?>' + id;

        document.getElementById('motivo_anulacion').value = '';

    });

});

</script>

</body>
</html>
