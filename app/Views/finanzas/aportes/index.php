
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Aportes municipales | Taller de Confección</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <?= view('layouts/_barra_superior') ?>
    <?= view('layouts/_menu') ?>

<div class="contenedor pagina-aportes">

    <!-- ENCABEZADO -->
    <div class="encabezado-aportes">

        <div>
            <span class="subtitulo-aportes">
                <i class="bi bi-bank"></i>
                GESTIÓN FINANCIERA
            </span>

            <h2>Aportes municipales</h2>

            <p>
                Consulta y registro de los aportes económicos recibidos por el taller.
            </p>
        </div>
<a href="<?= base_url('inicio') ?>" class="boton-cancelar-aporte">
    <i class="bi bi-arrow-left"></i>
    Volver al inicio
</a>
        <div class="icono-encabezado-aportes">
            <i class="bi bi-building"></i>
        </div>

    </div>

    <!-- MENSAJE -->
    <?php if (session()->getFlashdata('mensaje')): ?>
        <div class="mensaje-aportes">
            <i class="bi bi-check-circle-fill"></i>
            <span><?= esc(session()->getFlashdata('mensaje')) ?></span>
        </div>
    <?php endif; ?>

    <!-- RESUMEN -->
    <section class="resumen-aportes">

        <div class="tarjeta-resumen-aportes">

            <div class="resumen-aportes-icono">
                <i class="bi bi-cash-stack"></i>
            </div>

            <div class="resumen-aportes-contenido">
                <span class="resumen-aportes-etiqueta">
                    TOTAL DE APORTES REGISTRADOS
                </span>

                <strong>
                    Gs. <?= number_format((float) $totalAportes, 0, ',', '.') ?>
                </strong>

                <small>Importe acumulado de los aportes municipales.</small>
            </div>

        </div>

        <div class="tarjeta-resumen-aportes tarjeta-cantidad-aportes">

            <div class="resumen-aportes-icono">
                <i class="bi bi-journal-check"></i>
            </div>

            <div class="resumen-aportes-contenido">
                <span class="resumen-aportes-etiqueta">
                    CANTIDAD DE REGISTROS
                </span>

                <strong>
                    <?= esc((string) $cantidadAportes) ?>
                </strong>

                <small>Total de aportes registrados en el sistema.</small>
            </div>

        </div>

    </section>

    <!-- ACCIÓN PRINCIPAL -->
    <div class="acciones-aportes">

        <div>
            <h3>Historial de aportes</h3>
            <p>Consulta los fondos recibidos por el taller.</p>
        </div>

        <a href="<?= base_url('finanzas/aportes/crear') ?>" class="boton-nuevo-aporte">
            <i class="bi bi-plus-circle"></i>
            Registrar aporte
        </a>

    </div>

    <!-- TABLA -->
    <section class="tabla-aportes-contenedor">

        <div class="tabla-aportes-encabezado">
            <div>
                <h4>Registros de aportes municipales</h4>
                <p>Detalle de los importes y fechas registrados.</p>
            </div>

            <span class="tabla-aportes-icono">
                <i class="bi bi-list-ul"></i>
            </span>
        </div>

        <div class="tabla-aportes-scroll">

            <table class="tabla-aportes">

                <thead>
                    <tr>
                        <th>N.º</th>
                        <th>Fecha de aporte</th>
                        <th>Monto recibido</th>
                        <th>Descripción</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($aportes)): ?>

                        <?php foreach ($aportes as $aporte): ?>

                            <tr>
                                <td>
                                    <span class="numero-aporte">
                                        #<?= esc($aporte['id_aporte']) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="fecha-aporte">
                                        <i class="bi bi-calendar3"></i>
                                        <?= date('d/m/Y', strtotime($aporte['fecha_aporte'])) ?>
                                    </div>
                                </td>

                                <td>
                                    <strong class="monto-aporte">
                                        Gs. <?= number_format((float) $aporte['monto'], 0, ',', '.') ?>
                                    </strong>
                                </td>

                                <td>
                                    <span class="descripcion-aporte">
                                        <?= esc($aporte['descripcion'] ?? 'Sin descripción') ?>
                                    </span>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4">
                                <div class="sin-aportes">
                                    <span class="sin-aportes-icono">
                                        <i class="bi bi-inbox"></i>
                                    </span>

                                    <strong>No hay aportes registrados</strong>

                                    <p>
                                        Cuando se registren aportes municipales,
                                        aparecerán en este historial.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

    <!-- NOTA -->
    <div class="nota-aportes">
        <i class="bi bi-info-circle"></i>

        <p>
            Los registros corresponden a los aportes económicos recibidos
            de la Municipalidad y almacenados en el sistema.
        </p>
    </div>

</div>

</body>
</html>
