
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrar usuario - Taller de Confección</title>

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

<body class="pagina-nuevo-usuario">
    <?= view('layouts/_menu') ?>

    <main class="contenedor-nuevo-usuario">

        <header class="encabezado-nuevo-usuario">

            <a href="<?= base_url('usuarios') ?>" class="boton-volver-nuevo-usuario">
                <i class="bi bi-arrow-left"></i>
                Volver a usuarios
            </a>

            <div class="titulo-nuevo-usuario">
                <span class="etiqueta-nuevo-usuario">
                    <i class="bi bi-shield-lock"></i>
                    Administración de accesos
                </span>

                <h1>Registrar usuario</h1>

                <p>
                    Creá una cuenta para permitir el acceso al sistema.
                </p>
            </div>

        </header>

        <?php if (session()->getFlashdata('errores')): ?>
            <div class="alerta-nuevo-usuario alerta-nuevo-usuario-error">
                <i class="bi bi-exclamation-circle-fill"></i>

                <ul>
                    <?php foreach (session()->getFlashdata('errores') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alerta-nuevo-usuario alerta-nuevo-usuario-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span><?= esc(session()->getFlashdata('error')) ?></span>
            </div>
        <?php endif; ?>

        <section class="tarjeta-nuevo-usuario">

            <div class="encabezado-tarjeta-nuevo-usuario">
                <div class="icono-tarjeta-nuevo-usuario">
                    <i class="bi bi-person-plus"></i>
                </div>

                <div>
                    <h2>Datos de la cuenta</h2>
                    <p>Completá los datos para crear un nuevo acceso.</p>
                </div>
            </div>

            <form
                action="<?= base_url('usuarios/guardar') ?>"
                method="POST"
                class="formulario-nuevo-usuario"
            >

                <?= csrf_field() ?>

                <div class="campo-nuevo-usuario">
                    <label for="nombre_usuario">
                        Nombre de usuario
                        <span>*</span>
                    </label>

                    <div class="contenedor-input-nuevo-usuario">
                        <i class="bi bi-person"></i>

                        <input
                            type="text"
                            id="nombre_usuario"
                            name="nombre_usuario"
                            value="<?= esc(old('nombre_usuario')) ?>"
                            placeholder="Ejemplo: ayudante1"
                            minlength="4"
                            maxlength="50"
                            autocomplete="username"
                            required
                        >
                    </div>

                    <small>Utilizá un nombre de al menos 4 caracteres.</small>
                </div>

                <div class="campo-nuevo-usuario">
                    <label for="contrasena">
                        Contraseña
                        <span>*</span>
                    </label>

                    <div class="contenedor-input-nuevo-usuario">
                        <i class="bi bi-lock"></i>

                        <input
                            type="password"
                            id="contrasena"
                            name="contrasena"
                            placeholder="Ingresá una contraseña"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            class="boton-ver-contrasena"
                            type="button"
                            id="mostrarContrasena"
                            aria-label="Mostrar contraseña"
                        >
                            <i class="bi bi-eye" id="iconoContrasena"></i>
                        </button>
                    </div>

                    <small>La contraseña debe tener al menos 8 caracteres.</small>
                </div>

                <div class="campo-nuevo-usuario">
                    <label for="confirmar_contrasena">
                        Confirmar contraseña
                        <span>*</span>
                    </label>

                    <div class="contenedor-input-nuevo-usuario">
                        <i class="bi bi-lock-fill"></i>

                        <input
                            type="password"
                            id="confirmar_contrasena"
                            name="confirmar_contrasena"
                            placeholder="Repetí la contraseña"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            class="boton-ver-contrasena"
                            type="button"
                            id="mostrarConfirmacion"
                            aria-label="Mostrar confirmación"
                        >
                            <i class="bi bi-eye" id="iconoConfirmacion"></i>
                        </button>
                    </div>

                    <small>Ingresá nuevamente la contraseña para verificarla.</small>
                </div>

                <div class="campo-nuevo-usuario">
                    <label for="id_rol_acceso">
                        Rol de acceso
                        <span>*</span>
                    </label>

                    <div class="contenedor-select-nuevo-usuario">
                        <i class="bi bi-person-badge"></i>

                        <select
                            id="id_rol_acceso"
                            name="id_rol_acceso"
                            required
                        >
                            <option value="">Seleccioná un rol</option>

                            <?php foreach ($roles as $rol): ?>
                                <option
                                    value="<?= esc($rol['id_rol_acceso']) ?>"
                                    <?= old('id_rol_acceso') == $rol['id_rol_acceso'] ? 'selected' : '' ?>
                                >
                                    <?= esc($rol['nombre_rol']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <small>El rol determina los permisos de acceso de la cuenta.</small>
                </div>

                <div class="nota-nuevo-usuario">
                    <i class="bi bi-info-circle"></i>
                    <span>Los campos marcados con (*) son obligatorios.</span>
                </div>

                <div class="acciones-nuevo-usuario">

                    <a href="<?= base_url('usuarios') ?>" class="boton-cancelar-nuevo-usuario">
                        Cancelar
                    </a>

                    <button type="submit" class="boton-guardar-nuevo-usuario">
                        <i class="bi bi-check2-circle"></i>
                        Registrar usuario
                    </button>

                </div>

            </form>

        </section>

        <footer class="pie-nuevo-usuario">
            <i class="bi bi-shield-check"></i>
            Administración segura de cuentas del sistema
        </footer>

    </main>

    <script>
        function configurarOjito(idCampo, idBoton, idIcono) {
            const campo = document.getElementById(idCampo);
            const boton = document.getElementById(idBoton);
            const icono = document.getElementById(idIcono);

            boton.addEventListener('click', function () {
                const mostrar = campo.type === 'password';

                campo.type = mostrar ? 'text' : 'password';

                icono.classList.toggle('bi-eye', !mostrar);
                icono.classList.toggle('bi-eye-slash', mostrar);

                boton.setAttribute(
                    'aria-label',
                    mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña'
                );
            });
        }

        configurarOjito('contrasena', 'mostrarContrasena', 'iconoContrasena');

        configurarOjito(
            'confirmar_contrasena',
            'mostrarConfirmacion',
            'iconoConfirmacion'
        );

        document.querySelector('.formulario-nuevo-usuario').addEventListener('submit', function (evento) {
            const contrasena = document.getElementById('contrasena').value;
            const confirmacion = document.getElementById('confirmar_contrasena').value;

            if (contrasena !== confirmacion) {
                evento.preventDefault();
                alert('Las contraseñas no coinciden.');
            }
        });
    </script>

</body>
</html>
