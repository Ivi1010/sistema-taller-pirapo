<?php
$alumna       = $alumna ?? [];
$anioActual   = (int) date('Y');
$mesActual    = (int) date('n');
$mesDefecto   = ($mesActual >= 2 && $mesActual <= 11) ? $mesActual : 2;
$mesesAcademicos = [
    2  => 'Febrero',
    3  => 'Marzo',
    4  => 'Abril',
    5  => 'Mayo',
    6  => 'Junio',
    7  => 'Julio',
    8  => 'Agosto',
    9  => 'Septiembre',
    10 => 'Octubre',
    11 => 'Noviembre',
];
?>
<?= view('layouts/_head', ['titulo' => 'Registrar mensualidad']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Mensualidades</span>
            <h1>Registrar pago de mensualidad</h1>
            <p>Podés registrar una cuota o varios meses consecutivos de forma automática.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('mensualidades/alumna/' . $alumna['id_inscripcion']) ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver al historial
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <div class="ficha-resumen mb-4">
        <div class="ficha-identidad">
            <span class="ficha-avatar" aria-hidden="true">
                <?= esc(mb_strtoupper(mb_substr((string) ($alumna['nombre'] ?? 'A'), 0, 1))) ?>
            </span>
            <div>
                <small class="texto-suave">Alumna seleccionada</small>
                <h2 class="h5 mb-0"><?= esc(($alumna['nombre'] ?? '') . ' ' . ($alumna['apellido'] ?? '')) ?></h2>
                <small class="texto-suave">Curso: <?= esc($alumna['nombre_curso'] ?? '') ?></small>
            </div>
        </div>
        <span class="estado-badge estado-rosa">Cuota fija: Gs. 10.000 / mes</span>
    </div>

    <div class="grid-dos-columnas">
        <section class="tarjeta-sistema">
            <div class="tarjeta-cabecera">
                <div class="tarjeta-icono"><i class="bi bi-calendar-plus"></i></div>
                <div>
                    <h2>Datos del cobro</h2>
                    <p>Ciclo lectivo de febrero a noviembre.</p>
                </div>
            </div>

            <form action="<?= base_url('mensualidades/guardar-varios') ?>" method="post" id="formRegistrarMensualidades">
                <?= csrf_field() ?>
                <input type="hidden" name="id_inscripcion" value="<?= esc($alumna['id_inscripcion']) ?>">

                <div class="grid-formulario">
                    <div class="campo-grupo">
                        <label for="anio">Año lectivo <span class="requerido">*</span></label>
                        <select id="anio" name="anio" required>
                            <?php for ($a = $anioActual - 1; $a <= $anioActual + 2; $a++): ?>
                                <option value="<?= $a ?>" <?= (int) old('anio', $anioActual) === $a ? 'selected' : '' ?>><?= $a ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="campo-grupo">
                        <label for="mes">Mes inicial <span class="requerido">*</span></label>
                        <select id="mes" name="mes" required>
                            <?php foreach ($mesesAcademicos as $num => $nombreMes): ?>
                                <option value="<?= $num ?>" <?= (int) old('mes', $mesDefecto) === $num ? 'selected' : '' ?>>
                                    <?= esc($nombreMes) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="campo-grupo">
                        <label for="cantidad">Cantidad de meses <span class="requerido">*</span></label>
                        <input type="number"
                               id="cantidad"
                               name="cantidad"
                               min="1"
                               max="10"
                               value="<?= esc(old('cantidad', 1)) ?>"
                               required>
                    </div>

                    <div class="campo-grupo">
                        <label for="fecha_pago">Fecha de pago <span class="requerido">*</span></label>
                        <input type="date"
                               id="fecha_pago"
                               name="fecha_pago"
                               value="<?= esc(old('fecha_pago', date('Y-m-d'))) ?>"
                               required>
                    </div>
                </div>

                <div class="barra-acciones-form">
                    <a href="<?= base_url('mensualidades/alumna/' . $alumna['id_inscripcion']) ?>" class="btn-taller btn-taller-suave">Cancelar</a>
                    <button type="submit" class="btn-taller btn-taller-primario">
                        <i class="bi bi-check-circle"></i> Registrar mensualidad
                    </button>
                </div>
            </form>
        </section>

        <aside class="tarjeta-sistema">
            <div class="tarjeta-cabecera">
                <div class="tarjeta-icono"><i class="bi bi-list-check"></i></div>
                <div>
                    <h2>Resumen de cuotas (<span id="cantidadMesesSeleccionados">1</span>)</h2>
                    <p>Vista previa de los meses incluidos en este pago.</p>
                </div>
            </div>

            <ul class="lista-meses-preview" id="listaMesesSeleccionados"></ul>

            <div class="resumen-total-caja">
                <span>Total a cobrar</span>
                <strong id="resumenTotalCobro">Gs. 10.000</strong>
            </div>
        </aside>
    </div>

<?= view('layouts/_pie', ['extraJs' => ['assets/js/modulos.js']]) ?>
