
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar usuario - Taller de Confección</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
</head>

<body class="pagina-editar-usuario">
        <?= view('layouts/_menu') ?>


    <main class="contenedor-editar-usuario">

        <header class="encabezado-editar-usuario">

            <a href="<?= base_url('usuarios') ?>" class="boton-volver-editar-usuario">
                <i class="bi bi-arrow-left"></i>
                Volver a usuarios
            </a>

            <div class="titulo-editar-usuario">
                <span class="etiqueta-editar-usuario">
                    <i class="bi bi-person-gear"></i>
                    Administración de accesos
                </span>

                <h1>Editar usuario</h1>

                <p>
                    Modificá los datos y el rol de acceso de esta cuenta.
                </p>
            </div>

        </header>

        <?php if (session()->getFlashdata('errores')): ?>
            <div class="alerta-editar-usuario">
                <i class="bi bi-exclamation-circle-fill"></i>

                <ul>
                    <?php foreach (session()->getFlashdata('errores') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alerta-editar-usuario">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span><?= esc(session()->getFlashdata('error')) ?></span>
            </div>
        <?php endif; ?>

        <section class="tarjeta-editar-usuario">

            <div class="encabezado-tarjeta-editar-usuario">

                <div class="icono-tarjeta-editar-usuario">
                    <i class="bi bi-person-vcard"></i>
                </div>

                <div>
                    <h2>Información de la cuenta</h2>
                    <p>Actualizá los datos correspondientes al usuario.</p>
                </div>

            </div>

            <form
                action="<?= base_url('usuarios/actualizar/' . $usuario['id_usuario']) ?>"
                method="POST"
                class="formulario-editar-usuario"
            >

                <?= csrf_field() ?>

                <div class="campo-editar-usuario">

                    <label for="nombre_usuario">
                        Nombre de usuario
                        <span>*</span>
                    </label>

                    <div class="input-editar-usuario">
                        <i class="bi bi-person"></i>

                        <input
                            type="text"
                            id="nombre_usuario"
                            name="nombre_usuario"
                            value="<?= esc(old('nombre_usuario', $usuario['nombre_usuario'])) ?>"
                            placeholder="Nombre de usuario"
                            minlength="4"
                            maxlength="50"
                            autocomplete="username"
                            required
                        >
                    </div>

                    <small>Ingresá el nombre que utilizará para acceder al sistema.</small>

                </div>

                <div class="campo-editar-usuario">

                    <label for="id_rol_acceso">
                        Rol de acceso
                        <span>*</span>
                    </label>

                    <div class="select-editar-usuario">
                        <i class="bi bi-shield-lock"></i>

                        <select
                            id="id_rol_acceso"
                            name="id_rol_acceso"
                            required
                        >

                            <option value="">Seleccioná un rol</option>

                            <?php foreach ($roles as $rol): ?>

                                <option
                                    value="<?= esc($rol['id_rol_acceso']) ?>"
                                    <?= old('id_rol_acceso', $usuario['id_rol_acceso']) == $rol['id_rol_acceso'] ? 'selected' : '' ?>
                                >
                                    <?= esc($rol['nombre_rol']) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <small>El rol establece los permisos de acceso de la cuenta.</small>

                </div>

                <div class="aviso-editar-usuario">
                    <i class="bi bi-info-circle"></i>
                    <span>Los cambios se aplicarán al guardar la información.</span>
                </div>

                <div class="acciones-editar-usuario">

                    <a href="<?= base_url('usuarios') ?>" class="boton-cancelar-editar-usuario">
                        Cancelar
                    </a>

                    <button type="submit" class="boton-guardar-editar-usuario">
                        <i class="bi bi-check2-circle"></i>
                        Guardar cambios
                    </button>

                </div>

            </form>

        </section>

        <footer class="pie-editar-usuario">
            <i class="bi bi-shield-check"></i>
            Administración segura de cuentas del sistema
        </footer>

    </main>

</body>
</html>
