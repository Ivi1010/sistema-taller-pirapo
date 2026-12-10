<?php $roles = $roles ?? []; ?>
<?= view('layouts/_head', ['titulo' => 'Nuevo usuario']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Administración</span>
            <h1>Registrar nuevo usuario</h1>
            <p>Creá una cuenta de acceso asignando su rol y contraseña inicial.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('usuarios') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <section class="tarjeta-sistema tarjeta-formulario-angosta">
        <div class="tarjeta-cabecera">
            <div class="tarjeta-icono"><i class="bi bi-person-plus"></i></div>
            <div>
                <h2>Credenciales y rol</h2>
                <p>El nombre de usuario debe tener al menos 4 caracteres y la contraseña mínimo 6.</p>
            </div>
        </div>

        <form action="<?= base_url('usuarios/guardar') ?>" method="post">
            <?= csrf_field() ?>

            <div class="grid-formulario">
                <div class="campo-grupo campo-grupo-completo">
                    <label for="nombre_usuario">Nombre de usuario <span class="requerido">*</span></label>
                    <input type="text"
                           id="nombre_usuario"
                           name="nombre_usuario"
                           value="<?= esc(old('nombre_usuario')) ?>"
                           minlength="4"
                           maxlength="50"
                           placeholder="Ej.: MariaLopez"
                           autocomplete="off"
                           required>
                </div>

                <div class="campo-grupo">
                    <label for="id_rol_acceso">Rol de acceso <span class="requerido">*</span></label>
                    <select id="id_rol_acceso" name="id_rol_acceso" required>
                        <option value="">Seleccionar rol...</option>
                        <?php foreach ($roles as $rol): ?>
                            <option value="<?= esc($rol['id_rol_acceso']) ?>"
                                <?= (string) old('id_rol_acceso') === (string) $rol['id_rol_acceso'] ? 'selected' : '' ?>>
                                <?= esc($rol['nombre_rol']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo-grupo">
                    <label for="estado">Estado <span class="requerido">*</span></label>
                    <select id="estado" name="estado" required>
                        <option value="Activo" <?= old('estado', 'Activo') === 'Activo' ? 'selected' : '' ?>>Activo</option>
                        <option value="Inactivo" <?= old('estado') === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
                    </select>
                </div>

                <div class="campo-grupo">
                    <label for="contrasena">Contraseña <span class="requerido">*</span></label>
                    <div class="input-con-boton">
                        <input type="password"
                               id="contrasena"
                               name="contrasena"
                               minlength="6"
                               autocomplete="new-password"
                               placeholder="Mínimo 6 caracteres"
                               required>
                        <button type="button"
                                class="boton-ojito js-toggle-password"
                                data-target="#contrasena"
                                aria-label="Mostrar u ocultar contraseña">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="campo-grupo">
                    <label for="confirmar_contrasena">Confirmar contraseña <span class="requerido">*</span></label>
                    <div class="input-con-boton">
                        <input type="password"
                               id="confirmar_contrasena"
                               name="confirmar_contrasena"
                               minlength="6"
                               autocomplete="new-password"
                               placeholder="Repetí la contraseña"
                               required>
                        <button type="button"
                                class="boton-ojito js-toggle-password"
                                data-target="#confirmar_contrasena"
                                aria-label="Mostrar u ocultar confirmación">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="barra-acciones-form">
                <a href="<?= base_url('usuarios') ?>" class="btn-taller btn-taller-suave">Cancelar</a>
                <button type="submit" class="btn-taller btn-taller-primario">
                    <i class="bi bi-check-circle"></i> Guardar usuario
                </button>
            </div>
        </form>
    </section>

<?= view('layouts/_pie') ?>
