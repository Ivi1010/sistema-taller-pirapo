<?php
$alumnas        = $alumnas ?? [];
$rolUsuario     = (string) (session()->get('rol') ?? '');
$puedeGestionar = in_array($rolUsuario, ['Administrador', 'Encargada de Alumnas'], true);
?>
<?= view('layouts/_head', ['titulo' => 'Mensualidades']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Taller y Formación</span>
            <h1>Control de mensualidades</h1>
            <p>Seleccioná una alumna con inscripción activa para consultar su estado de cuenta<?= $puedeGestionar ? ' o registrar pagos' : '' ?>.</p>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <section class="tarjeta-sistema">
        <div class="barra-filtros">
            <div class="buscador-caja">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search"
                       data-tabla-buscar="#tablaAlumnas"
                       placeholder="Buscar alumna por nombre, apellido, cédula o curso..."
                       aria-label="Buscar alumna">
            </div>
            <span class="badge-conteo"><?= count($alumnas) ?> <?= count($alumnas) === 1 ? 'alumna activa' : 'alumnas activas' ?></span>
        </div>

        <?php if (!empty($alumnas)): ?>
            <div class="tabla-contenedor">
                <table class="tabla-sistema" id="tablaAlumnas">
                    <thead>
                        <tr>
                            <th>Alumna</th>
                            <th>Cédula</th>
                            <th>Nivel de curso</th>
                            <th class="centro">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($alumnas as $alumna): ?>
                            <?php
                            $nombreCompleto = trim((string) (($alumna['apellido'] ?? '') . ', ' . ($alumna['nombre'] ?? '')));
                            $busq = mb_strtolower(($alumna['nombre'] ?? '') . ' ' . ($alumna['apellido'] ?? '') . ' ' . ($alumna['cedula'] ?? '') . ' ' . ($alumna['nombre_curso'] ?? ''), 'UTF-8');
                            ?>
                            <tr data-fila-dato data-busqueda="<?= esc($busq) ?>">
                                <td><strong><?= esc($nombreCompleto) ?></strong></td>
                                <td class="texto-mono"><?= esc($alumna['cedula'] ?? '—') ?></td>
                                <td>
                                    <span class="estado-badge estado-rosa"><?= esc($alumna['nombre_curso'] ?? 'Sin curso') ?></span>
                                </td>
                                <td>
                                    <div class="acciones-fila centro">
                                        <a href="<?= base_url('mensualidades/alumna/' . $alumna['id_inscripcion']) ?>"
                                           class="btn-taller btn-taller-suave btn-taller-sm">
                                            <i class="bi bi-eye"></i> Estado de cuenta
                                        </a>
                                        <?php if ($puedeGestionar): ?>
                                            <a href="<?= base_url('mensualidades/registrar/' . $alumna['id_inscripcion']) ?>"
                                               class="btn-taller btn-taller-primario btn-taller-sm">
                                                <i class="bi bi-cash-coin"></i> Registrar pago
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="estado-vacio fila-oculta" data-vacio-para="#tablaAlumnas">
                <i class="bi bi-search"></i>
                <p>No se encontraron alumnas con ese criterio de búsqueda.</p>
            </div>
        <?php else: ?>
            <div class="estado-vacio">
                <i class="bi bi-calendar2-check"></i>
                <p>No hay alumnas con inscripción activa en este momento.</p>
                <a href="<?= base_url('personas/nueva') ?>" class="btn-taller btn-taller-primario">
                    <i class="bi bi-person-plus"></i> Inscribir alumna
                </a>
            </div>
        <?php endif; ?>
    </section>

<?= view('layouts/_pie') ?>
