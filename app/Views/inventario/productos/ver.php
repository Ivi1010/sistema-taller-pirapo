<?php
$producto = $producto ?? [];
$variantes = $variantes ?? [];
$presentacionesSinVariante = $presentacionesSinVariante ?? [];
$movimientos = $movimientos ?? [];
$stockHistorico = (float) ($stockHistorico ?? 0);
$titulo = $titulo ?? 'Detalle del producto';

$abreviatura = (string) ($producto['abreviatura'] ?? '');
$nombreUnidad = (string) ($producto['nombre_unidad'] ?? '');

// Stock con equivalencia en metros cuando la unidad es cm.
$formatearStock = function ($valor) use ($abreviatura) {
    $v = (float) $valor;
    $texto = ($v == floor($v))
        ? number_format($v, 0, ',', '.')
        : number_format($v, 2, ',', '.');

    $extra = '';

    if (strtolower($abreviatura) === 'cm' && abs($v) >= 100) {
        $m = $v / 100;
        $extra = number_format($m, ($m == floor($m)) ? 0 : 2, ',', '.') . ' m';
    }

    return [$texto, $extra];
};

$factor = function ($valor) {
    $texto = rtrim(rtrim(number_format((float) $valor, 4, ',', '.'), '0'), ',');

    return $texto === '' ? '0' : $texto;
};

$claseEstado = function ($estado) {
    return match ($estado) {
        'Disponible' => 'inv-estado-disponible',
        'Stock bajo' => 'inv-estado-bajo',
        default      => 'inv-estado-agotado',
    };
};

// Muestra el valor de una característica (los booleanos como Sí / No).
$valorAtributo = function (array $atributo) {
    $valor = (string) ($atributo['valor'] ?? '');
    $tipo = strtolower((string) ($atributo['tipo_dato'] ?? ''));

    if ($tipo === 'booleano') {
        return $valor === '1' ? 'Sí' : ($valor === '0' ? 'No' : $valor);
    }

    return $valor;
};

$nombreAtributo = function (array $atributo) {
    return $atributo['nombre_atributo'] ?? ('Característica #' . ($atributo['id_atributo'] ?? ''));
};

$cantidadPresentaciones = count($producto['presentaciones'] ?? []);

[$stockTotalTexto, $stockTotalExtra] = $formatearStock($producto['stock_actual'] ?? 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/inventario.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<?= view('layouts/_barra_superior') ?>
<?= view('layouts/_menu') ?>

<div class="contenedor inv-pagina">

    <div class="inv-encabezado">
        <div>
            <span class="inv-etiqueta">INVENTARIO</span>
            <h1>Detalle del producto</h1>
            <p class="inv-subtitulo-pagina">Variantes, presentaciones, existencias y últimos movimientos.</p>
        </div>

        <div class="inv-acciones-cab">
            <a href="<?= site_url('inventario/productos/editar/' . $producto['id_producto']) ?>"
               class="inv-btn inv-btn-primario">
                <i class="bi bi-pencil-square"></i> Editar producto
            </a>
            <a href="<?= site_url('inventario/productos') ?>" class="inv-btn">
                <i class="bi bi-arrow-left"></i> Volver al inventario
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="inv-mensaje inv-mensaje-ok"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="inv-mensaje inv-mensaje-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <!-- PRODUCTO -->
    <section class="inv-hero">
        <div class="inv-hero-icono"><i class="bi bi-box-seam"></i></div>
        <div>
            <h2><?= esc($producto['nombre_producto']) ?></h2>
            <p>
                <i class="bi bi-tag"></i> <?= esc($producto['nombre_categoria']) ?>
                &nbsp;·&nbsp;
                <i class="bi bi-rulers"></i> Se controla en <?= esc($nombreUnidad) ?>
                <?= $abreviatura !== '' ? '(' . esc($abreviatura) . ')' : '' ?>
            </p>
        </div>
    </section>

    <!-- RESUMEN -->
    <section class="inv-resumen">
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Stock total</span>
            <span class="inv-kpi-valor">
                <?= esc($stockTotalTexto) ?> <small><?= esc($abreviatura) ?></small>
            </span>
            <?php if ($stockTotalExtra !== ''): ?>
                <span class="inv-ayuda">= <?= esc($stockTotalExtra) ?></span>
            <?php endif; ?>
        </div>

        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Estado</span>
            <span class="inv-kpi-valor" style="font-size:16px;">
                <span class="inv-estado <?= $claseEstado($producto['estado_stock'] ?? '') ?>">
                    <?= esc($producto['estado_stock'] ?? '') ?>
                </span>
            </span>
        </div>

        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Variantes</span>
            <span class="inv-kpi-valor"><?= count($variantes) ?></span>
        </div>

        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Presentaciones</span>
            <span class="inv-kpi-valor"><?= $cantidadPresentaciones ?></span>
        </div>
    </section>

    <!-- VARIANTES -->
    <?php foreach ($variantes as $indice => $variante): ?>

        <?php
            $nombreVariante = trim(implode(' · ', array_filter([
                $variante['nombre_marca'] ?? '',
                $variante['nombre_color'] ?? '',
            ])));

            [$stockTexto, $stockExtra] = $formatearStock($variante['stock_actual'] ?? 0);
            $presentacionesVariante = $variante['presentaciones'] ?? [];
            $atributosVariante = $variante['atributos'] ?? [];
        ?>

        <section class="inv-card">

            <div class="inv-var-cab">
                <div>
                    <h3>
                        Variante <?= $indice + 1 ?>
                        <?= $nombreVariante !== '' ? '— ' . esc($nombreVariante) : '' ?>
                    </h3>

                    <?php if (!empty($variante['codigo_variante'])): ?>
                        <span class="inv-codigo"><?= esc($variante['codigo_variante']) ?></span>
                    <?php endif; ?>

                    <?php if (!empty($variante['descripcion_variante'])): ?>
                        <span class="inv-prod-sub"><?= esc($variante['descripcion_variante']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="inv-var-stock">
                    <span class="inv-stock"><?= esc($stockTexto) ?> <?= esc($abreviatura) ?></span>
                    <?php if ($stockExtra !== ''): ?>
                        <span class="inv-stock-extra">= <?= esc($stockExtra) ?></span>
                    <?php endif; ?>
                    <span class="inv-estado <?= $claseEstado($variante['estado_stock'] ?? '') ?>">
                        <?= esc($variante['estado_stock'] ?? '') ?>
                    </span>
                </div>
            </div>

            <?php if (!empty($atributosVariante)): ?>
                <div class="inv-atributos-lista" style="margin-bottom:16px;">
                    <?php foreach ($atributosVariante as $atributo): ?>
                        <?php if (!is_array($atributo) || $valorAtributo($atributo) === '') { continue; } ?>
                        <div class="inv-atributo">
                            <span><?= esc($nombreAtributo($atributo)) ?></span>
                            <?= esc($valorAtributo($atributo)) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($presentacionesVariante)): ?>
                <div class="inv-tabla-wrap">
                    <table class="inv-tabla" style="min-width:480px;">
                        <thead>
                            <tr>
                                <th>Presentación</th>
                                <th class="num">Equivale a</th>
                                <th class="num">Precio de venta</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($presentacionesVariante as $p): ?>
                                <tr>
                                    <td><?= esc($p['nombre_presentacion']) ?></td>
                                    <td class="num"><?= esc($factor($p['factor_conversion'])) ?> <?= esc($abreviatura) ?></td>
                                    <td class="num">₲ <?= number_format((float) $p['precio_venta'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="inv-vacio">Esta variante todavía no tiene presentaciones. Agregalas desde "Editar producto".</div>
            <?php endif; ?>

        </section>

    <?php endforeach; ?>

    <?php if (empty($variantes)): ?>
        <section class="inv-card">
            <div class="inv-vacio">Este producto no tiene variantes registradas.</div>
        </section>
    <?php endif; ?>

    <!-- PRESENTACIONES GENERALES / HISTÓRICO -->
    <?php if (!empty($presentacionesSinVariante) || $stockHistorico != 0): ?>
        <section class="inv-card">
            <div class="inv-card-cab">
                <div>
                    <h2>Registros sin variante</h2>
                    <p>Datos anteriores que no están asociados a una variante.</p>
                </div>
            </div>

            <?php if ($stockHistorico != 0): ?>
                <?php [$histTexto] = $formatearStock($stockHistorico); ?>
                <p>Stock histórico: <strong><?= esc($histTexto) ?> <?= esc($abreviatura) ?></strong></p>
            <?php endif; ?>

            <?php if (!empty($presentacionesSinVariante)): ?>
                <div class="inv-chips">
                    <?php foreach ($presentacionesSinVariante as $p): ?>
                        <span class="inv-chip">
                            <strong><?= esc($p['nombre_presentacion']) ?></strong>
                            (<?= esc($factor($p['factor_conversion'])) ?> <?= esc($abreviatura) ?>)
                            ₲<?= number_format((float) $p['precio_venta'], 0, ',', '.') ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <!-- ÚLTIMOS MOVIMIENTOS -->
    <section class="inv-card">
        <div class="inv-card-cab">
            <div>
                <h2>Últimos movimientos</h2>
                <p>Entradas por compras y salidas por ventas, en <?= esc($abreviatura ?: 'la unidad de control') ?>.</p>
            </div>
        </div>

        <?php if (!empty($movimientos)): ?>
            <div class="inv-tabla-wrap">
                <table class="inv-tabla" style="min-width:520px;">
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
                                $esEntrada = strtolower((string) $mov['tipo_movimiento']) === 'entrada';
                                $detalleMov = trim(implode(' · ', array_filter([
                                    $mov['nombre_marca'] ?? '',
                                    $mov['nombre_color'] ?? '',
                                    $mov['codigo_variante'] ?? '',
                                ])));
                                [$cantidadTexto] = $formatearStock($mov['cantidad']);
                            ?>
                            <tr>
                                <td><?= esc(date('d/m/Y', strtotime($mov['fecha']))) ?></td>
                                <td><?= $detalleMov !== '' ? esc($detalleMov) : '<span class="inv-prod-sub">—</span>' ?></td>
                                <td>
                                    <span class="<?= $esEntrada ? 'inv-mov-entrada' : 'inv-mov-salida' ?>">
                                        <?= $esEntrada ? 'Entrada' : 'Salida' ?>
                                    </span>
                                </td>
                                <td class="num">
                                    <span class="<?= $esEntrada ? 'inv-mov-entrada' : 'inv-mov-salida' ?>">
                                        <?= $esEntrada ? '+' : '−' ?><?= esc($cantidadTexto) ?> <?= esc($abreviatura) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="inv-vacio">Todavía no hay movimientos. El stock se carga al registrar una compra.</div>
        <?php endif; ?>
    </section>

</div>

</body>
</html>