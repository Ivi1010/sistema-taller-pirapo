<?= view('layouts/_head', ['titulo' => 'Registrar aporte municipal']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Finanzas</span>
            <h1>Registrar aporte municipal</h1>
            <p>Ingresá la fecha, el monto recibido en Guaraníes y el detalle del aporte.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('finanzas/aportes') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <section class="tarjeta-sistema tarjeta-formulario-angosta">
        <div class="tarjeta-cabecera">
            <div class="tarjeta-icono"><i class="bi bi-building-add"></i></div>
            <div>
                <h2>Datos del aporte</h2>
                <p>El saldo quedará disponible para imputar gastos operativos del taller.</p>
            </div>
        </div>

        <form action="<?= base_url('finanzas/aportes/guardar') ?>" method="post">
            <?= csrf_field() ?>

            <div class="grid-formulario">
                <div class="campo-grupo">
                    <label for="fecha_aporte">Fecha del aporte <span class="requerido">*</span></label>
                    <input type="date"
                           id="fecha_aporte"
                           name="fecha_aporte"
                           value="<?= esc(old('fecha_aporte', date('Y-m-d'))) ?>"
                           required>
                </div>

                <div class="campo-grupo">
                    <label for="monto">Monto recibido (Gs.) <span class="requerido">*</span></label>
                    <div class="input-prefijo-gs">
                        <span class="prefijo">Gs.</span>
                        <input type="text"
                               inputmode="numeric"
                               id="monto"
                               name="monto"
                               data-moneda-gs
                               data-min="1"
                               value="<?= esc(old('monto') !== null ? formatear_input_gs(old('monto')) : '') ?>"
                               placeholder="Ej: 1.500.000"
                               required>
                    </div>
                </div>

                <div class="campo-grupo campo-grupo-completo">
                    <label for="descripcion">Descripción / Resolución</label>
                    <textarea id="descripcion"
                              name="descripcion"
                              rows="3"
                              maxlength="255"
                              placeholder="Ej.: Aporte municipal correspondiente al mes de noviembre (opcional)"><?= esc(old('descripcion')) ?></textarea>
                </div>
            </div>

            <div class="barra-acciones-form">
                <a href="<?= base_url('finanzas/aportes') ?>" class="btn-taller btn-taller-suave">Cancelar</a>
                <button type="submit" class="btn-taller btn-taller-primario">
                    <i class="bi bi-check-circle"></i> Guardar aporte
                </button>
            </div>
        </form>
    </section>

<?= view('layouts/_pie') ?>
