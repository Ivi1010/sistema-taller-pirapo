<?php
$alumna             = $alumna ?? [];
$mensualidades      = $mensualidades ?? [];
$totalMensualidades = (int) ($totalMensualidades ?? 10);
$pagadas            = (int) ($pagadas ?? 0);
$pendientes         = (int) ($pendientes ?? 0);
$cuentaPendiente    = (float) ($cuentaPendiente ?? 0);
$totalPagado        = (float) ($totalPagado ?? 0);
$rolUsuario         = (string) (session()->get('rol') ?? '');
$puedeGestionar     = in_array($rolUsuario, ['Administrador', 'Encargada de Alumnas'], true);

$mesesNombres = [
    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
];
?>
<?= view('layouts/_head', ['titulo' => 'Estado de mensualidades']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Mensualidades</span>
            <h1>Estado de cuenta</h1>
            <p>
                <strong><?= esc(($alumna['nombre'] ?? '') . ' ' . ($alumna['apellido'] ?? '')) ?></strong>
                · Nivel de curso: <?= esc($alumna['nombre_curso'] ?? '') ?>
                <?php if (!empty($alumna['cedula'])): ?>
                    · CI: <?= esc($alumna['cedula']) ?>
                <?php endif; ?>
            </p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('mensualidades') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
            <?php if ($puedeGestionar): ?>
                <a href="<?= base_url('mensualidades/registrar/' . $alumna['id_inscripcion']) ?>" class="btn-taller btn-taller-primario">
                    <i class="bi bi-plus-circle"></i> Registrar pago
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <div class="grid-kpi">
        <article class="tarjeta-kpi kpi-exito">
            <span class="kpi-etiqueta">Cuotas pagadas</span>
            <strong class="kpi-valor"><?= $pagadas ?> / <?= $totalMensualidades ?></strong>
        </article>
        <article class="tarjeta-kpi kpi-advertencia">
            <span class="kpi-etiqueta">Cuotas pendientes</span>
            <strong class="kpi-valor"><?= $pendientes ?></strong>
        </article>
        <article class="tarjeta-kpi kpi-bordo">
            <span class="kpi-etiqueta">Total abonado</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($totalPagado)) ?></strong>
        </article>
        <article class="tarjeta-kpi <?= $cuentaPendiente > 0 ? 'kpi-error' : 'kpi-exito' ?>">
            <span class="kpi-etiqueta">Saldo anual estimado</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($cuentaPendiente)) ?></strong>
        </article>
    </div>

    <?php $avance = $totalMensualidades > 0 ? min(100, round(($pagadas / $totalMensualidades) * 100)) : 0; ?>
    <section class="tarjeta-sistema mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <strong>Progreso del ciclo lectivo</strong>
            <span class="estado-badge estado-rosa"><?= $avance ?>% completado</span>
        </div>
        <div class="progreso-atelier" role="progressbar" aria-valuenow="<?= $avance ?>" aria-valuemin="0" aria-valuemax="100">
            <div class="progreso-atelier-barra" style="width: <?= $avance ?>%;"></div>
        </div>
    </section>

    <section class="tarjeta-sistema">
        <div class="tarjeta-cabecera">
            <div class="tarjeta-icono"><i class="bi bi-receipt"></i></div>
            <div>
                <h2>Historial de mensualidades</h2>
                <p>Ciclo académico de febrero a noviembre (Gs. 10.000 por cuota).</p>
            </div>
        </div>

        <?php if (!empty($mensualidades)): ?>
            <div class="tabla-contenedor">
                <table class="tabla-sistema">
                    <thead>
                        <tr>
                            <th>Período</th>
                            <th>Vencimiento</th>
                            <th>Estado cuota</th>
                            <th class="num">Monto</th>
                            <th>Fecha de pago</th>
                            <?php if ($puedeGestionar): ?>
                                <th class="centro">Acciones</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($mensualidades as $m): ?>
                            <?php
                            $numMes    = (int) ($m['mes'] ?? 0);
                            $nombreMes = ($mesesNombres[$numMes] ?? ('Mes ' . $numMes)) . ' ' . ($m['anio'] ?? '');
                            $pago      = $m['pago'] ?? null;
                            $estadoM   = (string) ($m['estado'] ?? '');
                            $badgeCls  = 'estado-neutro';
                            if ($estadoM === 'Pagada') {
                                $badgeCls = 'estado-ok';
                            } elseif ($estadoM === 'Pendiente') {
                                $badgeCls = 'estado-alerta';
                            } elseif ($estadoM === 'Vencida' || $estadoM === 'Anulada') {
                                $badgeCls = 'estado-error';
                            }
                            $pagoValido = ($estadoM === 'Pagada' && $pago && ($pago['estado'] ?? '') === 'Pagado');
                            ?>
                            <tr>
                                <td><strong><?= esc($nombreMes) ?></strong></td>
                                <td><?= !empty($m['fecha_vencimiento']) ? esc(date('d/m/Y', strtotime($m['fecha_vencimiento']))) : '—' ?></td>
                                <td>
                                    <span class="estado-badge <?= $badgeCls ?>"><?= esc($estadoM) ?></span>
                                    <?php if ($pago && ($pago['estado'] ?? '') === 'Anulado' && !empty($pago['motivo_anulacion'])): ?>
                                        <small class="d-block texto-suave mt-1">Motivo: <?= esc($pago['motivo_anulacion']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="num"><?= esc(formatear_gs($pago ? $pago['monto_pagado'] : ($m['monto'] ?? 10000))) ?></td>
                                <td><?= ($pago && !empty($pago['fecha_pago'])) ? esc(date('d/m/Y', strtotime($pago['fecha_pago']))) : '<span class="texto-suave">—</span>' ?></td>
                                <?php if ($puedeGestionar): ?>
                                    <td>
                                        <div class="acciones-fila centro">
                                            <?php if ($pagoValido): ?>
                                                <a href="<?= base_url('mensualidades/editar/' . $m['id_mensualidad']) ?>"
                                                   class="btn-taller btn-taller-suave btn-taller-sm"
                                                   title="Editar pago">
                                                    <i class="bi bi-pencil"></i> Editar
                                                </a>
                                                <button type="button"
                                                        class="btn-taller btn-taller-peligro btn-taller-sm js-abrir-anular"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalAnularPago"
                                                        data-action="<?= base_url('mensualidades/anular/' . $m['id_mensualidad']) ?>"
                                                        data-detalle="<?= esc($nombreMes) ?>">
                                                    <i class="bi bi-x-circle"></i> Anular
                                                </button>
                                            <?php else: ?>
                                                <span class="texto-suave">Sin acciones</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="estado-vacio">
                <i class="bi bi-calendar-x"></i>
                <p>Esta alumna todavía no tiene pagos de mensualidad registrados.</p>
                <?php if ($puedeGestionar): ?>
                    <a href="<?= base_url('mensualidades/registrar/' . $alumna['id_inscripcion']) ?>" class="btn-taller btn-taller-primario">
                        <i class="bi bi-plus-circle"></i> Registrar primera mensualidad
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>

    <?php if ($puedeGestionar): ?>
        <div class="modal fade modal-taller" id="modalAnularPago" tabindex="-1" aria-labelledby="tituloModalAnular" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="formAnularPago" method="post" action="">
                        <?= csrf_field() ?>
                        <div class="modal-header">
                            <h2 class="modal-title h5" id="tituloModalAnular">Anular pago de mensualidad</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-3">
                                Estás por anular el pago de <strong id="detalleAnularPago"></strong>.
                                La cuota conservará su registro histórico de anulación.
                            </p>
                            <div class="campo-grupo">
                                <label for="motivo_anulacion">Motivo de anulación <span class="requerido">*</span></label>
                                <textarea id="motivo_anulacion"
                                          name="motivo_anulacion"
                                          rows="3"
                                          maxlength="255"
                                          placeholder="Indicá el motivo de la anulación..."
                                          required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn-taller btn-taller-suave" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn-taller btn-taller-peligro">
                                <i class="bi bi-x-circle"></i> Confirmar anulación
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>

<?= view('layouts/_pie', ['extraJs' => ['assets/js/modulos.js']]) ?>
