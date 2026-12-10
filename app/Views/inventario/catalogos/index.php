<?php
$categorias  = $categorias ?? [];
$unidades    = $unidades ?? [];
$marcas      = $marcas ?? [];
$colores     = $colores ?? [];
$tipoEdicion = $tipoEdicion ?? null;
$editar      = $editar ?? null;
$tabInicial  = $tabInicial ?? 'categoria';
$esAdmin     = ((session()->get('rol') ?? '') === 'Administrador');
?>
<?= view('layouts/_head', ['titulo' => 'Catálogos del inventario']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Inventario</span>
            <h1>Catálogos del inventario</h1>
            <p>Administrá categorías, unidades de medida, marcas y colores utilizados en los productos.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('inventario') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver a Inventario
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <div class="catalogos-pestanas" id="catalogosTabs" role="tablist" aria-label="Catálogos disponibles">
        <button type="button" class="catalogos-pestana" data-tab="categoria" role="tab">
            <i class="bi bi-bookmark"></i> Categorías (<?= count($categorias) ?>)
        </button>
        <button type="button" class="catalogos-pestana" data-tab="unidad" role="tab">
            <i class="bi bi-rulers"></i> Unidades (<?= count($unidades) ?>)
        </button>
        <button type="button" class="catalogos-pestana" data-tab="marca" role="tab">
            <i class="bi bi-award"></i> Marcas (<?= count($marcas) ?>)
        </button>
        <button type="button" class="catalogos-pestana" data-tab="color" role="tab">
            <i class="bi bi-palette"></i> Colores (<?= count($colores) ?>)
        </button>
    </div>

    <!-- PANEL CATEGORIAS -->
    <section class="catalogos-panel" data-tab-panel="categoria">
        <div class="<?= $esAdmin ? 'grid-dos-columnas' : '' ?>">
            <?php if ($esAdmin): ?>
                <?php $editCat = ($tipoEdicion === 'categoria' && $editar) ? $editar : null; ?>
                <div class="tarjeta-sistema">
                    <div class="tarjeta-cabecera">
                        <div class="tarjeta-icono"><i class="bi bi-bookmark-plus"></i></div>
                        <div>
                            <h2><?= $editCat ? 'Editar categoría' : 'Nueva categoría' ?></h2>
                            <p>Agrupación principal de insumos y materiales.</p>
                        </div>
                    </div>

                    <form action="<?= $editCat ? base_url('inventario/catalogos/categoria/actualizar/' . $editCat['id_categoria']) : base_url('inventario/catalogos/categoria/guardar') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="campo-grupo">
                            <label for="nombre_categoria">Nombre de categoría <span class="requerido">*</span></label>
                            <input type="text"
                                   id="nombre_categoria"
                                   name="nombre_categoria"
                                   maxlength="50"
                                   value="<?= esc($editCat['nombre_categoria'] ?? '') ?>"
                                   placeholder="Ej.: Telas, Hilos, Botones"
                                   required>
                        </div>
                        <div class="barra-acciones-form">
                            <?php if ($editCat): ?>
                                <a href="<?= base_url('inventario/catalogos?tab=categoria') ?>" class="btn-taller btn-taller-suave">Cancelar</a>
                            <?php endif; ?>
                            <button type="submit" class="btn-taller btn-taller-primario">
                                <i class="bi bi-check-circle"></i> <?= $editCat ? 'Actualizar' : 'Guardar categoría' ?>
                            </button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <div class="tarjeta-sistema">
                <div class="tarjeta-cabecera">
                    <div class="tarjeta-icono"><i class="bi bi-list-ul"></i></div>
                    <div>
                        <h2>Categorías registradas</h2>
                    </div>
                </div>

                <?php if (!empty($categorias)): ?>
                    <div class="tabla-contenedor">
                        <table class="tabla-sistema">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Nombre</th>
                                    <?php if ($esAdmin): ?><th class="centro">Acciones</th><?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categorias as $c): ?>
                                    <tr>
                                        <td class="id-registro">#<?= esc($c['id_categoria']) ?></td>
                                        <td><strong><?= esc($c['nombre_categoria']) ?></strong></td>
                                        <?php if ($esAdmin): ?>
                                            <td class="centro">
                                                <a href="<?= base_url('inventario/catalogos/categoria/editar/' . $c['id_categoria']) ?>"
                                                   class="btn-taller btn-taller-suave btn-taller-sm">
                                                    <i class="bi bi-pencil"></i> Editar
                                                </a>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="estado-vacio"><p>No hay categorías registradas.</p></div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- PANEL UNIDADES DE MEDIDA -->
    <section class="catalogos-panel" data-tab-panel="unidad">
        <div class="<?= $esAdmin ? 'grid-dos-columnas' : '' ?>">
            <?php if ($esAdmin): ?>
                <?php $editUni = ($tipoEdicion === 'unidad' && $editar) ? $editar : null; ?>
                <div class="tarjeta-sistema">
                    <div class="tarjeta-cabecera">
                        <div class="tarjeta-icono"><i class="bi bi-rulers"></i></div>
                        <div>
                            <h2><?= $editUni ? 'Editar unidad' : 'Nueva unidad de medida' ?></h2>
                            <p>Define la unidad base para controlar el stock.</p>
                        </div>
                    </div>

                    <form action="<?= $editUni ? base_url('inventario/catalogos/unidad/actualizar/' . $editUni['id_unidad']) : base_url('inventario/catalogos/unidad/guardar') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="grid-formulario">
                            <div class="campo-grupo">
                                <label for="nombre_unidad">Nombre <span class="requerido">*</span></label>
                                <input type="text"
                                       id="nombre_unidad"
                                       name="nombre_unidad"
                                       maxlength="50"
                                       value="<?= esc($editUni['nombre_unidad'] ?? '') ?>"
                                       placeholder="Ej.: Centímetro, Unidad"
                                       required>
                            </div>
                            <div class="campo-grupo">
                                <label for="abreviatura">Abreviatura <span class="requerido">*</span></label>
                                <input type="text"
                                       id="abreviatura"
                                       name="abreviatura"
                                       maxlength="10"
                                       value="<?= esc($editUni['abreviatura'] ?? '') ?>"
                                       placeholder="Ej.: cm, un, m"
                                       required>
                            </div>
                        </div>
                        <div class="barra-acciones-form">
                            <?php if ($editUni): ?>
                                <a href="<?= base_url('inventario/catalogos?tab=unidad') ?>" class="btn-taller btn-taller-suave">Cancelar</a>
                            <?php endif; ?>
                            <button type="submit" class="btn-taller btn-taller-primario">
                                <i class="bi bi-check-circle"></i> <?= $editUni ? 'Actualizar' : 'Guardar unidad' ?>
                            </button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <div class="tarjeta-sistema">
                <div class="tarjeta-cabecera">
                    <div class="tarjeta-icono"><i class="bi bi-list-ul"></i></div>
                    <div><h2>Unidades registradas</h2></div>
                </div>

                <?php if (!empty($unidades)): ?>
                    <div class="tabla-contenedor">
                        <table class="tabla-sistema">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Abrev.</th>
                                    <th>Estado</th>
                                    <?php if ($esAdmin): ?><th class="centro">Acciones</th><?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($unidades as $u): ?>
                                    <?php $actUni = (($u['estado'] ?? '') === 'Activo'); ?>
                                    <tr>
                                        <td><strong><?= esc($u['nombre_unidad']) ?></strong></td>
                                        <td class="texto-mono"><?= esc($u['abreviatura']) ?></td>
                                        <td>
                                            <span class="estado-badge <?= $actUni ? 'estado-ok' : 'estado-error' ?>">
                                                <?= esc($u['estado']) ?>
                                            </span>
                                        </td>
                                        <?php if ($esAdmin): ?>
                                            <td>
                                                <div class="acciones-fila centro">
                                                    <a href="<?= base_url('inventario/catalogos/unidad/editar/' . $u['id_unidad']) ?>"
                                                       class="btn-taller btn-taller-suave btn-taller-sm">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="<?= base_url('inventario/catalogos/unidad/cambiar-estado/' . $u['id_unidad']) ?>"
                                                          method="post"
                                                          class="form-inline-accion">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn-taller btn-taller-sm <?= $actUni ? 'btn-taller-peligro' : 'btn-taller-exito' ?>">
                                                            <?= $actUni ? 'Desactivar' : 'Activar' ?>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="estado-vacio"><p>No hay unidades registradas.</p></div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- PANEL MARCAS -->
    <section class="catalogos-panel" data-tab-panel="marca">
        <div class="<?= $esAdmin ? 'grid-dos-columnas' : '' ?>">
            <?php if ($esAdmin): ?>
                <?php $editMar = ($tipoEdicion === 'marca' && $editar) ? $editar : null; ?>
                <div class="tarjeta-sistema">
                    <div class="tarjeta-cabecera">
                        <div class="tarjeta-icono"><i class="bi bi-award"></i></div>
                        <div>
                            <h2><?= $editMar ? 'Editar marca' : 'Nueva marca' ?></h2>
                            <p>Fabricantes o líneas comerciales de insumos.</p>
                        </div>
                    </div>

                    <form action="<?= $editMar ? base_url('inventario/catalogos/marca/actualizar/' . $editMar['id_marca']) : base_url('inventario/catalogos/marca/guardar') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="campo-grupo">
                            <label for="nombre_marca">Nombre de la marca <span class="requerido">*</span></label>
                            <input type="text"
                                   id="nombre_marca"
                                   name="nombre_marca"
                                   maxlength="80"
                                   value="<?= esc($editMar['nombre_marca'] ?? '') ?>"
                                   placeholder="Ej.: Cadena, Coats, Singer"
                                   required>
                        </div>
                        <div class="barra-acciones-form">
                            <?php if ($editMar): ?>
                                <a href="<?= base_url('inventario/catalogos?tab=marca') ?>" class="btn-taller btn-taller-suave">Cancelar</a>
                            <?php endif; ?>
                            <button type="submit" class="btn-taller btn-taller-primario">
                                <i class="bi bi-check-circle"></i> <?= $editMar ? 'Actualizar' : 'Guardar marca' ?>
                            </button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <div class="tarjeta-sistema">
                <div class="tarjeta-cabecera">
                    <div class="tarjeta-icono"><i class="bi bi-list-ul"></i></div>
                    <div><h2>Marcas registradas</h2></div>
                </div>

                <?php if (!empty($marcas)): ?>
                    <div class="tabla-contenedor">
                        <table class="tabla-sistema">
                            <thead>
                                <tr>
                                    <th>Marca</th>
                                    <th>Estado</th>
                                    <?php if ($esAdmin): ?><th class="centro">Acciones</th><?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($marcas as $m): ?>
                                    <?php $actMar = ((int) ($m['estado'] ?? 1) === 1); ?>
                                    <tr>
                                        <td><strong><?= esc($m['nombre_marca']) ?></strong></td>
                                        <td>
                                            <span class="estado-badge <?= $actMar ? 'estado-ok' : 'estado-error' ?>">
                                                <?= $actMar ? 'Activa' : 'Inactiva' ?>
                                            </span>
                                        </td>
                                        <?php if ($esAdmin): ?>
                                            <td>
                                                <div class="acciones-fila centro">
                                                    <a href="<?= base_url('inventario/catalogos/marca/editar/' . $m['id_marca']) ?>"
                                                       class="btn-taller btn-taller-suave btn-taller-sm">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="<?= base_url('inventario/catalogos/marca/cambiar-estado/' . $m['id_marca']) ?>"
                                                          method="post"
                                                          class="form-inline-accion">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn-taller btn-taller-sm <?= $actMar ? 'btn-taller-peligro' : 'btn-taller-exito' ?>">
                                                            <?= $actMar ? 'Desactivar' : 'Activar' ?>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="estado-vacio"><p>No hay marcas registradas.</p></div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- PANEL COLORES -->
    <section class="catalogos-panel" data-tab-panel="color">
        <div class="<?= $esAdmin ? 'grid-dos-columnas' : '' ?>">
            <?php if ($esAdmin): ?>
                <?php $editCol = ($tipoEdicion === 'color' && $editar) ? $editar : null; ?>
                <div class="tarjeta-sistema">
                    <div class="tarjeta-cabecera">
                        <div class="tarjeta-icono"><i class="bi bi-palette"></i></div>
                        <div>
                            <h2><?= $editCol ? 'Editar color' : 'Nuevo color' ?></h2>
                            <p>Identificación cromática para telas, hilos y cierres.</p>
                        </div>
                    </div>

                    <form action="<?= $editCol ? base_url('inventario/catalogos/color/actualizar/' . $editCol['id_color']) : base_url('inventario/catalogos/color/guardar') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="grid-formulario">
                            <div class="campo-grupo">
                                <label for="nombre_color">Nombre del color <span class="requerido">*</span></label>
                                <input type="text"
                                       id="nombre_color"
                                       name="nombre_color"
                                       maxlength="50"
                                       value="<?= esc($editCol['nombre_color'] ?? '') ?>"
                                       placeholder="Ej.: Bordó, Blanco, Crema"
                                       required>
                            </div>
                            <div class="campo-grupo">
                                <label for="codigo_hex">Color de muestra</label>
                                <input type="color"
                                       id="codigo_hex"
                                       name="codigo_hex"
                                       value="<?= esc($editCol['codigo_hex'] ?? '#6d243c') ?>">
                            </div>
                        </div>
                        <div class="barra-acciones-form">
                            <?php if ($editCol): ?>
                                <a href="<?= base_url('inventario/catalogos?tab=color') ?>" class="btn-taller btn-taller-suave">Cancelar</a>
                            <?php endif; ?>
                            <button type="submit" class="btn-taller btn-taller-primario">
                                <i class="bi bi-check-circle"></i> <?= $editCol ? 'Actualizar' : 'Guardar color' ?>
                            </button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <div class="tarjeta-sistema">
                <div class="tarjeta-cabecera">
                    <div class="tarjeta-icono"><i class="bi bi-list-ul"></i></div>
                    <div><h2>Colores registrados</h2></div>
                </div>

                <?php if (!empty($colores)): ?>
                    <div class="tabla-contenedor">
                        <table class="tabla-sistema">
                            <thead>
                                <tr>
                                    <th>Color</th>
                                    <th>Estado</th>
                                    <?php if ($esAdmin): ?><th class="centro">Acciones</th><?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($colores as $col): ?>
                                    <?php
                                    $actCol = ((int) ($col['estado'] ?? 1) === 1);
                                    $hex = preg_match('/^#[0-9a-fA-F]{6}$/', (string) ($col['codigo_hex'] ?? ''))
                                        ? $col['codigo_hex']
                                        : '#d49aa8';
                                    ?>
                                    <tr>
                                        <td>
                                            <span class="muestra-color" style="background-color: <?= esc($hex) ?>;" aria-hidden="true"></span>
                                            <strong><?= esc($col['nombre_color']) ?></strong>
                                        </td>
                                        <td>
                                            <span class="estado-badge <?= $actCol ? 'estado-ok' : 'estado-error' ?>">
                                                <?= $actCol ? 'Activo' : 'Inactivo' ?>
                                            </span>
                                        </td>
                                        <?php if ($esAdmin): ?>
                                            <td>
                                                <div class="acciones-fila centro">
                                                    <a href="<?= base_url('inventario/catalogos/color/editar/' . $col['id_color']) ?>"
                                                       class="btn-taller btn-taller-suave btn-taller-sm">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="<?= base_url('inventario/catalogos/color/cambiar-estado/' . $col['id_color']) ?>"
                                                          method="post"
                                                          class="form-inline-accion">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn-taller btn-taller-sm <?= $actCol ? 'btn-taller-peligro' : 'btn-taller-exito' ?>">
                                                            <?= $actCol ? 'Desactivar' : 'Activar' ?>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="estado-vacio"><p>No hay colores registrados.</p></div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <script type="application/json" id="datos-catalogos"><?= json_encode(['tabInicial' => $tabInicial], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?></script>

<?= view('layouts/_pie', ['extraJs' => ['assets/js/modulos.js']]) ?>
