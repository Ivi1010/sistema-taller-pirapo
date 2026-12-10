<?php
$producto                  = $producto ?? [];
$variantes                 = $variantes ?? [];
$presentacionesSinVariante = $presentacionesSinVariante ?? [];
$stockHistorico            = (float) ($stockHistorico ?? 0);
$movimientos               = $movimientos ?? [];
$esAdmin                   = ((session()->get('rol') ?? '') === 'Administrador');

$abrev    = $producto['abreviatura'] ?? ($producto['unidad_medida'] ?? '');
$stockFmt = rtrim(rtrim(number_format((float) ($producto['stock_actual'] ?? 0), 2, ',', '.'), '0'), ',');
$estado   = (string) ($producto['estado_stock'] ?? 'Sin stock');
$clsEst   = $estado === 'Disponible' ? 'estado-ok' : ($estado === 'Stock bajo' ? 'estado-alerta' : 'estado-error');
?>
<?= view('layouts/_head', ['titulo' => $titulo ?? 'Detalle del producto', 'extraCss' => ['assets/css/inventario.css']]) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Inventario</span>
            <h1><?= esc($producto['nombre_producto'] ?? 'Producto') ?></h1>
            <p>
                Categoría: <strong><?= esc($producto['nombre_categoria'] ?? '—') ?></strong>
                · Unidad base: <strong><?= esc($producto['unidad_medida'] ?? '') ?> (<?= esc($abrev) ?>)</strong>
            </p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('inventario/productos') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
            <?php if ($esAdmin): ?>
                <a href="<?= base_url('inventario/productos/editar/' . $producto['id_producto']) ?>" class="btn-taller btn-taller-primario">
                    <i class="bi bi-pencil"></i> Editar producto
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <div class="grid-kpi">
        <article class="tarjeta-kpi kpi-bordo">
            <span class="kpi-etiqueta">Stock total disponible</span>
            <strong class="kpi-valor"><?= esc($stockFmt) ?> <?= esc($abrev) ?></strong>
        </article>
        <article class="tarjeta-kpi">
            <span class="kpi-etiqueta">Estado de stock</span>
            <strong class="kpi-valor"><span class="estado-badge <?= $clsEst ?>"><?= esc($estado) ?></span></strong>
        </article>
        <article class="tarjeta-kpi">
            <span class="kpi-etiqueta">Variantes registradas</span>
            <strong class="kpi-valor"><?= count($variantes) ?></strong>
        </article>
    </div>

    <section class="tarjeta-sistema mb-4">
        <div class="tarjeta-cabecera">
            <div class="tarjeta-icono"><i class="bi bi-layers"></i></div>
            <div>
                <h2>Variantes y presentaciones</h2>
                <p>Desglose de existencias, atributos específicos y precios de venta.</p>
            </div>
        </div>

        <?php if (!empty($variantes)): ?>
            <div class="inv-variantes-detalle">
                <?php foreach ($variantes as $idx => $v): ?>
                    <?php
                    $stockVar = rtrim(rtrim(number_format((float) ($v['stock'] ?? 0), 2, ',', '.'), '0'), ',');
                    $tituloVar = trim(implode(' · ', array_filter([
                        $v['nombre_marca'] ?? '',
                        $v['nombre_color'] ?? '',
                        !empty($v['codigo_variante']) ? 'Cód. ' . $v['codigo_variante'] : '',
                    ])));
                    $atributos = $v['atributos'] ?? [];
                    $presVar   = $v['presentaciones'] ?? [];
                    ?>
                    <article class="inv-variante">
                        <div class="inv-variante-cab">
                            <div>
                                <strong class="inv-variante-titulo">
                                    Variante <?= $idx + 1 ?><?= $tituloVar !== '' ? ' — ' . esc($tituloVar) : '' ?>
                                </strong>
                                <?php if (!empty($v['descripcion_variante'])): ?>
                                    <small class="d-block texto-suave"><?= esc($v['descripcion_variante']) ?></small>
                                <?php endif; ?>
                            </div>
                            <span class="estado-badge estado-bordo">Stock: <?= esc($stockVar) ?> <?= esc($abrev) ?></span>
                        </div>

                        <?php if (!empty($atributos)): ?>
                            <div class="inv-atributos-lista mb-3">
                                <?php foreach ($atributos as $attr): ?>
                                    <?php if (($attr['valor'] ?? '') !== ''): ?>
                                        <span class="estado-badge estado-rosa">
                                            <?= esc($attr['nombre_atributo']) ?>: <strong><?= esc($attr['valor']) ?></strong>
                                        </span>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($presVar)): ?>
                            <div class="tabla-contenedor">
                                <table class="tabla-sistema">
                                    <thead>
                                        <tr>
                                            <th>Presentación</th>
                                            <th class="num">Equivalencia</th>
                                            <th class="num">Precio venta</th>
                                            <th>Contenido variable</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($presVar as $p): ?>
                                            <?php $fac = rtrim(rtrim(number_format((float) ($p['factor_conversion'] ?? 0), 4, ',', '.'), '0'), ','); ?>
                                            <tr>
                                                <td><strong><?= esc($p['nombre_presentacion']) ?></strong></td>
                                                <td class="num"><?= esc($fac) ?> <?= esc($abrev) ?></td>
                                                <td class="num"><strong><?= esc(formatear_gs($p['precio_venta'] ?? 0)) ?></strong></td>
                                                <td><?= !empty($p['permite_contenido_variable']) ? 'Sí' : 'No' ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="texto-suave mb-0">Sin presentaciones registradas para esta variante.</p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($presentacionesSinVariante)): ?>
            <div class="inv-variante mt-3">
                <div class="inv-variante-cab">
                    <strong class="inv-variante-titulo">Presentaciones generales (sin variante)</strong>
                    <?php if ($stockHistorico != 0.0): ?>
                        <span class="estado-badge estado-neutro">Stock histórico: <?= esc((string) $stockHistorico) ?> <?= esc($abrev) ?></span>
                    <?php endif; ?>
                </div>
                <div class="tabla-contenedor">
                    <table class="tabla-sistema">
                        <thead>
                            <tr>
                                <th>Presentación</th>
                                <th class="num">Equivalencia</th>
                                <th class="num">Precio venta</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($presentacionesSinVariante as $ps): ?>
                                <tr>
                                    <td><strong><?= esc($ps['nombre_presentacion']) ?></strong></td>
                                    <td class="num"><?= esc(rtrim(rtrim(number_format((float) ($ps['factor_conversion'] ?? 0), 4, ',', '.'), '0'), ',')) ?> <?= esc($abrev) ?></td>
                                    <td class="num"><strong><?= esc(formatear_gs($ps['precio_venta'] ?? 0)) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <?php if (empty($variantes) && empty($presentacionesSinVariante)): ?>
            <div class="estado-vacio"><p>Este producto no tiene variantes ni presentaciones cargadas.</p></div>
        <?php endif; ?>
    </section>

    <section class="tarjeta-sistema">
        <div class="tarjeta-cabecera">
            <div class="tarjeta-icono"><i class="bi bi-clock-history"></i></div>
            <div>
                <h2>Últimos movimientos</h2>
                <p>Registros recientes asociados a este producto.</p>
            </div>
        </div>

        <?php if (!empty($movimientos)): ?>
            <div class="tabla-contenedor">
                <table class="tabla-sistema">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Variante</th>
                            <th>Tipo</th>
                            <th class="num">Cantidad</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movimientos as $mov): ?>
                            <?php
                            $esEnt = strtolower((string) ($mov['tipo_movimiento'] ?? '')) === 'entrada';
                            $varTxt = implode(' · ', array_filter([
                                $mov['nombre_marca'] ?? '',
                                $mov['nombre_color'] ?? '',
                                !empty($mov['codigo_variante']) ? 'Cód. ' . $mov['codigo_variante'] : '',
                            ]));
                            $cantMov = rtrim(rtrim(number_format((float) ($mov['cantidad'] ?? 0), 2, ',', '.'), '0'), ',');
                            ?>
                            <tr>
                                <td><?= !empty($mov['fecha']) ? esc(date('d/m/Y', strtotime($mov['fecha']))) : '—' ?></td>
                                <td><?= $varTxt !== '' ? esc($varTxt) : '<span class="texto-suave">General</span>' ?></td>
                                <td>
                                    <span class="estado-badge <?= $esEnt ? 'estado-ok' : 'estado-alerta' ?>">
                                        <?= esc(ucfirst((string) $mov['tipo_movimiento'])) ?>
                                    </span>
                                </td>
                                <td class="num"><strong><?= $esEnt ? '+' : '-' ?><?= esc($cantMov) ?> <?= esc($abrev) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="estado-vacio"><p>Todavía no se registraron movimientos para este producto.</p></div>
        <?php endif; ?>
    </section>

<?= view('layouts/_pie') ?>
