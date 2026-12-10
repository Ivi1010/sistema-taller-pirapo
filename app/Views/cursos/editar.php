<?php
$curso = $curso ?? [];
?>
<?= view('layouts/_head', ['titulo' => 'Editar nivel de curso']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Personas · Alumnas</span>
            <h1>Editar nivel de curso</h1>
            <p>Actualizá el nombre o descripción de este nivel para el registro de alumnas.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('cursos') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver a niveles
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <section class="tarjeta-sistema tarjeta-formulario-angosta">
        <div class="tarjeta-cabecera">
            <div class="tarjeta-icono"><i class="bi bi-pencil-square"></i></div>
            <div>
                <h2>Datos del nivel #<?= esc($curso['id_curso'] ?? '') ?></h2>
                <p>Los campos marcados con asterisco son obligatorios.</p>
            </div>
        </div>

        <form action="<?= base_url('cursos/actualizar/' . ($curso['id_curso'] ?? 0)) ?>" method="post">
            <?= csrf_field() ?>

            <div class="grid-formulario">
                <div class="campo-grupo campo-grupo-completo">
                    <label for="nombre_curso">Nombre del nivel de curso <span class="requerido">*</span></label>
                    <input type="text"
                           id="nombre_curso"
                           name="nombre_curso"
                           value="<?= esc(old('nombre_curso', $curso['nombre_curso'] ?? '')) ?>"
                           minlength="2"
                           maxlength="100"
                           placeholder="Ej.: Nivel Inicial, Nivel Intermedio, Confección Avanzada"
                           required>
                </div>

                <div class="campo-grupo campo-grupo-completo">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion"
                              name="descripcion"
                              rows="4"
                              maxlength="500"
                              placeholder="Breve referencia sobre este nivel de aprendizaje (opcional)"><?= esc(old('descripcion', $curso['descripcion'] ?? '')) ?></textarea>
                </div>
            </div>

            <div class="barra-acciones-form">
                <a href="<?= base_url('cursos') ?>" class="btn-taller btn-taller-suave">Cancelar</a>
                <button type="submit" class="btn-taller btn-taller-primario">
                    <i class="bi bi-check-circle"></i> Guardar cambios
                </button>
            </div>
        </form>
    </section>

<?= view('layouts/_pie') ?>
