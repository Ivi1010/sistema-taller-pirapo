<?php
$usuario = $usuario ?? [];
$idUsr   = (int) ($usuario['id_usuario'] ?? 0);
?>
<?= view('layouts/_head', ['titulo' => 'Restablecer contraseña']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Administración</span>
            <h1>Restablecer contraseña</h1>
            <p>Asigná una nueva contraseña segura para la cuenta seleccionada.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('usuarios') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <section class="tarjeta-sistema tarjeta-formulario-angosta">
        <div class="ficha-resumen mb-4">
            <div class="ficha-identidad">
                <span class="ficha-avatar" aria-hidden="true">
                    <i class="bi bi-shield-key"></i>
                </span>
                <div>
                    <small class="texto-suave">Usuario seleccionado</small>
                    <h3 class="mb-0"><?= esc($usuario['nombre_usuario'] ?? '') ?></h3>
                </div>
            </div>
            <span class="estado-badge <?= ($usuario['estado'] ?? '') === 'Activo' ? 'estado-ok' : 'estado-error' ?>">
                <?= esc($usuario['estado'] ?? '') ?>
            </span>
        </div>

        <form action="<?= base_url('usuarios/actualizar-contrasena/' . $idUsr) ?>" method="post">
            <?= csrf_field() ?>

            <div class="grid-formulario">
                <div class="campo-grupo">
                    <label for="contrasena">Nueva contraseña <span class="requerido">*</span></label>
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
                                aria-label="Mostrar u ocultar nueva contraseña">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="campo-grupo">
                    <label for="confirmar_contrasena">Confirmar nueva contraseña <span class="requerido">*</span></label>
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
                    <i class="bi bi-check-circle"></i> Actualizar contraseña
                </button>
            </div>
        </form>
    </section>

<?= view('layouts/_pie') ?>
