<?php
$persona            = $persona ?? [];
$roles              = $roles ?? [];
$rolesPersona       = $rolesPersona ?? [];
$cursos             = $cursos ?? [];
$inscripcion        = $inscripcion ?? null;
$rolUsuario         = (string) (session()->get('rol') ?? '');
$esAdmin            = ($rolUsuario === 'Administrador');
$esEncargadaAlumnas = ($rolUsuario === 'Encargada de Alumnas');
$esEncargadaVentas  = ($rolUsuario === 'Encargada de Ventas');
$puedeElegirTipo    = ($esAdmin || $esEncargadaVentas);
$rolAlumnaId        = '';
$rolClienteId       = '';

foreach ($roles as $r) {
    $nombreRolLower = strtolower((string) $r['nombre_rol']);
    if ($nombreRolLower === 'alumna') {
        $rolAlumnaId = (string) $r['id_rol'];
    } elseif ($nombreRolLower === 'cliente') {
        $rolClienteId = (string) $r['id_rol'];
    }
}

$tipoActual = old('tipo_persona', $persona['tipo_persona'] ?? 'Fisica');
$rolesIdsDb = (!empty($rolesPersona) && is_array(reset($rolesPersona)))
    ? array_column($rolesPersona, 'id_rol')
    : $rolesPersona;
$rolesAct   = old('roles') !== null ? (array) old('roles') : $rolesIdsDb;
$estadoAct  = old('estado', $persona['estado'] ?? 'Activo');
$cursoAct   = old('id_curso', $inscripcion['id_curso'] ?? '');
$fechaIns   = old('fecha_inscripcion', $inscripcion['fecha_inscripcion'] ?? date('Y-m-d'));
?>
<?= view('layouts/_head', ['titulo' => 'Editar persona']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Taller y Formación</span>
            <h1>Editar persona</h1>
            <p>Actualizá los datos personales, roles asignados o inscripción vigente.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('personas') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <section class="tarjeta-sistema">
        <form action="<?= base_url('personas/actualizar/' . $persona['id_persona']) ?>"
              method="post"
              id="formPersona"
              data-rol-alumna-id="<?= esc($rolAlumnaId) ?>">
            <?= csrf_field() ?>

            <div class="grid-formulario mb-4">
                <div class="campo-grupo">
                    <label for="tipo_persona">Tipo de persona <span class="requerido">*</span></label>
                    <?php if ($puedeElegirTipo): ?>
                        <select id="tipo_persona" name="tipo_persona" required>
                            <option value="Fisica" <?= $tipoActual === 'Fisica' ? 'selected' : '' ?>>Persona Física</option>
                            <option value="Juridica" <?= $tipoActual === 'Juridica' ? 'selected' : '' ?>>Persona Jurídica</option>
                        </select>
                    <?php else: ?>
                        <input type="hidden" id="tipo_persona" name="tipo_persona" value="<?= esc($tipoActual) ?>">
                        <input type="text" value="<?= $tipoActual === 'Juridica' ? 'Persona Jurídica' : 'Persona Física' ?>" readonly>
                    <?php endif; ?>
                </div>

                <div class="campo-grupo">
                    <label for="estado">Estado <span class="requerido">*</span></label>
                    <select id="estado" name="estado" required>
                        <option value="Activo" <?= $estadoAct === 'Activo' ? 'selected' : '' ?>>Activo</option>
                        <option value="Inactivo" <?= $estadoAct === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
                    </select>
                </div>
            </div>

            <div id="bloquePersonaFisica" class="grid-formulario mb-4" <?= $tipoActual === 'Juridica' ? 'hidden' : '' ?>>
                <div class="campo-grupo">
                    <label for="nombre">Nombre <span class="requerido">*</span></label>
                    <input type="text" id="nombre" name="nombre" value="<?= esc(old('nombre', $persona['nombre'] ?? '')) ?>" maxlength="100">
                </div>

                <div class="campo-grupo">
                    <label for="apellido">Apellido <span class="requerido">*</span></label>
                    <input type="text" id="apellido" name="apellido" value="<?= esc(old('apellido', $persona['apellido'] ?? '')) ?>" maxlength="100">
                </div>

                <div class="campo-grupo">
                    <label for="cedula">Cédula de identidad <span class="requerido">*</span></label>
                    <input type="text" id="cedula" name="cedula" value="<?= esc(old('cedula', $persona['cedula'] ?? '')) ?>" maxlength="30">
                </div>
            </div>

            <div id="bloquePersonaJuridica" class="grid-formulario mb-4" <?= $tipoActual === 'Juridica' ? '' : 'hidden' ?>>
                <div class="campo-grupo">
                    <label for="razon_social">Razón social <span class="requerido">*</span></label>
                    <input type="text" id="razon_social" name="razon_social" value="<?= esc(old('razon_social', $persona['razon_social'] ?? '')) ?>" maxlength="150">
                </div>

                <div class="campo-grupo">
                    <label for="ruc">RUC <span class="requerido">*</span></label>
                    <input type="text" id="ruc" name="ruc" value="<?= esc(old('ruc', $persona['ruc'] ?? '')) ?>" maxlength="30">
                </div>
            </div>

            <div class="grid-formulario mb-4">
                <div class="campo-grupo">
                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" value="<?= esc(old('telefono', $persona['telefono'] ?? '')) ?>" maxlength="30">
                </div>

                <div class="campo-grupo">
                    <label for="direccion">Dirección</label>
                    <input type="text" id="direccion" name="direccion" value="<?= esc(old('direccion', $persona['direccion'] ?? '')) ?>" maxlength="200">
                </div>
            </div>

            <?php if ($esAdmin): ?>
                <div class="mb-4">
                    <h3 class="subtitulo-bloque">Roles en el taller <span class="requerido">*</span></h3>
                    <div class="opciones-roles">
                        <?php foreach ($roles as $rol): ?>
                            <?php
                            $idRol   = (string) $rol['id_rol'];
                            $checked = in_array($idRol, array_map('strval', $rolesAct), true);
                            ?>
                            <label class="opcion-rol-card <?= $checked ? 'seleccionada' : '' ?>">
                                <input type="checkbox"
                                       class="js-rol-checkbox"
                                       name="roles[]"
                                       value="<?= esc($idRol) ?>"
                                       data-nombre-rol="<?= esc($rol['nombre_rol']) ?>"
                                       <?= $checked ? 'checked' : '' ?>>
                                <span><?= esc($rol['nombre_rol']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <input type="hidden" name="roles[]" value="<?= esc($esEncargadaVentas ? $rolClienteId : $rolAlumnaId) ?>">
            <?php endif; ?>

            <div id="bloqueInscripcionAlumna" class="tarjeta-interna mb-4"<?= $esEncargadaVentas ? ' hidden' : '' ?>>
                <h3 class="subtitulo-bloque"><i class="bi bi-layers"></i> Nivel de curso de la alumna</h3>
                <div class="grid-formulario">
                    <div class="campo-grupo">
                        <label for="id_curso">Nivel de curso <span class="requerido">*</span></label>
                        <select id="id_curso" name="id_curso">
                            <option value="">Seleccionar nivel de curso...</option>
                            <?php foreach ($cursos as $curso): ?>
                                <option value="<?= esc($curso['id_curso']) ?>"
                                    <?= (string) $cursoAct === (string) $curso['id_curso'] ? 'selected' : '' ?>>
                                    <?= esc($curso['nombre_curso']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="campo-grupo">
                        <label for="fecha_inscripcion">Fecha de inscripción <span class="requerido">*</span></label>
                        <input type="date" id="fecha_inscripcion" name="fecha_inscripcion" value="<?= esc($fechaIns) ?>">
                    </div>
                </div>
            </div>

            <div class="barra-acciones-form">
                <a href="<?= base_url('personas') ?>" class="btn-taller btn-taller-suave">Cancelar</a>
                <button type="submit" class="btn-taller btn-taller-primario">
                    <i class="bi bi-check-circle"></i> Guardar cambios
                </button>
            </div>
        </form>
    </section>

<?= view('layouts/_pie', ['extraJs' => ['assets/js/modulos.js']]) ?>
