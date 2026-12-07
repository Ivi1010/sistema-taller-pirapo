
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar pago - Taller de Confección</title>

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
$nombreCompleto = trim(
    $mensualidad['nombre'] . ' ' . $mensualidad['apellido']
);

$meses = [
    2  => 'Febrero',
    3  => 'Marzo',
    4  => 'Abril',
    5  => 'Mayo',
    6  => 'Junio',
    7  => 'Julio',
    8  => 'Agosto',
    9  => 'Septiembre',
    10 => 'Octubre',
    11 => 'Noviembre'
];

$anioActual = (int) date('Y');
?>

<div class="pagina-editar-mensualidad">

    <div class="editar-mensualidad-contenedor">

        <!-- ENCABEZADO -->

        <header class="encabezado-editar-mensualidad">

            <div>
                <span class="editar-mensualidad-etiqueta">
                    <i class="bi bi-wallet2"></i>
                    GESTIÓN DE MENSUALIDADES
                </span>

                <h1>Editar pago</h1>

                <p>
                    Modificá los datos del registro de mensualidad de la alumna.
                </p>
            </div>

            <div class="editar-mensualidad-icono">
                <i class="bi bi-pencil-square"></i>
            </div>

        </header>


        <!-- MENSAJE DE ERROR -->

        <?php if (session()->getFlashdata('error')): ?>

            <div class="alerta-editar-mensualidad">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span>
                    <?= esc(session()->getFlashdata('error')) ?>
                </span>
            </div>

        <?php endif; ?>


        <!-- CONTENIDO -->

        <div class="contenido-editar-mensualidad">

            <!-- INFORMACIÓN DE LA ALUMNA -->

            <section class="ficha-editar-mensualidad">

                <div class="ficha-editar-icono">
                    <i class="bi bi-person"></i>
                </div>

                <div class="ficha-editar-datos">

                    <span class="ficha-editar-etiqueta">
                        REGISTRO DE LA ALUMNA
                    </span>

                    <h2><?= esc($nombreCompleto) ?></h2>

                    <div class="ficha-editar-curso">
                        <i class="bi bi-book"></i>
                        <?= esc($mensualidad['nombre_curso']) ?>
                    </div>

                </div>

                <div class="ficha-editar-identificador">
                    <span>N.º de mensualidad</span>
                    <strong>
                        <?= esc($mensualidad['id_mensualidad']) ?>
                    </strong>
                </div>

            </section>


            <!-- FORMULARIO -->

            <section class="panel-editar-mensualidad">

                <div class="encabezado-panel-editar">

                    <div>
                        <span>DATOS DEL REGISTRO</span>
                        <h2>Información del pago</h2>
                        <p>
                            Revisá y actualizá los campos correspondientes.
                        </p>
                    </div>

                    <i class="bi bi-file-earmark-text"></i>

                </div>


                <form
                    action="<?= base_url(
                        'mensualidades/actualizar/' .
                        $mensualidad['id_mensualidad']
                    ) ?>"
                    method="post"
                >

                    <?= csrf_field() ?>

                    <div class="formulario-editar-contenido">

                        <!-- PERÍODO -->

                        <div class="subtitulo-formulario-editar">
                            <i class="bi bi-calendar3"></i>
                            <span>Período de la mensualidad</span>
                        </div>


                        <div class="campos-editar-grid">

                            <!-- AÑO -->

                            <div class="campo-editar-mensualidad">

                                <label for="anio">
                                    Año del pago
                                    <span>*</span>
                                </label>

                                <div class="campo-editar-input-icono">
                                    <i class="bi bi-calendar-event"></i>

                                    <select
                                        name="anio"
                                        id="anio"
                                        required
                                    >

                                        <?php for (
                                            $anio = $anioActual - 2;
                                            $anio <= $anioActual + 3;
                                            $anio++
                                        ): ?>

                                            <option
                                                value="<?= $anio ?>"
                                                <?= $anio == $mensualidad['anio']
                                                    ? 'selected'
                                                    : '' ?>
                                            >
                                                <?= $anio ?>
                                            </option>

                                        <?php endfor; ?>

                                    </select>
                                </div>

                            </div>


                            <!-- MES -->

                            <div class="campo-editar-mensualidad">

                                <label for="mes">
                                    Mes que está pagando
                                    <span>*</span>
                                </label>

                                <div class="campo-editar-input-icono">
                                    <i class="bi bi-calendar-month"></i>

                                    <select
                                        name="mes"
                                        id="mes"
                                        required
                                    >

                                        <?php foreach (
                                            $meses as $numero => $nombre
                                        ): ?>

                                            <option
                                                value="<?= $numero ?>"
                                                <?= $numero == $mensualidad['mes']
                                                    ? 'selected'
                                                    : '' ?>
                                            >
                                                <?= esc($nombre) ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>
                                </div>

                            </div>

                        </div>


                        <!-- MONTO -->

                        <div class="subtitulo-formulario-editar subtitulo-editar-separado">
                            <i class="bi bi-cash-coin"></i>
                            <span>Importe de la mensualidad</span>
                        </div>


                        <div class="campo-editar-mensualidad campo-monto-editar">

                            <label for="monto">
                                Monto de la mensualidad
                                <span>*</span>
                            </label>

                            <div class="campo-monto-contenedor">
                                <span>Gs.</span>

                                <input
                                    type="number"
                                    name="monto"
                                    id="monto"
                                    value="<?= esc($mensualidad['monto']) ?>"
                                    min="1"
                                    step="1"
                                    required
                                >
                            </div>

                            <small>
                                <i class="bi bi-info-circle"></i>
                                Monto registrado para esta mensualidad.
                            </small>

                        </div>


                        <!-- DATOS AUTOMÁTICOS -->

                        <div class="subtitulo-formulario-editar subtitulo-editar-separado">
                            <i class="bi bi-lock"></i>
                            <span>Información de consulta</span>
                        </div>


                        <div class="campos-editar-grid">

                            <!-- VENCIMIENTO -->

                            <div class="campo-editar-mensualidad campo-solo-lectura">

                                <label>
                                    Fecha de vencimiento
                                </label>

                                <div class="campo-editar-input-icono">
                                    <i class="bi bi-calendar-check"></i>

                                    <input
                                        type="text"
                                        value="<?= date(
                                            'd/m/Y',
                                            strtotime($mensualidad['fecha_vencimiento'])
                                        ) ?>"
                                        readonly
                                    >
                                </div>

                                <small>
                                    Se determina automáticamente según el mes.
                                </small>

                            </div>


                            <!-- ESTADO -->

                            <div class="campo-editar-mensualidad campo-solo-lectura">

                                <label>
                                    Estado actual
                                </label>

                                <div class="campo-editar-input-icono">
                                    <i class="bi bi-info-circle"></i>

                                    <input
                                        type="text"
                                        value="<?= esc($mensualidad['estado']) ?>"
                                        readonly
                                    >
                                </div>

                                <small>
                                    El estado no se modifica desde este formulario.
                                </small>

                            </div>

                        </div>


                        <!-- FECHA DEL PAGO -->

                        <div class="subtitulo-formulario-editar subtitulo-editar-separado">
                            <i class="bi bi-calendar2-check"></i>
                            <span>Fecha de realización del pago</span>
                        </div>


                        <div class="campo-editar-mensualidad campo-fecha-pago-editar">

                            <label for="fecha_pago">
                                Fecha en que realizó el pago
                                <span>*</span>
                            </label>

                            <div class="campo-editar-input-icono">
                                <i class="bi bi-calendar-date"></i>

                                <input
                                    type="date"
                                    name="fecha_pago"
                                    id="fecha_pago"
                                    value="<?= esc($pago['fecha_pago']) ?>"
                                    required
                                >
                            </div>

                            <small>
                                Indicá la fecha en que se efectuó el pago.
                            </small>

                        </div>

                    </div>


                    <!-- ACCIONES -->

                    <div class="acciones-editar-mensualidad">

                        <a
                            href="<?= base_url(
                                'mensualidades/alumna/' .
                                $mensualidad['id_inscripcion']
                            ) ?>"
                            class="btn-cancelar-editar-mensualidad"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Cancelar
                        </a>

                        <button
                            type="submit"
                            class="btn-guardar-editar-mensualidad"
                        >
                            <i class="bi bi-check2-circle"></i>
                            Guardar cambios
                        </button>

                    </div>

                </form>

            </section>

        </div>

    </div>

</div>

</body>
</html>
