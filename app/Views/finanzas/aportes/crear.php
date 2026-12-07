
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrar aporte municipal | Taller de Confección</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <?= view('layouts/_barra_superior') ?>
    <?= view('layouts/_menu') ?>

<div class="contenedor pagina-crear-aporte">

    <!-- ENCABEZADO -->
    <div class="encabezado-crear-aporte">

        <div>
            <span class="subtitulo-crear-aporte">
                <i class="bi bi-bank"></i>
                GESTIÓN FINANCIERA
            </span>

            <h2>Registrar aporte municipal</h2>

            <p>
                Completá los datos correspondientes al aporte económico recibido.
            </p>
        </div>

        <div class="icono-crear-aporte">
            <i class="bi bi-plus-circle"></i>
        </div>

    </div>

    <!-- ERROR -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="mensaje-error-aporte">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span><?= esc(session()->getFlashdata('error')) ?></span>
        </div>
    <?php endif; ?>

    <!-- FORMULARIO -->
    <div class="formulario-aporte-contenedor">

        <div class="formulario-aporte-encabezado">

            <div class="formulario-aporte-icono">
                <i class="bi bi-file-earmark-plus"></i>
            </div>

            <div>
                <h3>Información del aporte</h3>
                <p>Ingresá los datos para registrar el fondo recibido.</p>
            </div>

        </div>

        <form action="<?= base_url('finanzas/aportes/guardar') ?>" method="post">

            <?= csrf_field() ?>

            <div class="formulario-aporte-campos">

                <!-- FECHA -->
                <div class="campo-aporte">
                    <label for="fecha_aporte">
                        Fecha del aporte
                        <span>*</span>
                    </label>

                    <div class="campo-aporte-input">
                        <i class="bi bi-calendar3"></i>

                        <input
                            type="date"
                            id="fecha_aporte"
                            name="fecha_aporte"
                            value="<?= old('fecha_aporte', date('Y-m-d')) ?>"
                            required
                        >
                    </div>

                    <small>Seleccioná la fecha en que se recibió el aporte.</small>
                </div>

                <!-- MONTO -->
                <div class="campo-aporte">
                    <label for="monto">
                        Monto recibido
                        <span>*</span>
                    </label>

                    <div class="campo-aporte-input campo-monto-aporte">
                        <span class="prefijo-monto-aporte">Gs.</span>

                        <input
                            type="number"
                            id="monto"
                            name="monto"
                            min="0.01"
                            step="0.01"
                            value="<?= old('monto') ?>"
                            placeholder="Ej.: 500000"
                            required
                        >
                    </div>

                    <small>Indicá el importe total recibido en guaraníes.</small>
                </div>

                <!-- DESCRIPCIÓN -->
                <div class="campo-aporte campo-aporte-completo">
                    <label for="descripcion">
                        Descripción del aporte
                    </label>

                    <div class="campo-aporte-textarea">
                        <i class="bi bi-card-text"></i>

                        <textarea
                            id="descripcion"
                            name="descripcion"
                            rows="5"
                            placeholder="Detalle del aporte recibido, su finalidad u otra información relevante..."
                        ><?= esc(old('descripcion') ?? '') ?></textarea>
                    </div>

                    <small>
                        Este campo permite agregar información adicional sobre el aporte.
                    </small>
                </div>

            </div>

            <!-- INFORMACIÓN -->
            <div class="aviso-formulario-aporte">
                <i class="bi bi-info-circle"></i>

                <p>
                    Verificá la fecha y el monto antes de guardar.
                    El aporte registrado se incorporará al historial financiero del taller.
                </p>
            </div>

            <!-- BOTONES -->
            <div class="acciones-formulario-aporte">

                <a href="<?= base_url('finanzas/aportes') ?>" class="boton-cancelar-aporte">
                    <i class="bi bi-arrow-left"></i>
                    Cancelar
                </a>

                <button type="submit" class="boton-guardar-aporte">
                    <i class="bi bi-check-circle"></i>
                    Guardar aporte
                </button>

            </div>

        </form>

    </div>

    <div class="nota-crear-aporte">
        <i class="bi bi-shield-check"></i>
        <span>Los datos ingresados se utilizarán para el seguimiento de los aportes municipales.</span>
    </div>

</div>

</body>
</html>
