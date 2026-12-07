
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión | Taller de Confección Municipal de Pirapó</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
</head>

<body class="pagina-login">

    <div class="login-fondo-decoracion login-decoracion-superior"></div>
    <div class="login-fondo-decoracion login-decoracion-inferior"></div>

    <i class="bi bi-scissors login-adorno login-adorno-tijera"></i>
    <i class="bi bi-flower1 login-adorno login-adorno-flor-uno"></i>
    <i class="bi bi-flower2 login-adorno login-adorno-flor-dos"></i>
    <i class="bi bi-stars login-adorno login-adorno-estrellas"></i>

    <main class="login-contenedor">

        <section class="login-tarjeta">

            <div class="login-linea-decorativa"></div>

            <header class="login-encabezado">

                <div class="login-emblema">
                    <div class="login-emblema-interior">
                        <i class="bi bi-gear-wide-connected"></i>
                    </div>
                    <span class="login-emblema-punto"></span>
                </div>

                <span class="login-etiqueta">
                    MUNICIPALIDAD DE PIRAPÓ
                </span>

                <h1>Taller de <span>Confección</span></h1>

                <p class="login-descripcion">
                    Sistema de gestión administrativa
                </p>

                <div class="login-separador">
                    <span></span>
                    <i class="bi bi-flower1"></i>
                    <span></span>
                </div>

            </header>

            <div class="login-bienvenida">
                <h2>¡Bienvenida!</h2>
                <p>Ingresá tus credenciales para continuar.</p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="login-alerta-error" role="alert">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span><?= esc(session()->getFlashdata('error')) ?></span>
                </div>
            <?php endif; ?>

            <form
                action="<?= base_url('login/ingresar') ?>"
                method="post"
                class="login-formulario"
            >

                <?= csrf_field() ?>

                <div class="login-grupo-campo">

                    <label for="nombre_usuario">
                        Nombre de usuario
                    </label>

                    <div class="login-campo">
                        <span class="login-icono-campo">
                            <i class="bi bi-person"></i>
                        </span>

                        <input
                            type="text"
                            id="nombre_usuario"
                            name="nombre_usuario"
                            placeholder="Ingresá tu nombre de usuario"
                            autocomplete="username"
                            autocapitalize="none"
                            spellcheck="false"
                            required
                        >
                    </div>

                </div>

                <div class="login-grupo-campo">

                    <label for="contrasena">
                        Contraseña
                    </label>

                    <div class="login-campo">
                        <span class="login-icono-campo">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input
                            type="password"
                            id="contrasena"
                            name="contrasena"
                            placeholder="Ingresá tu contraseña"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="login-mostrar-clave"
                            id="togglePassword"
                            aria-label="Mostrar contraseña"
                            aria-pressed="false"
                        >
                            <i class="bi bi-eye" id="iconoPassword"></i>
                        </button>
                    </div>

                </div>

                <button type="submit" class="login-boton-ingresar">
                    <span>Ingresar al sistema</span>
                    <i class="bi bi-arrow-right"></i>
                </button>

            </form>

            <div class="login-pie">

                <div class="login-pie-icono">
                    <i class="bi bi-shield-lock"></i>
                </div>

                <div>
                    <strong>Acceso restringido</strong>
                    <span>Solo para personal autorizado</span>
                </div>

            </div>

            <div class="login-firma">
                <span></span>
                TALLER DE CONFECCIÓN MUNICIPAL DE PIRAPÓ
                <span></span>
            </div>

        </section>

        <p class="login-pie-externo">
            <i class="bi bi-flower1"></i>
            Gestión, organización y dedicación
            <i class="bi bi-flower1"></i>
        </p>

    </main>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('contrasena');
        const iconoPassword = document.getElementById('iconoPassword');

        togglePassword.addEventListener('click', function () {

            const mostrar = password.type === 'password';

            password.type = mostrar ? 'text' : 'password';

            iconoPassword.classList.toggle('bi-eye', !mostrar);
            iconoPassword.classList.toggle('bi-eye-slash', mostrar);

            togglePassword.setAttribute(
                'aria-label',
                mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña'
            );

            togglePassword.setAttribute('aria-pressed', mostrar ? 'true' : 'false');
        });
    </script>

</body>
</html>
