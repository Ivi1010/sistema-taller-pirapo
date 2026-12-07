
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mensualidades - Taller de Confección</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
</head>

<body>
    <?= view('layouts/_barra_superior') ?>
    <?= view('layouts/_menu') ?>

<?php
$totalAlumnas = !empty($alumnas) ? count($alumnas) : 0;
?>

<div class="pagina-mensualidades">

    <div class="mensualidades-contenedor">

        <!-- ENCABEZADO -->

        <header class="encabezado-mensualidades">

            <div class="encabezado-mensualidades-texto">

                <span class="mensualidades-etiqueta">
                    <i class="bi bi-wallet2"></i>
                    GESTIÓN ACADÉMICA Y FINANCIERA
                </span>

                <h1>Mensualidades</h1>

                <p>
                    Administración y seguimiento de los pagos de las alumnas inscritas.
                </p>

            </div>
<a href="<?= base_url('inicio') ?>" class="boton-volver-inicio-mensualidades">
    <i class="bi bi-house-door"></i>
    Volver al inicio
</a>
            <div class="mensualidades-icono-principal">
                <i class="bi bi-calendar2-check"></i>
            </div>

        </header>


        <!-- RESUMEN -->

        <section class="resumen-mensualidades">

            <div class="tarjeta-resumen-mensualidades">

                <div class="resumen-mensualidades-icono">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <span>Alumnas inscritas</span>
                    <strong><?= $totalAlumnas ?></strong>
                    <small>Con inscripción activa</small>
                </div>

            </div>

            <div class="tarjeta-resumen-mensualidades tarjeta-resumen-descripcion">

                <div class="resumen-mensualidades-icono resumen-icono-secundario">
                    <i class="bi bi-cash-coin"></i>
                </div>

                <div>
                    <span>Control de cuotas</span>
                    <strong>Mensualidades</strong>
                    <small>Consulta y registro de pagos</small>
                </div>

            </div>

        </section>


        <!-- MENSAJES -->

        <?php if (session()->getFlashdata('success')): ?>

            <div class="alerta-mensualidades alerta-mensualidades-exito">
                <i class="bi bi-check-circle-fill"></i>
                <span><?= esc(session()->getFlashdata('success')) ?></span>
            </div>

        <?php endif; ?>


        <?php if (session()->getFlashdata('error')): ?>

            <div class="alerta-mensualidades alerta-mensualidades-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span><?= esc(session()->getFlashdata('error')) ?></span>
            </div>

        <?php endif; ?>


        <!-- PANEL PRINCIPAL -->

        <section class="panel-listado-mensualidades">

            <div class="encabezado-panel-mensualidades">

                <div>
                    <h2>Alumnas inscritas</h2>
                    <p>Seleccioná una alumna para consultar o registrar sus mensualidades.</p>
                </div>

                <span class="contador-alumnas-mensualidades">
                    <i class="bi bi-person-check"></i>
                    <?= $totalAlumnas ?> alumnas
                </span>

            </div>


            <!-- BUSCADOR -->

            <div class="buscador-mensualidades">

                <i class="bi bi-search"></i>

                <input
                    type="text"
                    id="buscador"
                    placeholder="Buscar por nombre, apellido o cédula..."
                    autocomplete="off"
                >

                <span class="buscador-ayuda">Buscar alumna</span>

            </div>


            <!-- TABLA -->

            <div class="tabla-mensualidades-contenedor">

                <table class="tabla-mensualidades">

                    <thead>
                        <tr>
                            <th>Alumna</th>
                            <th>Cédula</th>
                            <th>Curso</th>
                            <th class="columna-acciones-mensualidades">Acciones</th>
                        </tr>
                    </thead>

                    <tbody id="tablaAlumnas">

                    <?php if (!empty($alumnas)): ?>

                        <?php foreach ($alumnas as $alumna): ?>

                            <tr>

                                <td>
                                    <div class="identidad-alumna-mensualidades">

                                        <div class="avatar-alumna-mensualidades">
                                            <i class="bi bi-person"></i>
                                        </div>

                                        <strong>
                                            <?= esc($alumna['nombre'] . ' ' . $alumna['apellido']) ?>
                                        </strong>

                                    </div>
                                </td>

                                <td>
                                    <span class="cedula-alumna-mensualidades">
                                        <?= esc($alumna['cedula']) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="curso-alumna-mensualidades">
                                        <i class="bi bi-book"></i>
                                        <?= esc($alumna['nombre_curso']) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="acciones-alumna-mensualidades">

                                        <a
                                            href="<?= base_url('mensualidades/alumna/' . $alumna['id_inscripcion']) ?>"
                                            class="btn-ver-pagos-mensualidades"
                                        >
                                            <i class="bi bi-eye"></i>
                                            Ver pagos
                                        </a>

                                        <a
                                            href="<?= base_url('mensualidades/registrar/' . $alumna['id_inscripcion']) ?>"
                                            class="btn-registrar-mensualidad"
                                        >
                                            <i class="bi bi-plus-circle"></i>
                                            Registrar
                                        </a>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                        <tr id="filaSinResultados" class="fila-sin-resultados-mensualidades">
                            <td colspan="4">
                                <i class="bi bi-search"></i>
                                No se encontraron alumnas con ese criterio de búsqueda.
                            </td>
                        </tr>

                    <?php else: ?>

                        <tr>
                            <td colspan="4">
                                <div class="estado-vacio-mensualidades">
                                    <div class="estado-vacio-icono">
                                        <i class="bi bi-people"></i>
                                    </div>

                                    <strong>No hay alumnas inscritas</strong>

                                    <p>
                                        Todavía no hay alumnas con inscripción activa para consultar sus mensualidades.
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

        <div class="nota-mensualidades">
            <i class="bi bi-info-circle"></i>
            <span>
                Desde esta sección podés consultar el historial de pagos de cada alumna
                y registrar nuevas mensualidades.
            </span>
        </div>

    </div>

</div>


<!-- BUSCADOR -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    const buscador = document.getElementById('buscador');
    const tabla = document.getElementById('tablaAlumnas');
    const filaSinResultados = document.getElementById('filaSinResultados');

    if (!buscador || !tabla) {
        return;
    }

    buscador.addEventListener('input', function () {

        const texto = this.value.toLowerCase().trim();

        const filas = tabla.querySelectorAll('tr:not(#filaSinResultados)');
        let coincidencias = 0;

        filas.forEach(function (fila) {

            const contenido = fila.textContent.toLowerCase();
            const coincide = contenido.includes(texto);

            fila.style.display = coincide ? '' : 'none';

            if (coincide) {
                coincidencias++;
            }

        });

        if (filaSinResultados) {
            filaSinResultados.style.display =
                coincidencias === 0 && filas.length > 0 ? 'table-row' : 'none';
        }

    });

});
</script>

</body>
</html>
