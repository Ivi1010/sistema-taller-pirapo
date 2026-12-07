<?php
$movimientos = $movimientos ?? [];

$totalEntradas = 0;
$totalSalidas = 0;

foreach ($movimientos as $m) {
    if (strtolower((string) ($m['tipo_movimiento'] ?? '')) === 'entrada') {
        $totalEntradas++;
    } else {
        $totalSalidas++;
    }
}

// Cantidad con unidad; en centímetros agrega la equivalencia en metros.
$formatearCantidad = function ($valor, $abreviatura) {
    $v = (float) $valor;
    $texto = ($v == floor($v))
        ? number_format($v, 0, ',', '.')
        : number_format($v, 2, ',', '.');

    $texto .= $abreviatura !== '' ? ' ' . $abreviatura : '';

    if (strtolower((string) $abreviatura) === 'cm' && abs($v) >= 100) {
        $m = $v / 100;
        $texto .= ' (' . number_format($m, ($m == floor($m)) ? 0 : 2, ',', '.') . ' m)';
    }

    return $texto;
};
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Movimientos de inventario') ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/inventario.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/transacciones.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<?= view('layouts/_barra_superior') ?>
<?= view('layouts/_menu') ?>

<div class="contenedor inv-pagina">

    <div class="inv-encabezado">
        <div>
            <span class="inv-etiqueta">INVENTARIO</span>
            <h1>Movimientos de inventario</h1>
            <p class="inv-subtitulo-pagina">
                Historial de entradas (compras) y salidas (ventas), en la unidad de control de cada producto.
            </p>
        </div>

        <div class="inv-acciones-cab">
            <a href="<?= site_url('inventario/productos') ?>" class="inv-btn">
                <i class="bi bi-box-seam"></i> Ver productos
            </a>
            <a href="<?= base_url('inventario') ?>" class="inv-btn">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="inv-mensaje inv-mensaje-ok"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="inv-mensaje inv-mensaje-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <!-- RESUMEN -->
    <section class="inv-resumen">
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Movimientos</span>
            <span class="inv-kpi-valor"><?= count($movimientos) ?></span>
        </div>
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Entradas</span>
            <span class="inv-kpi-valor" style="color:#287344;"><?= $totalEntradas ?></span>
        </div>
        <div class="inv-kpi">
            <span class="inv-kpi-etiqueta">Salidas</span>
            <span class="inv-kpi-valor" style="color:#a52d3c;"><?= $totalSalidas ?></span>
        </div>
    </section>

    <?php if (!empty($movimientos)): ?>

        <!-- BÚSQUEDA Y FILTROS -->
        <div class="tx-filtros">
            <input type="search" class="tx-buscar" data-buscar
                   placeholder="Buscar por producto, marca, color o código...">

            <div class="inv-pildoras">
                <button type="button" class="inv-pildora activa" data-filtro="">Todos</button>
                <button type="button" class="inv-pildora" data-filtro="entrada">
                    <span class="inv-punto inv-punto-disponible"></span> Entradas
                </button>
                <button type="button" class="inv-pildora" data-filtro="salida">
                    <span class="inv-punto inv-punto-sin_stock"></span> Salidas
                </button>
            </div>
        </div>

        <div class="inv-resumen-linea" data-contador><?= count($movimientos) ?> registros</div>

        <div class="inv-tabla-wrap" data-lista>
            <table class="inv-tabla" style="min-width:640px;">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Producto</th>
                        <th>Variante</th>
                        <th>Tipo</th>
                        <th class="num">Cantidad</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($movimientos as $mov): ?>

                    <?php
                        $esEntrada = strtolower((string) $mov['tipo_movimiento']) === 'entrada';
                        $abreviatura = (string) ($mov['abreviatura'] ?? '');

                        $variante = trim(implode(' · ', array_filter([
                            $mov['nombre_marca'] ?? '',
                            $mov['nombre_color'] ?? '',
                            $mov['codigo_variante'] ?? '',
                        ])));

                        $textoFila = mb_strtolower($mov['nombre_producto'] . ' ' . $variante, 'UTF-8');
                    ?>

                    <tr data-estado="<?= $esEntrada ? 'entrada' : 'salida' ?>"
                        data-texto="<?= esc($textoFila) ?>">

                        <td>
                            <?= !empty($mov['fecha'])
                                ? esc(date('d/m/Y', strtotime($mov['fecha'])))
                                : '—' ?>
                        </td>

                        <td><strong><?= esc($mov['nombre_producto']) ?></strong></td>

                        <td>
                            <?= $variante !== ''
                                ? esc($variante)
                                : '<span class="inv-prod-sub">—</span>' ?>
                        </td>

                        <td>
                            <span class="inv-estado <?= $esEntrada ? 'inv-estado-disponible' : 'inv-estado-agotado' ?>">
                                <i class="bi <?= $esEntrada ? 'bi-box-arrow-in-down' : 'bi-box-arrow-up' ?>"></i>
                                <?= $esEntrada ? 'Entrada' : 'Salida' ?>
                            </span>
                        </td>

                        <td class="num tx-monto <?= $esEntrada ? 'inv-mov-entrada' : 'inv-mov-salida' ?>">
                            <?= $esEntrada ? '+' : '−' ?><?= esc($formatearCantidad($mov['cantidad'], $abreviatura)) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>
                </tbody>
            </table>

            <div class="tx-sin-coincidencias" data-sin-coincidencias hidden>
                No hay movimientos que coincidan con la búsqueda o el filtro.
            </div>
        </div>

    <?php else: ?>

        <div class="inv-sin-resultados">
            <i class="bi bi-arrow-left-right"></i>
            <h3>Todavía no hay movimientos</h3>
            <p>Los movimientos se generan al registrar compras (entradas) y ventas (salidas).</p>

            <a href="<?= base_url('compras/crear') ?>" class="inv-btn inv-btn-primario">
                <i class="bi bi-plus-circle"></i> Registrar una compra
            </a>
        </div>

    <?php endif; ?>

</div>

<script src="<?= base_url('assets/js/validaciones.js') ?>"></script>

</body>
</html>