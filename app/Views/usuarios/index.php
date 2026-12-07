<?php
$cantidadUsuarios = is_countable($usuarios ?? null)
    ? count($usuarios)
    : 0;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administración de usuarios | Taller Municipal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
</head>

<body class="pagina-usuarios">
    <?= view('layouts/_menu') ?>

    <main class="contenedor-usuarios">

        <!-- ENCABEZADO -->
        <header class="encabezado-usuarios">

            <div class="encabezado-usuarios-texto">
                <span class="etiqueta-usuarios">
                    <i class="bi bi-shield-lock"></i>
                    SEGURIDAD Y ACCESOS
                </span>

                <h1>Administración de usuarios</h1>

                <p>
                    Gestioná las cuentas que tienen autorización para ingresar
                    al sistema y consultá sus estados de acceso.
                </p>
            </div>

            <div class="acciones-encabezado-usuarios">

                <a href="<?= base_url('inicio') ?>" class="boton-volver-usuarios">
                    <i class="bi bi-arrow-left"></i>
                    Volver al inicio
                </a>

                <a href="<?= base_url('usuarios/nuevo') ?>" class="boton-nuevo-usuario">
                    <i class="bi bi-person-plus"></i>
                    Nuevo usuario
                </a>

            </div>

        </header>

        <!-- MENSAJES -->
        <?php if (session()->getFlashdata('mensaje')): ?>
            <div class="alerta-usuarios alerta-usuarios-exito">
                <i class="bi bi-check-circle-fill"></i>
                <span><?= esc(session()->getFlashdata('mensaje')) ?></span>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alerta-usuarios alerta-usuarios-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span><?= esc(session()->getFlashdata('error')) ?></span>
            </div>
        <?php endif; ?>

        <!-- CONTENIDO -->
        <section class="panel-usuarios">

            <div class="panel-usuarios-encabezado">
        <div>
            <h2>
                <i class="bi bi-people"></i>
                Cuentas registradas
            </h2>

            <p>
                Administración de credenciales, roles y estados de acceso.
            </p>
        </div>

        <span class="contador-usuarios">
            <?= $cantidadUsuarios ?>
            <?= $cantidadUsuarios === 1 ? 'usuario' : 'usuarios' ?>
        </span>

    </div>

            <div class="tabla-usuarios-contenedor">

                <table class="tabla-usuarios">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre de usuario</th>
                            <th>Rol de acceso</th>
                            <th>Contraseña</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($usuarios)): ?>

                            <?php foreach ($usuarios as $usuario): ?>

                                <tr>

                                    <td>
                                        <span class="id-usuario">
                                            #<?= esc($usuario['id_usuario']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="nombre-usuario-celda">
                                            <span class="avatar-usuario-tabla">
                                                <i class="bi bi-person"></i>
                                            </span>

                                            <strong>
                                                <?= esc($usuario['nombre_usuario']) ?>
                                            </strong>
                                        </div>
                                    </td>

                                    <td>
                                        <?php if ($usuario['nombre_rol'] === 'Administrador'): ?>
                                            <span class="etiqueta-rol etiqueta-administrador">
                                                <i class="bi bi-shield-check"></i>
                                                Administrador
                                            </span>
                                        <?php else: ?>
                                            <span class="etiqueta-rol etiqueta-ayudante">
                                                <i class="bi bi-person-check"></i>
                                                Ayudante
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <div class="celda-contrasena">
                                            <span class="contrasena-oculta">••••••••</span>

                                            <a
                                                href="<?= base_url('usuarios/restablecer/' . $usuario['id_usuario']) ?>"
                                                class="boton-restablecer-usuario"
                                                title="Restablecer contraseña"
                                            >
                                                <i class="bi bi-key"></i>
                                                Restablecer
                                            </a>
                                        </div>
                                    </td>

                                    <td>
                                        <?php if ($usuario['estado'] === 'Activo'): ?>
                                            <span class="etiqueta-estado etiqueta-activo">
                                                <span></span>
                                                Activo
                                            </span>
                                        <?php else: ?>
                                            <span class="etiqueta-estado etiqueta-inactivo">
                                                <span></span>
                                                Inactivo
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <div class="acciones-usuario">

                                            <a
                                                href="<?= base_url('usuarios/editar/' . $usuario['id_usuario']) ?>"
                                                class="boton-accion-usuario boton-editar-usuario"
                                                title="Editar usuario"
                                            >
                                                <i class="bi bi-pencil-square"></i>
                                                Editar
                                            </a>

                                            <?php if ($usuario['estado'] === 'Activo'): ?>

                                                <?php if ((int) $usuario['id_usuario'] !== (int) session()->get('id_usuario')): ?>

                                                    <form
                                                        action="<?= base_url('usuarios/cambiar-estado/' . $usuario['id_usuario']) ?>"
                                                        method="POST"
                                                        onsubmit="return confirm('¿Estás segura de que querés desactivar esta cuenta?');"
                                                    >
                                                        <?= csrf_field() ?>

                                                        <button
                                                            type="submit"
                                                            class="boton-accion-usuario boton-desactivar-usuario"
                                                            title="Desactivar cuenta"
                                                        >
                                                            <i class="bi bi-person-x"></i>
                                                            Desactivar
                                                        </button>
                                                    </form>

                                                <?php else: ?>

                                                    <button
                                                        type="button"
                                                        class="boton-accion-usuario boton-cuenta-propia"
                                                        disabled
                                                        title="No podés desactivar tu propia cuenta"
                                                    >
                                                        <i class="bi bi-person-lock"></i>
                                                        Tu cuenta
                                                    </button>

                                                <?php endif; ?>

                                            <?php else: ?>

                                                <form
                                                    action="<?= base_url('usuarios/cambiar-estado/' . $usuario['id_usuario']) ?>"
                                                    method="POST"
                                                    onsubmit="return confirm('¿Querés activar nuevamente esta cuenta?');"
                                                >
                                                    <?= csrf_field() ?>

                                                    <button
                                                        type="submit"
                                                        class="boton-accion-usuario boton-activar-usuario"
                                                        title="Activar cuenta"
                                                    >
                                                        <i class="bi bi-person-check"></i>
                                                        Activar
                                                    </button>
                                                </form>

                                            <?php endif; ?>

                                        </div>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="6">
                                    <div class="usuarios-sin-registros">
                                        <span class="icono-sin-usuarios">
                                            <i class="bi bi-people"></i>
                                        </span>

                                        <strong>No hay usuarios registrados</strong>

                                        <p>
                                            Cuando se creen nuevas cuentas, aparecerán en esta tabla.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="pie-panel-usuarios">
                <i class="bi bi-info-circle"></i>
                Las cuentas inactivas no deben utilizarse para ingresar al sistema.
            </div>

        </section>

        <!-- PIE -->
        <footer class="pie-pagina-usuarios">
            <strong>Taller de Confección Municipal de Pirapó</strong>
            <span>Sistema de Gestión Administrativa</span>
        </footer>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
