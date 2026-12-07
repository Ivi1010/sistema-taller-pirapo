
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Restablecer contraseña - Taller de Confección</title>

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

<body class="pagina-restablecer-usuario">
    <?= view('layouts/_menu') ?>

    <main class="contenedor-restablecer-usuario">

        <header class="encabezado-restablecer-usuario">

            <a href="<?= base_url('usuarios') ?>" class="boton-volver-restablecer">
                <i class="bi bi-arrow-left"></i>
                Volver a usuarios
            </a>

            <div class="titulo-restablecer-usuario">

                <span class="etiqueta-restablecer-usuario">
                    <i class="bi bi-shield-lock"></i>
                    Seguridad de la cuenta
                </span>

                <h1>Restablecer contraseña</h1>

                <p>
                    Asigná una nueva contraseña a la cuenta seleccionada.
                </p>

            </div>

        </header>

        <section class="tarjeta-restablecer-usuario">

            <div class="encabezado-tarjeta-restablecer">

                <div class="icono-tarjeta-restablecer">
                    <i class="bi bi-key"></i>
                </div>

                <div>
                    <h2>Nueva contraseña</h2>
                    <p>Establecé las nuevas credenciales de acceso.</p>
                </div>

            </div>

            <div class="usuario-restablecer">

                <div class="avatar-restablecer">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div class="datos-restablecer">
                    <small>Cuenta seleccionada</small>
                    <strong><?= esc($usuario['nombre_usuario']) ?></strong>
                </div>

                <span class="estado-restablecer">
                    <i class="bi bi-person-check"></i>
                    Usuario
                </span>

            </div>

            <?php if (session()->getFlashdata('errores')): ?>
                <div class="alerta-restablecer-usuario">
                    <i class="bi bi-exclamation-circle-fill"></i>

                    <ul>
                        <?php foreach (session()->getFlashdata('errores') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alerta-restablecer-usuario">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span><?= esc(session()->getFlashdata('error')) ?></span>
                </div>
            <?php endif; ?>

            <form
                action="<?= base_url('usuarios/actualizar-contrasena/' . $usuario['id_usuario']) ?>"
                method="POST"
                class="formulario-restablecer-usuario"
            >

                <?= csrf_field() ?>

                <div class="campo-restablecer-usuario">

                    <label for="contrasena">
                        Nueva contraseña
                        <span>*</span>
                    </label>

                    <div class="input-restablecer-usuario">
                        <i class="bi bi-lock"></i>

                        <input
                            type="password"
                            id="contrasena"
                            name="contrasena"
                            minlength="8"
                            placeholder="Ingresá la nueva contraseña"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            class="boton-ver-restablecer"
                            type="button"
                            id="mostrarContrasena"
                            aria-label="Mostrar contraseña"
                        >
                            <i class="bi bi-eye" id="iconoContrasena"></i>
                        </button>
                    </div>

                    <small>
                        La contraseña debe contener al menos 8 caracteres.
                    </small>

                </div>

                <div class="campo-restablecer-usuario">

                    <label for="confirmar_contrasena">
                        Confirmar nueva contraseña
                        <span>*</span>
                    </label>

                    <div class="input-restablecer-usuario">
                        <i class="bi bi-lock-fill"></i>

                        <input
                            type="password"
                            id="confirmar_contrasena"
                            name="confirmar_contrasena"
                            minlength="8"
                            placeholder="Repetí la nueva contraseña"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            class="boton-ver-restablecer"
                            type="button"
                            id="mostrarConfirmacion"
                            aria-label="Mostrar confirmación"
                        >
                            <i class="bi bi-eye" id="iconoConfirmacion"></i>
                        </button>
                    </div>

                    <small>
                        Ingresá nuevamente la contraseña para verificarla.
                    </small>

                </div>

                <div class="aviso-restablecer-usuario">
                    <i class="bi bi-info-circle"></i>
                    <span>Al guardar, la nueva contraseña reemplazará la anterior.</span>
                </div>

                <div class="acciones-restablecer-usuario">

                    <a href="<?= base_url('usuarios') ?>" class="boton-cancelar-restablecer">
                        Cancelar
                    </a>

                    <button type="submit" class="boton-guardar-restablecer">
                        <i class="bi bi-check2-circle"></i>
                        Guardar nueva contraseña
                    </button>

                </div>

            </form>

        </section>

        <footer class="pie-restablecer-usuario">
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

        document.querySelector('.formulario-restablecer-usuario').addEventListener('submit', function (evento) {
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
