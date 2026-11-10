
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión | Taller de Confección Municipal de Pirapó</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
          rel="stylesheet">

    <style>
        :root {
            --bordo: #54283f;
            --bordo-oscuro: #351b2b;
            --bordo-claro: #79435e;
            --rosa: #c96c8b;
            --rosa-suave: #f8edf1;
            --crema: #fcfaf8;
            --texto: #382b33;
            --texto-secundario: #81747c;
            --borde: #eee5e9;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px 15px;
            font-family: 'DM Sans', sans-serif;
            color: var(--texto);
            background:
                radial-gradient(circle at 10% 15%, #f8edf1 0, transparent 28%),
                radial-gradient(circle at 90% 85%, #f5e6ec 0, transparent 30%),
                var(--crema);
            overflow-x: hidden;
        }

        /* Detalles decorativos */
        .decoracion {
            position: fixed;
            color: #c96c8b;
            opacity: .13;
            pointer-events: none;
            z-index: 0;
        }

        .decoracion.uno {
            top: 9%;
            left: 9%;
            font-size: 55px;
            transform: rotate(-18deg);
        }

        .decoracion.dos {
            bottom: 10%;
            right: 10%;
            font-size: 65px;
            transform: rotate(15deg);
        }

        .decoracion.tres {
            top: 18%;
            right: 15%;
            font-size: 27px;
        }

        .decoracion.cuatro {
            bottom: 17%;
            left: 14%;
            font-size: 30px;
        }

        /* Contenedor */
        .login-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 430px;
            animation: aparecer .7s ease;
        }

        /* Tarjeta */
        .login-card {
            position: relative;
            background: #fff;
            border: 1px solid var(--borde);
            border-radius: 22px;
            padding: 38px 35px 30px;
            box-shadow: 0 12px 40px rgba(84, 40, 63, .09);
            overflow: hidden;
        }

        /* Línea superior */
        .login-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--bordo), var(--rosa));
        }

        /* Costura decorativa */
        .costura {
            position: absolute;
            top: 15px;
            right: 16px;
            width: 75px;
            height: 75px;
            border-top: 1px dashed #d9a6b8;
            border-right: 1px dashed #d9a6b8;
            border-radius: 0 12px 0 0;
            opacity: .7;
        }

        /* Icono del taller */
        .icono-taller {
            width: 78px;
            height: 78px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--rosa-suave);
            color: var(--bordo);
            border: 1px dashed #d9a6b8;
            border-radius: 22px;
            font-size: 36px;
            transition: .3s ease;
        }

        .icono-taller:hover {
            transform: translateY(-4px) rotate(-3deg);
            background: #f4dfe7;
        }

        /* Encabezado */
        .titulo {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 600;
            color: var(--bordo);
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitulo {
            text-align: center;
            color: var(--texto-secundario);
            font-size: 13px;
            margin-bottom: 25px;
        }

        .detalle-costura {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            margin: 17px 0 24px;
            color: #c58ba0;
            font-size: 11px;
        }

        .detalle-costura::before,
        .detalle-costura::after {
            content: "";
            width: 48px;
            border-top: 1px dashed #d9a6b8;
        }

        /* Formulario */
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--texto);
            margin-bottom: 8px;
        }

        .campo {
            position: relative;
            margin-bottom: 19px;
        }

        .campo-icono {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--bordo-claro);
            font-size: 16px;
            z-index: 2;
        }

        .form-control {
            height: 49px;
            padding-left: 43px;
            padding-right: 43px;
            border: 1px solid var(--borde);
            border-radius: 11px;
            background: #fffdfd;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: var(--texto);
            transition: all .25s ease;
        }

        .form-control::placeholder {
            color: #b5a9af;
        }

        .form-control:focus {
            border-color: var(--rosa);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(201, 108, 139, .12);
        }

        .mostrar-clave {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--texto-secundario);
            cursor: pointer;
            padding: 3px;
            z-index: 3;
        }

        .mostrar-clave:hover {
            color: var(--bordo);
        }

        /* Mensaje de error */
        .alert-error {
            background: #fff0f1;
            color: #a33b50;
            border: 1px solid #f2d1d8;
            border-radius: 10px;
            padding: 11px 13px;
            font-size: 13px;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Botón */
        .btn-ingresar {
            width: 100%;
            height: 49px;
            border: none;
            border-radius: 11px;
            color: #fff;
            background: linear-gradient(120deg, var(--bordo), var(--bordo-claro));
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: .2px;
            transition: all .3s ease;
            box-shadow: 0 5px 13px rgba(84, 40, 63, .16);
        }

        .btn-ingresar:hover {
            color: #fff;
            background: linear-gradient(120deg, var(--bordo-oscuro), var(--bordo));
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(84, 40, 63, .22);
        }

        .btn-ingresar:active {
            transform: scale(.98);
        }

        /* Pie */
        .pie {
            text-align: center;
            margin-top: 25px;
            padding-top: 17px;
            border-top: 1px dashed var(--borde);
            color: var(--texto-secundario);
            font-size: 11px;
        }

        .pie i {
            color: var(--rosa);
            margin-right: 4px;
        }

        .pie strong {
            display: block;
            margin-top: 5px;
            color: var(--bordo-claro);
            font-weight: 600;
        }

        /* Animación */
        @keyframes aparecer {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 35px 23px 25px;
            }

            .titulo {
                font-size: 24px;
            }

            .decoracion {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    <!-- Decoraciones relacionadas con la confección -->
    <i class="bi bi-scissors decoracion uno"></i>
    <i class="bi bi-flower1 decoracion dos"></i>
    <i class="bi bi-stars decoracion tres"></i>
    <i class="bi bi-flower2 decoracion cuatro"></i>

    <main class="login-wrapper">

        <section class="login-card">

            <div class="costura"></div>

            <!-- Identidad del taller -->
            <div class="text-center">

                <div class="icono-taller">
                    <i class="bi bi-gear-wide-connected"></i>
                </div>

                <h1 class="titulo">Taller de Confección</h1>

                <p class="subtitulo">
                    Municipalidad de Pirapó
                </p>

                <div class="detalle-costura">
                    <i class="bi bi-flower1"></i>
                    <span>ACCESO AL SISTEMA</span>
                    <i class="bi bi-flower1"></i>
                </div>

            </div>

            <!-- Mensaje de error -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert-error" role="alert">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <!-- Formulario -->
            <form action="<?= base_url('login/ingresar') ?>" method="post">

                <?= csrf_field() ?>

                <div class="mb-3">

                    <label for="nombre_usuario" class="form-label">
                        Usuario
                    </label>

                    <div class="campo">

                        <i class="bi bi-person campo-icono"></i>

                        <input
                            type="text"
                            id="nombre_usuario"
                            name="nombre_usuario"
                            class="form-control"
                            placeholder="Ingrese su usuario"
                            autocomplete="username"
                            required
                        >

                    </div>

                </div>

                <div class="mb-4">

                    <label for="contrasena" class="form-label">
                        Contraseña
                    </label>

                    <div class="campo mb-0">

                        <i class="bi bi-lock campo-icono"></i>

                        <input
                            type="password"
                            id="contrasena"
                            name="contrasena"
                            class="form-control"
                            placeholder="Ingrese su contraseña"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="mostrar-clave"
                            id="togglePassword"
                            aria-label="Mostrar contraseña"
                        >
                            <i class="bi bi-eye" id="iconoPassword"></i>
                        </button>

                    </div>

                </div>

                <button type="submit" class="btn-ingresar">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Ingresar al sistema
                </button>

            </form>

            <!-- Pie -->
            <div class="pie">
                <i class="bi bi-shield-lock"></i>
                Acceso exclusivo al personal autorizado

                <strong>
                    Taller de Confección Municipal de Pirapó
                </strong>
            </div>

        </section>

    </main>

    <!-- Mostrar / ocultar contraseña -->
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
        });
    </script>

</body>
</html>
