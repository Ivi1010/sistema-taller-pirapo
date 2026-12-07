
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrar mensualidad</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <?= view('layouts/_barra_superior') ?>
    <?= view('layouts/_menu') ?>

<div class="pagina-nueva-mensualidad">

    <div class="encabezado-nueva-mensualidad">

        <div class="encabezado-icono-mensualidad">
            <i class="bi bi-calendar-plus"></i>
        </div>

        <div>
            <span class="etiqueta-seccion-mensualidad">GESTIÓN ACADÉMICA</span>
            <h1>Registrar mensualidad</h1>
            <p>Generá una nueva mensualidad para una alumna inscripta</p>
        </div>

    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alerta-error-mensualidad">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span><?= esc(session()->getFlashdata('error')) ?></span>
        </div>
    <?php endif; ?>


    <div class="tarjeta-nueva-mensualidad">

        <div class="cabecera-tarjeta-mensualidad">
            <div>
                <h2>Datos de la mensualidad</h2>
                <p>Completá los datos para generar el registro</p>
            </div>

            <span class="icono-tarjeta-mensualidad">
                <i class="bi bi-receipt"></i>
            </span>
        </div>


        <form action="<?= base_url('mensualidades/guardar') ?>" method="post">

            <?= csrf_field() ?>

            <div class="contenido-formulario-mensualidad">

                <!-- ALUMNA -->
                <div class="campo-nueva-mensualidad campo-completo-mensualidad">

                    <label for="id_inscripcion">
                        <i class="bi bi-person"></i>
                        Alumna
                        <span>*</span>
                    </label>

                    <select
                        name="id_inscripcion"
                        id="id_inscripcion"
                        required
                    >
                        <option value="">Seleccionar alumna</option>

                        <?php foreach ($alumnas as $alumna): ?>
                            <option value="<?= $alumna['id_inscripcion'] ?>">
                                <?= esc(
                                    $alumna['apellido'] . ', ' .
                                    $alumna['nombre'] .
                                    ' - ' .
                                    $alumna['nombre_curso']
                                ) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>

                    <small>Seleccioná la alumna a quien corresponde esta mensualidad.</small>

                </div>


                <!-- MES -->
                <div class="campo-nueva-mensualidad">

                    <label for="mes">
                        <i class="bi bi-calendar-month"></i>
                        Mes
                        <span>*</span>
                    </label>

                    <select name="mes" id="mes" required>

                        <option value="">Seleccionar mes</option>

                        <option value="1">Enero</option>
                        <option value="2">Febrero</option>
                        <option value="3">Marzo</option>
                        <option value="4">Abril</option>
                        <option value="5">Mayo</option>
                        <option value="6">Junio</option>
                        <option value="7">Julio</option>
                        <option value="8">Agosto</option>
                        <option value="9">Septiembre</option>
                        <option value="10">Octubre</option>
                        <option value="11">Noviembre</option>
                        <option value="12">Diciembre</option>

                    </select>

                </div>


                <!-- MONTO -->
                <div class="campo-nueva-mensualidad">

                    <label>
                        <i class="bi bi-cash-coin"></i>
                        Monto mensual
                    </label>

                    <div class="monto-fijo-mensualidad">
                        <span>Gs.</span>
                        <strong>10.000</strong>
                        <i class="bi bi-lock-fill"></i>
                    </div>

                    <small>Importe establecido para todas las alumnas.</small>

                </div>

            </div>


            <div class="nota-mensualidad">
                <i class="bi bi-info-circle"></i>
                <p>
                    Al registrar la mensualidad, se generará el registro correspondiente
                    para la alumna y el mes seleccionado.
                </p>
            </div>


            <div class="acciones-nueva-mensualidad">

                <a href="<?= base_url('mensualidades') ?>" class="boton-cancelar-mensualidad">
                    <i class="bi bi-arrow-left"></i>
                    Cancelar
                </a>

                <button type="submit" class="boton-guardar-mensualidad">
                    <i class="bi bi-check2-circle"></i>
                    Registrar mensualidad
                </button>

            </div>

        </form>

    </div>

    <div class="pie-nueva-mensualidad">
        <i class="bi bi-shield-check"></i>
        Verificá los datos antes de registrar la mensualidad.
    </div>

</div>

</body>
</html>
