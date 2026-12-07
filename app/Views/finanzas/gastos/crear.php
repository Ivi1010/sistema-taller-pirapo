
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrar gasto</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="pagina-crear-gasto">
    <?= view('layouts/_barra_superior') ?>
    <?= view('layouts/_menu') ?>

    <div class="contenedor-crear-gasto">

        <!-- ENCABEZADO -->
        <div class="encabezado-crear-gasto">

            <div class="titulo-crear-gasto">

                <div class="icono-crear-gasto">
                    <i class="bi bi-wallet2"></i>
                </div>

                <div>
                    <span class="etiqueta-crear-gasto">GESTIÓN FINANCIERA</span>
                    <h2>Registrar gasto</h2>
                    <p>Registrá los gastos realizados con el aporte municipal seleccionado.</p>
                </div>

            </div>

            <a href="<?= base_url('finanzas/gastos') ?>" class="boton-volver-gastos">
                <i class="bi bi-arrow-left"></i>
                Volver a gastos
            </a>

        </div>


        <!-- MENSAJE DE ERROR -->
        <?php if (session()->getFlashdata('error')): ?>

            <div class="mensaje-error-crear-gasto">
                <i class="bi bi-exclamation-circle"></i>
                <?= esc(session()->getFlashdata('error')) ?>
            </div>

        <?php endif; ?>


        <?php if (!empty($aportes)): ?>

            <div class="formulario-gasto-contenedor">

                <!-- INFORMACIÓN -->
                <div class="introduccion-formulario-gasto">

                    <div class="icono-introduccion-gasto">
                        <i class="bi bi-info-circle"></i>
                    </div>

                    <div>
                        <strong>Información del registro</strong>
                        <p>Seleccioná el aporte municipal del cual se descontará este gasto. El monto ingresado debe estar dentro del saldo disponible.</p>
                    </div>

                </div>


                <!-- FORMULARIO -->
                <form action="<?= base_url('finanzas/gastos/guardar') ?>" method="post">

                    <?= csrf_field() ?>

                    <div class="seccion-formulario-gasto">

                        <div class="titulo-seccion-formulario-gasto">
                            <span class="numero-seccion-gasto">01</span>

                            <div>
                                <h3>Origen del recurso</h3>
                                <p>Seleccioná el aporte municipal correspondiente.</p>
                            </div>
                        </div>


                        <div class="campo-formulario-gasto">

                            <label for="id_aporte">
                                Aporte municipal
                                <span>*</span>
                            </label>

                            <div class="campo-con-icono-gasto">
                                <i class="bi bi-bank"></i>

                                <select id="id_aporte" name="id_aporte" required>
                                    <option value="">Seleccioná un aporte</option>

                                    <?php foreach ($aportes as $aporte): ?>

                                        <option
                                            value="<?= esc($aporte['id_aporte']) ?>"
                                            data-saldo="<?= esc($aporte['saldo_disponible']) ?>"
                                            <?= old('id_aporte') == $aporte['id_aporte'] ? 'selected' : '' ?>
                                        >
                                            Aporte #<?= esc($aporte['id_aporte']) ?>
                                            - <?= date('d/m/Y', strtotime($aporte['fecha_aporte'])) ?>
                                            - Saldo: G. <?= number_format((float) $aporte['saldo_disponible'], 0, ',', '.') ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>
                            </div>

                            <small>Elegí el aporte municipal que se utilizará para cubrir este gasto.</small>

                        </div>


                        <!-- SALDO DISPONIBLE -->
                        <div class="informacion-saldo-gasto" id="informacion-saldo">

                            <div class="icono-saldo-gasto">
                                <i class="bi bi-piggy-bank"></i>
                            </div>

                            <div>
                                <span>DISPONIBILIDAD DEL APORTE</span>
                                <p>Seleccioná un aporte para consultar su saldo disponible.</p>
                            </div>

                        </div>

                    </div>


                    <div class="separador-formulario-gasto"></div>


                    <!-- DATOS DEL GASTO -->
                    <div class="seccion-formulario-gasto">

                        <div class="titulo-seccion-formulario-gasto">
                            <span class="numero-seccion-gasto">02</span>

                            <div>
                                <h3>Datos del gasto</h3>
                                <p>Completá la información del gasto realizado.</p>
                            </div>
                        </div>


                        <div class="campos-dos-columnas-gasto">

                            <div class="campo-formulario-gasto">

                                <label for="fecha_gasto">
                                    Fecha del gasto
                                    <span>*</span>
                                </label>

                                <div class="campo-con-icono-gasto">
                                    <i class="bi bi-calendar3"></i>

                                    <input
                                        type="date"
                                        id="fecha_gasto"
                                        name="fecha_gasto"
                                        value="<?= esc(old('fecha_gasto', date('Y-m-d'))) ?>"
                                        required
                                    >
                                </div>

                            </div>


                            <div class="campo-formulario-gasto">

                                <label for="monto">
                                    Monto del gasto (G.)
                                    <span>*</span>
                                </label>

                                <div class="campo-con-icono-gasto campo-monto-gasto">
                                    <i class="bi bi-currency-exchange"></i>

                                    <input
                                        type="number"
                                        id="monto"
                                        name="monto"
                                        min="0.01"
                                        step="0.01"
                                        value="<?= esc(old('monto')) ?>"
                                        placeholder="Ej.: 150000"
                                        required
                                    >
                                </div>

                            </div>

                        </div>


                        <div class="campo-formulario-gasto campo-descripcion-gasto">

                            <label for="descripcion">Descripción</label>

                            <div class="campo-con-icono-gasto campo-textarea-gasto">
                                <i class="bi bi-card-text"></i>

                                <textarea
                                    id="descripcion"
                                    name="descripcion"
                                    placeholder="Detalle del gasto realizado..."
                                ><?= esc(old('descripcion') ?? '') ?></textarea>
                            </div>

                            <small>Describí brevemente en qué se utilizaron los recursos.</small>

                        </div>

                    </div>


                    <!-- ACCIONES -->
                    <div class="acciones-formulario-gasto">

                        <a href="<?= base_url('finanzas/gastos') ?>" class="boton-cancelar-gasto">
                            <i class="bi bi-x-circle"></i>
                            Cancelar
                        </a>

                        <button type="submit" class="boton-guardar-gasto">
                            <i class="bi bi-check-circle"></i>
                            Guardar gasto
                        </button>

                    </div>

                </form>

            </div>

        <?php else: ?>

            <!-- SIN APORTES DISPONIBLES -->
            <div class="sin-aportes-gastos">

                <div class="icono-sin-aportes-gastos">
                    <i class="bi bi-exclamation-circle"></i>
                </div>

                <h3>No hay aportes disponibles</h3>

                <p>
                    No hay aportes municipales con saldo disponible para registrar gastos.
                    Primero debés registrar un aporte municipal o verificar sus saldos.
                </p>

                <a href="<?= base_url('finanzas/aportes') ?>" class="boton-ir-aportes-gastos">
                    <i class="bi bi-bank"></i>
                    Consultar aportes municipales
                </a>

            </div>

        <?php endif; ?>

    </div>


    <!-- ACTUALIZACIÓN DEL SALDO -->
    <script>
        const selectorAporte = document.getElementById('id_aporte');
        const informacionSaldo = document.getElementById('informacion-saldo');

        function actualizarSaldoAporte() {

            if (!selectorAporte || !informacionSaldo) {
                return;
            }

            const opcion = selectorAporte.options[selectorAporte.selectedIndex];

            if (!selectorAporte.value) {

                informacionSaldo.innerHTML = `
                    <div class="icono-saldo-gasto">
                        <i class="bi bi-piggy-bank"></i>
                    </div>

                    <div>
                        <span>DISPONIBILIDAD DEL APORTE</span>
                        <p>Seleccioná un aporte para consultar su saldo disponible.</p>
                    </div>
                `;

                return;
            }

            const saldo = Number(opcion.dataset.saldo);

            informacionSaldo.innerHTML = `
                <div class="icono-saldo-gasto">
                    <i class="bi bi-piggy-bank"></i>
                </div>

                <div>
                    <span>DISPONIBILIDAD DEL APORTE</span>
                    <p>Saldo disponible de este aporte: <strong>G. ${saldo.toLocaleString('es-PY')}</strong></p>
                </div>
            `;
        }

        if (selectorAporte) {
            selectorAporte.addEventListener('change', actualizarSaldoAporte);
            actualizarSaldoAporte();
        }
    </script>

</body>
</html>
