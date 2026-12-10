<?php
$rolUsuario     = (string) (session()->get('rol') ?? '');
$puedeGestionar = in_array($rolUsuario, ['Administrador', 'Encargada de Alumnas'], true);
$cursos         = $cursos ?? [];
?>
<?= view('layouts/_head', ['titulo' => 'Niveles de curso']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Personas · Alumnas</span>
            <h1>Niveles de curso</h1>
            <p>Niveles formativos disponibles para asignar a cada alumna del taller (no corresponde a materias académicas).</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('personas') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver a Personas
            </a>
            <?php if ($puedeGestionar): ?>
                <a href="<?= base_url('cursos/nuevo') ?>" class="btn-taller btn-taller-primario">
                    <i class="bi bi-plus-circle"></i> Nuevo nivel de curso
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <section class="tarjeta-sistema">
        <div class="barra-filtros">
            <div class="buscador-caja">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search"
                       data-tabla-buscar="#tablaCursos"
                       placeholder="Buscar nivel por nombre o descripción..."
                       aria-label="Buscar nivel de curso">
            </div>
            <span class="badge-conteo"><?= count($cursos) ?> <?= count($cursos) === 1 ? 'nivel' : 'niveles' ?></span>
        </div>

        <?php if (!empty($cursos)): ?>
            <div class="tabla-contenedor">
                <table class="tabla-sistema" id="tablaCursos">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nivel de curso</th>
                            <th>Descripción</th>
                            <?php if ($puedeGestionar): ?>
                                <th class="centro">Acciones</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cursos as $curso): ?>
                            <tr data-fila-dato
                                data-busqueda="<?= esc(mb_strtolower(($curso['nombre_curso'] ?? '') . ' ' . ($curso['descripcion'] ?? ''), 'UTF-8')) ?>">
                                <td class="id-registro">#<?= esc($curso['id_curso']) ?></td>
                                <td><strong><?= esc($curso['nombre_curso']) ?></strong></td>
                                <td>
                                    <?= !empty($curso['descripcion'])
                                        ? esc($curso['descripcion'])
                                        : '<span class="texto-suave">Sin descripción registrada</span>' ?>
                                </td>
                                <?php if ($puedeGestionar): ?>
                                    <td>
                                        <div class="acciones-fila centro">
                                            <a href="<?= base_url('cursos/editar/' . $curso['id_curso']) ?>"
                                               class="btn-taller btn-taller-suave btn-taller-sm"
                                               title="Editar nivel de curso">
                                                <i class="bi bi-pencil"></i> Editar
                                            </a>
                                        </div>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="estado-vacio fila-oculta" data-vacio-para="#tablaCursos">
                <i class="bi bi-search"></i>
                <p>No se encontraron niveles de curso con ese criterio de búsqueda.</p>
            </div>
        <?php else: ?>
            <div class="estado-vacio">
                <i class="bi bi-journal-bookmark"></i>
                <p>Todavía no hay niveles de curso registrados en el taller.</p>
                <?php if ($puedeGestionar): ?>
                    <a href="<?= base_url('cursos/nuevo') ?>" class="btn-taller btn-taller-primario">
                        <i class="bi bi-plus-circle"></i> Registrar primer nivel
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>

<?= view('layouts/_pie') ?>
