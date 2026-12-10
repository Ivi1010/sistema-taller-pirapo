<?php
$usuario = $usuario ?? [];
$roles   = $roles ?? [];
$idUsr   = (int) ($usuario['id_usuario'] ?? 0);
?>
<?= view('layouts/_head', ['titulo' => 'Editar usuario']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Administración</span>
            <h1>Editar usuario</h1>
            <p>Actualizá el nombre de usuario, el rol asignado o el estado de acceso.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('usuarios/restablecer/' . $idUsr) ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-key"></i> Restablecer contraseña
            </a>
            <a href="<?= base_url('usuarios') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <section class="tarjeta-sistema tarjeta-formulario-angosta">
        <div class="tarjeta-cabecera">
            <div class="tarjeta-icono"><i class="bi bi-person-gear"></i></div>
            <div>
                <h2>Cuenta #<?= esc($idUsr) ?> · <?= esc($usuario['nombre_usuario'] ?? '') ?></h2>
                <p>El sistema protege automáticamente al último Administrador activo.</p>
            </div>
        </div>

        <form action="<?= base_url('usuarios/actualizar/' . $idUsr) ?>" method="post">
            <?= csrf_field() ?>

            <div class="grid-formulario">
                <div class="campo-grupo campo-grupo-completo">
                    <label for="nombre_usuario">Nombre de usuario <span class="requerido">*</span></label>
                    <input type="text"
                           id="nombre_usuario"
                           name="nombre_usuario"
                           value="<?= esc(old('nombre_usuario', $usuario['nombre_usuario'] ?? '')) ?>"
                           minlength="4"
                           maxlength="50"
                           required>
                </div>

                <div class="campo-grupo">
                    <label for="id_rol_acceso">Rol de acceso <span class="requerido">*</span></label>
                    <select id="id_rol_acceso" name="id_rol_acceso" required>
                        <option value="">Seleccionar rol...</option>
                        <?php foreach ($roles as $rol): ?>
                            <?php $rolSel = old('id_rol_acceso', $usuario['id_rol_acceso'] ?? ''); ?>
                            <option value="<?= esc($rol['id_rol_acceso']) ?>"
                                <?= (string) $rolSel === (string) $rol['id_rol_acceso'] ? 'selected' : '' ?>>
                                <?= esc($rol['nombre_rol']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo-grupo">
                    <label for="estado">Estado <span class="requerido">*</span></label>
                    <?php $estSel = old('estado', $usuario['estado'] ?? 'Activo'); ?>
                    <select id="estado" name="estado" required>
                        <option value="Activo" <?= $estSel === 'Activo' ? 'selected' : '' ?>>Activo</option>
                        <option value="Inactivo" <?= $estSel === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
                    </select>
                </div>
            </div>

            <div class="barra-acciones-form">
                <a href="<?= base_url('usuarios') ?>" class="btn-taller btn-taller-suave">Cancelar</a>
                <button type="submit" class="btn-taller btn-taller-primario">
                    <i class="bi bi-check-circle"></i> Guardar cambios
                </button>
            </div>
        </form>
    </section>

<?= view('layouts/_pie') ?>
