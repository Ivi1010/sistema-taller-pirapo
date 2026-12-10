<?php
$movimientos = $movimientos ?? [];
$esAdmin     = ((session()->get('rol') ?? '') === 'Administrador');
$entradas    = 0;
$salidas     = 0;

foreach ($movimientos as $mov) {
    $tipo = strtolower((string) ($mov['tipo_movimiento'] ?? ''));
    if ($tipo === 'entrada') {
        $entradas++;
    } elseif ($tipo === 'salida') {
        $salidas++;
    }
}
?>
<?= view('layouts/_head', ['titulo' => 'Movimientos de inventario', 'extraCss' => ['assets/css/transacciones.css']]) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Inventario</span>
            <h1>Movimientos de inventario</h1>
            <p>Historial completo de entradas y salidas expresadas en la unidad base de cada producto.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('inventario') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
            <?php if ($esAdmin): ?>
                <a href="<?= base_url('inventario/movimientos/entrada') ?>" class="btn-taller btn-taller-primario">
                    <i class="bi bi-box-arrow-in-down"></i> Registrar entrada manual
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <div class="grid-kpi">
        <article class="tarjeta-kpi kpi-bordo">
            <span class="kpi-etiqueta">Total movimientos</span>
            <strong class="kpi-valor"><?= count($movimientos) ?></strong>
        </article>
        <article class="tarjeta-kpi kpi-exito">
            <span class="kpi-etiqueta">Entradas</span>
            <strong class="kpi-valor"><?= $entradas ?></strong>
        </article>
        <article class="tarjeta-kpi kpi-advertencia">
            <span class="kpi-etiqueta">Salidas</span>
            <strong class="kpi-valor"><?= $salidas ?></strong>
        </article>
    </div>

    <section class="tarjeta-sistema" data-lista>
        <div class="barra-filtros">
            <div class="buscador-caja">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" data-buscar placeholder="Buscar por producto, marca, color o código..." aria-label="Buscar movimiento">
            </div>

            <div class="grupo-pildoras" role="group" aria-label="Filtrar por tipo">
                <button type="button" class="pildora-filtro activa" data-filtro="">Todos</button>
                <button type="button" class="pildora-filtro" data-filtro="entrada">Entradas</button>
                <button type="button" class="pildora-filtro" data-filtro="salida">Salidas</button>
            </div>

            <span class="badge-conteo" data-contador></span>
        </div>

        <?php if (!empty($movimientos)): ?>
            <div class="tabla-contenedor">
                <table class="tabla-sistema">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Producto</th>
                            <th>Variante</th>
                            <th>Tipo</th>
                            <th class="num">Cantidad</th>
                            <th>Origen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movimientos as $m): ?>
                            <?php
                            $tipoRaw  = strtolower((string) ($m['tipo_movimiento'] ?? ''));
                            $esEnt    = ($tipoRaw === 'entrada');
                            $partesVar = array_filter([
                                $m['nombre_marca'] ?? '',
                                $m['nombre_color'] ?? '',
                                !empty($m['codigo_variante']) ? 'Cód. ' . $m['codigo_variante'] : '',
                            ]);
                            $textoVar = !empty($partesVar) ? implode(' · ', $partesVar) : 'General';
                            $cantFmt  = number_format((float) ($m['cantidad'] ?? 0), 2, ',', '.');
                            $cantFmt  = rtrim(rtrim($cantFmt, '0'), ',');
                            $unidad   = $m['abreviatura'] ?? $m['nombre_unidad'] ?? '';
                            $origen   = !empty($m['id_compra'])
                                ? 'Compra #' . $m['id_compra']
                                : (!empty($m['id_venta']) ? 'Venta #' . $m['id_venta'] : 'Registro manual');
                            $textoBusq = mb_strtolower(($m['nombre_producto'] ?? '') . ' ' . $textoVar . ' ' . $origen, 'UTF-8');
                            ?>
                            <tr data-estado="<?= esc($tipoRaw) ?>" data-texto="<?= esc($textoBusq) ?>">
                                <td><?= !empty($m['fecha']) ? esc(date('d/m/Y', strtotime($m['fecha']))) : '—' ?></td>
                                <td><strong><?= esc($m['nombre_producto'] ?? '') ?></strong></td>
                                <td><?= esc($textoVar) ?></td>
                                <td>
                                    <span class="estado-badge <?= $esEnt ? 'estado-ok' : 'estado-alerta' ?>">
                                        <?= esc(ucfirst($tipoRaw)) ?>
                                    </span>
                                </td>
                                <td class="num">
                                    <strong><?= $esEnt ? '+' : '-' ?><?= esc($cantFmt) ?> <?= esc($unidad) ?></strong>
                                </td>
                                <td>
                                    <?php if (!empty($m['id_compra']) && $esAdmin): ?>
                                        <a href="<?= base_url('compras/ver/' . $m['id_compra']) ?>" class="enlace-suave"><?= esc($origen) ?></a>
                                    <?php elseif (!empty($m['id_venta']) && $esAdmin): ?>
                                        <a href="<?= base_url('ventas/ver/' . $m['id_venta']) ?>" class="enlace-suave"><?= esc($origen) ?></a>
                                    <?php else: ?>
                                        <span class="texto-suave"><?= esc($origen) ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="estado-vacio" data-sin-coincidencias hidden>
                <i class="bi bi-search"></i>
                <p>No se encontraron movimientos con ese criterio.</p>
            </div>
        <?php else: ?>
            <div class="estado-vacio">
                <i class="bi bi-arrow-left-right"></i>
                <p>Todavía no existen movimientos registrados en el inventario.</p>
            </div>
        <?php endif; ?>
    </section>

<?= view('layouts/_pie', ['extraJs' => ['assets/js/transacciones.js']]) ?>
