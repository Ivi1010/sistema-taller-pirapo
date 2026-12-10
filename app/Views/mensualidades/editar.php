<?php
$mensualidad = $mensualidad ?? [];
$pago        = $pago ?? [];
$mesesAcademicos = [
    2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
    7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre',
];
$anioActual = (int) date('Y');
?>
<?= view('layouts/_head', ['titulo' => 'Editar mensualidad']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Mensualidades</span>
            <h1>Editar pago de mensualidad</h1>
            <p>
                Alumna: <strong><?= esc(($mensualidad['nombre'] ?? '') . ' ' . ($mensualidad['apellido'] ?? '')) ?></strong>
                · Curso: <?= esc($mensualidad['nombre_curso'] ?? '') ?>
            </p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('mensualidades/alumna/' . $mensualidad['id_inscripcion']) ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <section class="tarjeta-sistema tarjeta-formulario-angosta">
        <div class="tarjeta-cabecera">
            <div class="tarjeta-icono"><i class="bi bi-pencil-square"></i></div>
            <div>
                <h2>Modificar datos del pago</h2>
                <p>Podés corregir el período, la fecha de cobro o el monto en Guaraníes.</p>
            </div>
        </div>

        <form action="<?= base_url('mensualidades/actualizar/' . $mensualidad['id_mensualidad']) ?>" method="post">
            <?= csrf_field() ?>

            <div class="grid-formulario">
                <div class="campo-grupo">
                    <label for="mes">Mes <span class="requerido">*</span></label>
                    <select id="mes" name="mes" required>
                        <?php foreach ($mesesAcademicos as $num => $nombreMes): ?>
                            <option value="<?= $num ?>" <?= (int) old('mes', $mensualidad['mes'] ?? 2) === $num ? 'selected' : '' ?>>
                                <?= esc($nombreMes) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo-grupo">
                    <label for="anio">Año <span class="requerido">*</span></label>
                    <select id="anio" name="anio" required>
                        <?php for ($a = $anioActual - 2; $a <= $anioActual + 2; $a++): ?>
                            <option value="<?= $a ?>" <?= (int) old('anio', $mensualidad['anio'] ?? $anioActual) === $a ? 'selected' : '' ?>><?= $a ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="campo-grupo">
                    <label for="monto_pagado">Monto pagado (Gs.) <span class="requerido">*</span></label>
                    <div class="input-prefijo-gs">
                        <span class="prefijo">Gs.</span>
                        <input type="text"
                               inputmode="numeric"
                               id="monto_pagado"
                               name="monto_pagado"
                               data-moneda-gs
                               data-min="1"
                               value="<?= esc(old('monto_pagado', formatear_input_gs($pago['monto_pagado'] ?? 10000))) ?>"
                               placeholder="Ej: 10.000"
                               required>
                    </div>
                </div>

                <div class="campo-grupo">
                    <label for="fecha_pago">Fecha de pago <span class="requerido">*</span></label>
                    <input type="date"
                           id="fecha_pago"
                           name="fecha_pago"
                           value="<?= esc(old('fecha_pago', $pago['fecha_pago'] ?? date('Y-m-d'))) ?>"
                           required>
                </div>
            </div>

            <div class="barra-acciones-form">
                <a href="<?= base_url('mensualidades/alumna/' . $mensualidad['id_inscripcion']) ?>" class="btn-taller btn-taller-suave">Cancelar</a>
                <button type="submit" class="btn-taller btn-taller-primario">
                    <i class="bi bi-check-circle"></i> Guardar cambios
                </button>
            </div>
        </form>
    </section>

<?= view('layouts/_pie') ?>
