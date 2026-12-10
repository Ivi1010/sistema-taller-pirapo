<?php
$aportes         = $aportes ?? [];
$totalAportes    = (float) ($totalAportes ?? 0);
$cantidadAportes = (int) ($cantidadAportes ?? count($aportes));
?>
<?= view('layouts/_head', ['titulo' => 'Aportes municipales']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Finanzas</span>
            <h1>Aportes municipales</h1>
            <p>Historial de aportes recibidos para el funcionamiento del taller.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('finanzas') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver a Finanzas
            </a>
            <a href="<?= base_url('finanzas/aportes/crear') ?>" class="btn-taller btn-taller-primario">
                <i class="bi bi-plus-circle"></i> Registrar aporte
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <div class="grid-kpi">
        <article class="tarjeta-kpi kpi-bordo">
            <span class="kpi-etiqueta">Aportes registrados</span>
            <strong class="kpi-valor"><?= $cantidadAportes ?></strong>
        </article>
        <article class="tarjeta-kpi kpi-exito">
            <span class="kpi-etiqueta">Monto total recibido</span>
            <strong class="kpi-valor"><?= esc(formatear_gs($totalAportes)) ?></strong>
        </article>
    </div>

    <section class="tarjeta-sistema">
        <div class="barra-filtros">
            <div class="buscador-caja">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search"
                       data-tabla-buscar="#tablaAportes"
                       placeholder="Buscar aporte por descripción o fecha..."
                       aria-label="Buscar aporte">
            </div>
        </div>

        <?php if (!empty($aportes)): ?>
            <div class="tabla-contenedor">
                <table class="tabla-sistema" id="tablaAportes">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Fecha</th>
                            <th>Descripción</th>
                            <th class="num">Monto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($aportes as $a): ?>
                            <?php $fechaFmt = !empty($a['fecha_aporte']) ? date('d/m/Y', strtotime($a['fecha_aporte'])) : '—'; ?>
                            <tr data-fila-dato
                                data-busqueda="<?= esc(mb_strtolower($fechaFmt . ' ' . ($a['descripcion'] ?? ''), 'UTF-8')) ?>">
                                <td class="id-registro">#<?= esc($a['id_aporte']) ?></td>
                                <td><?= esc($fechaFmt) ?></td>
                                <td><?= !empty($a['descripcion']) ? esc($a['descripcion']) : '<span class="texto-suave">Sin descripción</span>' ?></td>
                                <td class="num"><strong><?= esc(formatear_gs($a['monto'] ?? 0)) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="estado-vacio fila-oculta" data-vacio-para="#tablaAportes">
                <i class="bi bi-search"></i>
                <p>No hay aportes que coincidan con tu búsqueda.</p>
            </div>
        <?php else: ?>
            <div class="estado-vacio">
                <i class="bi bi-building-check"></i>
                <p>Todavía no se han registrado aportes municipales.</p>
                <a href="<?= base_url('finanzas/aportes/crear') ?>" class="btn-taller btn-taller-primario">
                    <i class="bi bi-plus-circle"></i> Registrar primer aporte
                </a>
            </div>
        <?php endif; ?>
    </section>

<?= view('layouts/_pie') ?>
