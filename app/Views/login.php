<?= view('layouts/_head', ['titulo' => 'Iniciar sesión']) ?>

<body class="pagina-login">
    <main class="login-envoltorio">
        <section class="login-tarjeta" aria-label="Formulario de acceso">
            <div class="login-cabecera">
                <div class="login-emblema" aria-hidden="true">
                    <i class="bi bi-scissors"></i>
                </div>
                <span class="etiqueta-modulo">Sistema de Gestión Integral</span>
                <h1>Taller de Confección Pirapó</h1>
                <p>Ingresá con tus credenciales para acceder al panel administrativo.</p>
            </div>

            <?= view('layouts/_alertas') ?>

            <?php $usuarioPrevio = (string) old('nombre_usuario'); ?>
            <form action="<?= base_url('login/ingresar') ?>" method="post" class="formulario-login" autocomplete="off">
                <?= csrf_field() ?>

                <div class="campo-grupo">
                    <label for="nombre_usuario">Usuario <span class="requerido">*</span></label>
                    <div class="input-con-icono">
                        <i class="bi bi-person" aria-hidden="true"></i>
                        <input type="text"
                               id="nombre_usuario"
                               name="nombre_usuario"
                               class="js-no-autofill"
                               value="<?= esc($usuarioPrevio) ?>"
                               <?= $usuarioPrevio !== '' ? 'data-conservar="1"' : '' ?>
                               placeholder="Ingresá tu usuario"
                               autocomplete="off"
                               autocapitalize="none"
                               spellcheck="false"
                               readonly
                               required>
                    </div>
                </div>

                <div class="campo-grupo">
                    <label for="contrasena">Contraseña <span class="requerido">*</span></label>
                    <div class="input-con-boton">
                        <input type="password"
                               id="contrasena"
                               name="contrasena"
                               class="js-no-autofill"
                               placeholder="Ingresá tu contraseña"
                               autocomplete="new-password"
                               readonly
                               required>
                        <button type="button"
                                class="boton-ojito js-toggle-password"
                                data-target="#contrasena"
                                aria-label="Mostrar u ocultar contraseña">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-taller btn-taller-primario btn-login-enviar">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Ingresar al sistema</span>
                </button>
            </form>

            <p class="login-pie">Taller Municipal de Corte y Confección · Pirapó</p>
        </section>
    </main>

    <script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>
