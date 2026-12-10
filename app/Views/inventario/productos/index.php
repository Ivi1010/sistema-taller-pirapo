<?php
$productos             = $productos ?? [];
$categorias            = $categorias ?? [];
$marcas                = $marcas ?? [];
$colores               = $colores ?? [];
$unidades              = $unidades ?? [];
$buscar                = $buscar ?? '';
$categoriaSeleccionada = $categoriaSeleccionada ?? '';
$marcaSeleccionada     = $marcaSeleccionada ?? '';
$colorSeleccionado     = $colorSeleccionado ?? '';
$stockSeleccionado     = $stockSeleccionado ?? '';
$unidadSeleccionada    = $unidadSeleccionada ?? '';
$esAdmin               = ((session()->get('rol') ?? '') === 'Administrador');
?>
<?= view('layouts/_head', ['titulo' => $titulo ?? 'Productos', 'extraCss' => ['assets/css/inventario.css']]) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Inventario</span>
            <h1>Productos del taller</h1>
            <p>Consulta de stock por variante, presentaciones de venta y estado de reposición.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url($esAdmin ? 'inventario' : 'inicio') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> <?= $esAdmin ? 'Volver a Inventario' : 'Volver al inicio' ?>
            </a>
            <?php if ($esAdmin): ?>
                <a href="<?= base_url('inventario/productos/crear') ?>" class="btn-taller btn-taller-primario">
                    <i class="bi bi-plus-circle"></i> Registrar producto
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <section class="tarjeta-sistema">
        <form action="<?= base_url('inventario/productos') ?>" method="get" class="inv-filtros" data-sin-validacion>
            <div class="inv-grid inv-grid-filtros">
                <div class="inv-campo inv-campo-buscar">
                    <label for="buscar">Buscar</label>
                    <input type="search"
                           id="buscar"
                           name="buscar"
                           value="<?= esc($buscar) ?>"
                           placeholder="Nombre, categoría, código, marca o color...">
                </div>

                <div class="inv-campo">
                    <label for="categoria">Categoría</label>
                    <select id="categoria" name="categoria" data-auto-submit>
                        <option value="">Todas</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= esc($cat['id_categoria']) ?>"
                                <?= (string) $categoriaSeleccionada === (string) $cat['id_categoria'] ? 'selected' : '' ?>>
                                <?= esc($cat['nombre_categoria']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="inv-campo">
                    <label for="marca">Marca</label>
                    <select id="marca" name="marca" data-auto-submit>
                        <option value="">Todas</option>
                        <?php foreach ($marcas as $mar): ?>
                            <option value="<?= esc($mar['id_marca']) ?>"
                                <?= (string) $marcaSeleccionada === (string) $mar['id_marca'] ? 'selected' : '' ?>>
                                <?= esc($mar['nombre_marca']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="inv-campo">
                    <label for="color">Color</label>
                    <select id="color" name="color" data-auto-submit>
                        <option value="">Todos</option>
                        <?php foreach ($colores as $col): ?>
                            <option value="<?= esc($col['id_color']) ?>"
                                <?= (string) $colorSeleccionado === (string) $col['id_color'] ? 'selected' : '' ?>>
                                <?= esc($col['nombre_color']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="inv-campo">
                    <label for="unidad">Unidad base</label>
                    <select id="unidad" name="unidad" data-auto-submit>
                        <option value="">Todas</option>
                        <?php foreach ($unidades as $uni): ?>
                            <option value="<?= esc($uni['id_unidad']) ?>"
                                <?= (string) $unidadSeleccionada === (string) $uni['id_unidad'] ? 'selected' : '' ?>>
                                <?= esc($uni['nombre_unidad']) ?> (<?= esc($uni['abreviatura']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="inv-campo">
                    <label for="stock">Disponibilidad</label>
                    <select id="stock" name="stock" data-auto-submit>
                        <option value="">Todos</option>
                        <option value="disponible" <?= $stockSeleccionado === 'disponible' ? 'selected' : '' ?>>Disponible</option>
                        <option value="bajo" <?= $stockSeleccionado === 'bajo' ? 'selected' : '' ?>>Stock bajo</option>
                        <option value="sin_stock" <?= $stockSeleccionado === 'sin_stock' ? 'selected' : '' ?>>Sin stock</option>
                    </select>
                </div>
            </div>

            <div class="inv-filtros-acciones">
                <a href="<?= base_url('inventario/productos') ?>" class="btn-taller btn-taller-suave btn-taller-sm">
                    <i class="bi bi-arrow-counterclockwise"></i> Limpiar filtros
                </a>
                <button type="submit" class="btn-taller btn-taller-primario btn-taller-sm">
                    <i class="bi bi-funnel"></i> Aplicar filtros
                </button>
            </div>
        </form>

        <?php if (!empty($productos)): ?>
            <div class="tabla-contenedor">
                <table class="tabla-sistema">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Variante</th>
                            <th>Presentaciones</th>
                            <th class="num">Stock actual</th>
                            <th>Estado</th>
                            <th class="centro">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $fila): ?>
                            <?php
                            $estado = (string) ($fila['estado_stock'] ?? 'Sin stock');
                            $clsEst = 'estado-error';
                            if ($estado === 'Disponible') {
                                $clsEst = 'estado-ok';
                            } elseif ($estado === 'Stock bajo') {
                                $clsEst = 'estado-alerta';
                            }
                            $stockFmt = rtrim(rtrim(number_format((float) ($fila['stock'] ?? 0), 2, ',', '.'), '0'), ',');
                            $abrev    = $fila['abreviatura'] ?: ($fila['unidad_medida'] ?? '');
                            $detVar   = array_filter([
                                $fila['nombre_marca'] ?? '',
                                $fila['nombre_color'] ?? '',
                                !empty($fila['codigo_variante']) ? 'Cód. ' . $fila['codigo_variante'] : '',
                            ]);
                            $presentacionesFila = $fila['presentaciones'] ?? [];
                            ?>
                            <tr>
                                <td>
                                    <strong><?= esc($fila['nombre_producto'] ?? '') ?></strong>
                                    <small class="d-block texto-suave"><?= esc($fila['nombre_categoria'] ?? '') ?></small>
                                </td>
                                <td>
                                    <?= !empty($detVar) ? esc(implode(' · ', $detVar)) : '<span class="texto-suave">General</span>' ?>
                                    <?php if (!empty($fila['descripcion_variante'])): ?>
                                        <small class="d-block texto-suave"><?= esc($fila['descripcion_variante']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($presentacionesFila)): ?>
                                        <div class="inv-tags-lista">
                                            <?php foreach ($presentacionesFila as $pres): ?>
                                                <span class="estado-badge estado-neutro">
                                                    <?= esc($pres['nombre_presentacion']) ?> · <?= esc(formatear_gs($pres['precio_venta'] ?? 0)) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="texto-suave">Sin presentaciones</span>
                                    <?php endif; ?>
                                </td>
                                <td class="num">
                                    <strong><?= esc($stockFmt) ?> <?= esc($abrev) ?></strong>
                                </td>
                                <td>
                                    <span class="estado-badge <?= $clsEst ?>"><?= esc($estado) ?></span>
                                </td>
                                <td>
                                    <div class="acciones-fila centro">
                                        <a href="<?= base_url('inventario/productos/ver/' . $fila['id_producto']) ?>"
                                           class="btn-taller btn-taller-suave btn-taller-sm"
                                           title="Ver detalle">
                                            <i class="bi bi-eye"></i> Ver
                                        </a>
                                        <?php if ($esAdmin): ?>
                                            <a href="<?= base_url('inventario/productos/editar/' . $fila['id_producto']) ?>"
                                               class="btn-taller btn-taller-suave btn-taller-sm"
                                               title="Editar producto">
                                                <i class="bi bi-pencil"></i> Editar
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="estado-vacio">
                <i class="bi bi-box-seam"></i>
                <p>No se encontraron productos con los filtros actuales.</p>
                <?php if ($esAdmin): ?>
                    <a href="<?= base_url('inventario/productos/crear') ?>" class="btn-taller btn-taller-primario">
                        <i class="bi bi-plus-circle"></i> Registrar primer producto
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>

<?= view('layouts/_pie') ?>
