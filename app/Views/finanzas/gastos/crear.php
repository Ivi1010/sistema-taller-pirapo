<?php $aportes = $aportes ?? []; ?>
<?= view('layouts/_head', ['titulo' => 'Registrar gasto']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Finanzas</span>
            <h1>Registrar gasto operativo</h1>
            <p>Seleccioná un aporte municipal con saldo disponible para cubrir el gasto.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('finanzas/gastos') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <section class="tarjeta-sistema tarjeta-formulario-angosta">
        <?php if (!empty($aportes)): ?>
            <div class="tarjeta-cabecera">
                <div class="tarjeta-icono"><i class="bi bi-receipt-cutoff"></i></div>
                <div>
                    <h2>Comprobante de gasto</h2>
                    <p>El sistema valida automáticamente que el gasto no supere el saldo del aporte.</p>
                </div>
            </div>

            <form action="<?= base_url('finanzas/gastos/guardar') ?>" method="post" id="formGasto">
                <?= csrf_field() ?>

                <div class="grid-formulario">
                    <div class="campo-grupo campo-grupo-completo">
                        <label for="id_aporte">Aporte municipal que financia el gasto <span class="requerido">*</span></label>
                        <select id="id_aporte" name="id_aporte" required>
                            <option value="">Seleccionar aporte...</option>
                            <?php foreach ($aportes as $ap): ?>
                                <?php $saldoAp = (float) ($ap['saldo_disponible'] ?? 0); ?>
                                <option value="<?= esc($ap['id_aporte']) ?>"
                                        data-saldo="<?= esc((string) $saldoAp) ?>"
                                        <?= (string) old('id_aporte') === (string) $ap['id_aporte'] ? 'selected' : '' ?>>
                                    Aporte #<?= esc($ap['id_aporte']) ?> (<?= esc(date('d/m/Y', strtotime($ap['fecha_aporte']))) ?>) — Disponible: <?= esc(formatear_gs($saldoAp)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="campo-grupo">
                        <label for="fecha_gasto">Fecha del gasto <span class="requerido">*</span></label>
                        <input type="date"
                               id="fecha_gasto"
                               name="fecha_gasto"
                               value="<?= esc(old('fecha_gasto', date('Y-m-d'))) ?>"
                               required>
                    </div>

                    <div class="campo-grupo">
                        <label for="monto">Monto del gasto (Gs.) <span class="requerido">*</span></label>
                        <div class="input-prefijo-gs">
                            <span class="prefijo">Gs.</span>
                            <input type="text"
                                   inputmode="numeric"
                                   id="monto"
                                   name="monto"
                                   data-moneda-gs
                                   data-min="1"
                                   value="<?= esc(old('monto') !== null ? formatear_input_gs(old('monto')) : '') ?>"
                                   placeholder="Ej: 150.000"
                                   required>
                        </div>
                    </div>

                    <div class="campo-grupo campo-grupo-completo">
                        <label for="descripcion">Descripción del gasto <span class="requerido">*</span></label>
                        <textarea id="descripcion"
                                  name="descripcion"
                                  rows="3"
                                  maxlength="255"
                                  placeholder="Detalle de insumos de limpieza, mantenimiento, energía, etc."
                                  required><?= esc(old('descripcion')) ?></textarea>
                    </div>
                </div>

                <div class="ficha-resumen mt-4">
                    <div>
                        <small class="texto-suave">Saldo disponible del aporte</small>
                        <strong class="d-block" id="saldoAporteDisponible">—</strong>
                    </div>
                    <div>
                        <small class="texto-suave">Saldo proyectado luego del gasto</small>
                        <strong class="d-block" id="saldoAporteRestante">—</strong>
                    </div>
                </div>

                <div class="barra-acciones-form">
                    <a href="<?= base_url('finanzas/gastos') ?>" class="btn-taller btn-taller-suave">Cancelar</a>
                    <button type="submit" class="btn-taller btn-taller-primario">
                        <i class="bi bi-check-circle"></i> Guardar gasto
                    </button>
                </div>
            </form>
        <?php else: ?>
            <div class="estado-vacio">
                <i class="bi bi-exclamation-circle"></i>
                <p>No existen aportes municipales con saldo disponible para cubrir nuevos gastos.</p>
                <a href="<?= base_url('finanzas/aportes/crear') ?>" class="btn-taller btn-taller-primario">
                    <i class="bi bi-plus-circle"></i> Registrar aporte municipal
                </a>
            </div>
        <?php endif; ?>
    </section>

<?= view('layouts/_pie', ['extraJs' => ['assets/js/modulos.js']]) ?>
