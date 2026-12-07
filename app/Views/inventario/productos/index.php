<?php
$productos = $productos ?? [];
$categorias = $categorias ?? [];
$marcas = $marcas ?? [];
$colores = $colores ?? [];
$unidades = $unidades ?? [];

$buscar = (string) ($buscar ?? '');

$seleccion = [
    'categoria' => (string) ($categoriaSeleccionada ?? ''),
    'marca'     => (string) ($marcaSeleccionada ?? ''),
    'color'     => (string) ($colorSeleccionado ?? ''),
    'stock'     => (string) ($stockSeleccionado ?? ''),
    'unidad'    => (string) ($unidadSeleccionada ?? ''),
];

$parametros = array_merge(['buscar' => $buscar], $seleccion);

// Construye la URL del listado cambiando solo los filtros indicados.
$urlFiltro = function (array $cambios) use ($parametros) {
    $p = array_merge($parametros, $cambios);
    $p = array_filter($p, function ($v) {
        return $v !== null && $v !== '';
    });
    $consulta = http_build_query($p);

    return base_url('inventario/productos') . ($consulta !== '' ? '?' . $consulta : '');
};

$hayFiltros = $buscar !== '' || implode('', $seleccion) !== '';
$masFiltrosAbierto = $seleccion['marca'] !== '' || $seleccion['color'] !== '' || $seleccion['unidad'] !== '';

$estadosPildora = [
    ''          => 'Todos',
    'disponible' => 'Disponible',
    'bajo'      => 'Stock bajo',
    'sin_stock' => 'Sin stock',
];

// Formatea el stock; si la unidad es cm, agrega la equivalencia en metros.
$formatearStock = function ($valor, $abreviatura) {
    $v = (float) $valor;
    $texto = ($v == floor($v))
        ? number_format($v, 0, ',', '.')
        : number_format($v, 2, ',', '.');

    $extra = '';

    if (strtolower((string) $abreviatura) === 'cm' && abs($v) >= 100) {
        $m = $v / 100;
        $extra = number_format($m, ($m == floor($m)) ? 0 : 2, ',', '.') . ' m';
    }

    return [$texto, $extra];
};

// Factor de conversión sin ceros innecesarios (100, 0,01, 2,5).
$factor = function ($valor) {
    $texto = rtrim(rtrim(number_format((float) $valor, 4, ',', '.'), '0'), ',');

    return $texto === '' ? '0' : $texto;
};

$conBajo = 0;
$sinStock = 0;

foreach ($productos as $fila) {
    if (!empty($fila['es_historico'])) {
        continue;
    }

    if (($fila['estado_stock'] ?? '') === 'Stock bajo') {
        $conBajo++;
    } elseif (($fila['estado_stock'] ?? '') === 'Sin stock') {
        $sinStock++;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Inventario de productos') ?></title>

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
            <h1>Productos</h1>
            <p class="inv-subtitulo-pagina">Existencias por variante, con sus presentaciones y precios.</p>
        </div>

        <div class="inv-acciones-cab">
            <a href="<?= base_url('inventario/productos/crear') ?>" class="inv-btn inv-btn-primario">
                <i class="bi bi-plus-circle"></i> Agregar producto
            </a>
            <a href="<?= base_url('inventario/categorias') ?>" class="inv-btn">
                <i class="bi bi-tags"></i> Categorías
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

    <!-- BÚSQUEDA Y FILTROS -->
    <section class="inv-card">

        <form method="get" action="<?= base_url('inventario/productos') ?>">

            <input type="hidden" name="categoria" value="<?= esc($seleccion['categoria']) ?>">
            <input type="hidden" name="stock" value="<?= esc($seleccion['stock']) ?>">

            <div class="inv-buscador">
                <input type="text"
                       name="buscar"
                       value="<?= esc($buscar) ?>"
                       placeholder="Buscar por producto, código, marca, color o presentación...">

                <button type="submit" class="inv-btn inv-btn-primario">
                    <i class="bi bi-search"></i> Buscar
                </button>

                <?php if ($hayFiltros): ?>
                    <a href="<?= base_url('inventario/productos') ?>" class="inv-btn">
                        <i class="bi bi-x-circle"></i> Limpiar
                    </a>
                <?php endif; ?>
            </div>

            <details class="inv-mas-filtros" <?= $masFiltrosAbierto ? 'open' : '' ?>>
                <summary>Más filtros (marca, color, unidad)</summary>

                <div class="inv-grid">
                    <div class="inv-campo">
                        <label for="marca">Marca</label>
                        <select name="marca" id="marca" onchange="this.form.submit()">
                            <option value="">Todas</option>
                            <?php foreach ($marcas as $m): ?>
                                <option value="<?= esc($m['id_marca']) ?>"
                                    <?= $seleccion['marca'] === (string) $m['id_marca'] ? 'selected' : '' ?>>
                                    <?= esc($m['nombre_marca']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="inv-campo">
                        <label for="color">Color</label>
                        <select name="color" id="color" onchange="this.form.submit()">
                            <option value="">Todos</option>
                            <?php foreach ($colores as $c): ?>
                                <option value="<?= esc($c['id_color']) ?>"
                                    <?= $seleccion['color'] === (string) $c['id_color'] ? 'selected' : '' ?>>
                                    <?= esc($c['nombre_color']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="inv-campo">
                        <label for="unidad">Unidad de control</label>
                        <select name="unidad" id="unidad" onchange="this.form.submit()">
                            <option value="">Todas</option>
                            <?php foreach ($unidades as $u): ?>
                                <option value="<?= esc($u['id_unidad']) ?>"
                                    <?= $seleccion['unidad'] === (string) $u['id_unidad'] ? 'selected' : '' ?>>
                                    <?= esc($u['nombre_unidad']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </details>

        </form>

        <!-- Píldoras: categoría -->
        <div class="inv-filtro-grupo">
            <span class="inv-filtro-titulo">Categoría</span>

            <div class="inv-pildoras">
                <a href="<?= $urlFiltro(['categoria' => '']) ?>"
                   class="inv-pildora <?= $seleccion['categoria'] === '' ? 'activa' : '' ?>">
                    Todas
                </a>

                <?php foreach ($categorias as $cat): ?>
                    <a href="<?= $urlFiltro(['categoria' => $cat['id_categoria']]) ?>"
                       class="inv-pildora <?= $seleccion['categoria'] === (string) $cat['id_categoria'] ? 'activa' : '' ?>">
                        <?= esc($cat['nombre_categoria']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Píldoras: estado del stock -->
        <div class="inv-filtro-grupo">
            <span class="inv-filtro-titulo">Estado del stock</span>

            <div class="inv-pildoras">
                <?php foreach ($estadosPildora as $clave => $etiqueta): ?>
                    <a href="<?= $urlFiltro(['stock' => $clave]) ?>"
                       class="inv-pildora <?= $seleccion['stock'] === (string) $clave ? 'activa' : '' ?>">
                        <?php if ($clave !== ''): ?>
                            <span class="inv-punto inv-punto-<?= esc($clave) ?>"></span>
                        <?php endif; ?>
                        <?= esc($etiqueta) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

    </section>

    <!-- RESUMEN -->
    <div class="inv-resumen-linea">
        <strong><?= count($productos) ?></strong>
        <?= count($productos) === 1 ? 'registro' : 'registros' ?>
        <?php if ($conBajo > 0): ?>
            · <span style="color:#956000;"><?= $conBajo ?> con stock bajo</span>
        <?php endif; ?>
        <?php if ($sinStock > 0): ?>
            · <span style="color:#a52d3c;"><?= $sinStock ?> sin stock</span>
        <?php endif; ?>
    </div>

    <!-- TABLA -->
    <?php if (!empty($productos)): ?>

        <div class="inv-tabla-wrap">
            <table class="inv-tabla">

                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Variante</th>
                        <th>Presentaciones y precios</th>
                        <th class="num">Stock</th>
                        <th>Estado</th>
                        <th class="centro">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($productos as $fila): ?>

                    <?php
                        $esHistorico = !empty($fila['es_historico']);
                        $abreviatura = $fila['abreviatura'] ?: '';
                        [$stockTexto, $stockExtra] = $formatearStock($fila['stock'] ?? 0, $abreviatura);

                        $claseEstado = match ($fila['estado_stock'] ?? '') {
                            'Disponible' => 'inv-estado-disponible',
                            'Stock bajo' => 'inv-estado-bajo',
                            default      => 'inv-estado-agotado',
                        };

                        $detalleVariante = array_filter([
                            $fila['nombre_marca'] ?? '',
                            $fila['nombre_color'] ?? '',
                        ]);
                    ?>

                    <tr class="<?= $esHistorico ? 'fila-historica' : '' ?>">

                        <td>
                            <a class="inv-prod-nombre"
                               href="<?= site_url('inventario/productos/ver/' . $fila['id_producto']) ?>">
                                <?= esc($fila['nombre_producto']) ?>
                            </a>
                            <span class="inv-prod-sub"><?= esc($fila['nombre_categoria']) ?></span>
                        </td>

                        <td>
                            <?php if ($esHistorico): ?>
                                <span class="inv-prod-sub">Movimientos anteriores sin variante</span>
                            <?php else: ?>
                                <?= !empty($detalleVariante)
                                    ? esc(implode(' · ', $detalleVariante))
                                    : '<span class="inv-prod-sub">Variante única</span>' ?>

                                <?php if (!empty($fila['codigo_variante'])): ?>
                                    <span class="inv-codigo"><?= esc($fila['codigo_variante']) ?></span>
                                <?php endif; ?>

                                <?php if (!empty($fila['descripcion_variante'])): ?>
                                    <span class="inv-prod-sub"><?= esc($fila['descripcion_variante']) ?></span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if (!empty($fila['presentaciones'])): ?>
                                <div class="inv-chips">
                                    <?php foreach ($fila['presentaciones'] as $p): ?>
                                        <span class="inv-chip"
                                              title="Equivale a <?= esc($factor($p['factor_conversion'])) ?> <?= esc($abreviatura) ?>">
                                            <strong><?= esc($p['nombre_presentacion']) ?></strong>
                                            ₲<?= number_format((float) $p['precio_venta'], 0, ',', '.') ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <span class="inv-prod-sub">Sin presentaciones</span>
                            <?php endif; ?>
                        </td>

                        <td class="num">
                            <span class="inv-stock">
                                <?= esc($stockTexto) ?> <?= esc($abreviatura) ?>
                            </span>
                            <?php if ($stockExtra !== ''): ?>
                                <span class="inv-stock-extra">= <?= esc($stockExtra) ?></span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if ($esHistorico): ?>
                                <span class="inv-estado inv-estado-historico">Histórico</span>
                            <?php else: ?>
                                <span class="inv-estado <?= $claseEstado ?>">
                                    <?= esc($fila['estado_stock']) ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="centro">
                            <div class="inv-acciones-fila">
                                <a class="inv-icono-link"
                                   href="<?= site_url('inventario/productos/ver/' . $fila['id_producto']) ?>"
                                   title="Ver detalle">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a class="inv-icono-link"
                                   href="<?= site_url('inventario/productos/editar/' . $fila['id_producto']) ?>"
                                   title="Editar producto">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>
                </tbody>

            </table>
        </div>

    <?php else: ?>

        <div class="inv-sin-resultados">
            <i class="bi bi-box-seam"></i>
            <h3>No se encontraron productos</h3>
            <p>No hay registros que coincidan con la búsqueda o los filtros elegidos.</p>

            <a href="<?= base_url('inventario/productos') ?>" class="inv-btn">Ver todos los productos</a>
            <a href="<?= base_url('inventario/productos/crear') ?>" class="inv-btn inv-btn-primario">
                <i class="bi bi-plus-circle"></i> Agregar producto
            </a>
        </div>

    <?php endif; ?>

</div>

</body>
</html>