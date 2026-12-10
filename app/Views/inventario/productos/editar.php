<?php
$producto          = $producto ?? [];
$presentaciones    = $presentaciones ?? [];
$variantes         = $variantes ?? [];
$categorias        = $categorias ?? [];
$unidades          = $unidades ?? [];
$marcas            = $marcas ?? [];
$colores           = $colores ?? [];
$atributosVariante = $atributosVariante ?? [];

$idProducto = (int) ($producto['id_producto'] ?? 0);

$categoriaActual = null;
foreach ($categorias as $cat) {
    if ((int) $cat['id_categoria'] === (int) ($producto['id_categoria'] ?? 0)) {
        $categoriaActual = $cat;
        break;
    }
}

$unidadActual = null;
foreach ($unidades as $uni) {
    if ((int) $uni['id_unidad'] === (int) ($producto['id_unidad_base'] ?? 0)) {
        $unidadActual = $uni;
        break;
    }
}
$abreviatura = (string) ($unidadActual['abreviatura'] ?? '');

$mapaValores = static function (array $atributos): array {
    $mapa = [];
    foreach ($atributos as $a) {
        if (isset($a['id_atributo'])) {
            $mapa[(int) $a['id_atributo']] = $a['valor'] ?? '';
        }
    }
    return $mapa;
};

$campoAtributo = static function (array $atributo, string $nombreCampo, $valor): string {
    $tipo  = strtolower((string) ($atributo['tipo_dato'] ?? 'texto'));
    $valor = (string) ($valor ?? '');
    $n     = esc($nombreCampo);
    $v     = esc($valor);

    if ($tipo === 'numero') {
        $campo = '<input type="number" step="any" name="' . $n . '" value="' . $v . '">';
    } elseif ($tipo === 'fecha') {
        $campo = '<input type="date" name="' . $n . '" value="' . $v . '">';
    } elseif ($tipo === 'booleano') {
        $campo = '<select name="' . $n . '">'
            . '<option value="">Seleccionar</option>'
            . '<option value="1"' . ($valor === '1' ? ' selected' : '') . '>Sí</option>'
            . '<option value="0"' . ($valor === '0' ? ' selected' : '') . '>No</option>'
            . '</select>';
    } else {
        $campo = '<input type="text" maxlength="255" name="' . $n . '" value="' . $v . '">';
    }

    return '<div class="inv-campo"><label>' . esc($atributo['nombre_atributo']) . '</label>' . $campo . '</div>';
};

$decimal = static function ($valor, int $dec): string {
    return rtrim(rtrim(number_format((float) $valor, $dec, '.', ''), '0'), '.') ?: '0';
};

$presPorVariante = [];
$presGenerales   = [];
foreach ($presentaciones as $p) {
    if ($p['id_variante'] === null || $p['id_variante'] === '') {
        $presGenerales[] = $p;
    } else {
        $presPorVariante[(int) $p['id_variante']][] = $p;
    }
}

$filaPresentacion = static function (array $p, $ref) use ($abreviatura, $decimal): string {
    ob_start(); ?>
    <div class="inv-pres-fila" data-existente="1">
        <input type="hidden" name="id_presentacion[]" value="<?= esc($p['id_presentacion']) ?>">
        <input type="hidden" class="inv-ref" name="id_variante_presentacion[]" value="<?= esc($ref) ?>">

        <div class="inv-campo">
            <label>Nombre</label>
            <input type="text" name="nombre_presentacion[]" maxlength="100"
                   value="<?= esc($p['nombre_presentacion']) ?>" required>
        </div>

        <div class="inv-campo">
            <label>Equivale a</label>
            <div class="inv-input-sufijo">
                <input type="number" name="contenido_presentacion[]" min="0.0001" step="any"
                       value="<?= esc($decimal($p['factor_conversion'], 4)) ?>" readonly required>
                <span class="inv-unidad-base"><?= esc($abreviatura) ?></span>
            </div>
            <button type="button" class="inv-link inv-desbloquear">Editar contenido</button>
        </div>

        <div class="inv-campo">
            <label>Precio de venta (Gs.)</label>
            <input type="text"
                   inputmode="numeric"
                   name="precio_venta[]"
                   data-moneda-gs
                   data-min="0"
                   value="<?= esc(formatear_input_gs($p['precio_venta'] ?? 0)) ?>"
                   required>
        </div>

        <div class="inv-campo">
            <label>Contenido variable</label>
            <select name="permite_contenido_variable[]">
                <option value="0" <?= empty($p['permite_contenido_variable']) ? 'selected' : '' ?>>No</option>
                <option value="1" <?= !empty($p['permite_contenido_variable']) ? 'selected' : '' ?>>Sí</option>
            </select>
        </div>

        <div class="inv-pres-accion">
            <span class="inv-candado" title="Esta presentación se conserva para proteger el historial.">
                <i class="bi bi-lock"></i>
            </span>
        </div>
    </div>
    <?php
    return (string) ob_get_clean();
};
?>
<?= view('layouts/_head', ['titulo' => $titulo ?? 'Editar producto', 'extraCss' => ['assets/css/inventario.css']]) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Inventario</span>
            <h1>Editar producto</h1>
            <p>Actualizá el nombre, las características de cada variante, sus presentaciones o agregá variantes nuevas.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('inventario/productos/ver/' . $idProducto) ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-eye"></i> Ver detalle
            </a>
            <a href="<?= base_url('inventario/productos') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <form action="<?= base_url('inventario/productos/actualizar/' . $idProducto) ?>" method="post" id="formularioEditar">
        <?= csrf_field() ?>

        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso">1</span>
                <div>
                    <h2>Datos del producto</h2>
                    <p>La categoría y la unidad de control permanecen fijas para resguardar el historial de stock.</p>
                </div>
            </div>

            <div class="inv-grid">
                <div class="inv-campo">
                    <label for="nombre_producto">Nombre <span class="inv-obligatorio">*</span></label>
                    <input type="text"
                           id="nombre_producto"
                           name="nombre_producto"
                           maxlength="100"
                           value="<?= esc(old('nombre_producto', $producto['nombre_producto'] ?? '')) ?>"
                           required>
                </div>

                <div class="inv-campo">
                    <label>Categoría</label>
                    <input type="hidden" name="id_categoria" value="<?= esc($producto['id_categoria'] ?? '') ?>">
                    <div class="inv-solo-lectura">
                        <i class="bi bi-lock"></i>
                        <?= esc($categoriaActual['nombre_categoria'] ?? ('#' . ($producto['id_categoria'] ?? ''))) ?>
                    </div>
                </div>

                <div class="inv-campo">
                    <label>Unidad de control</label>
                    <input type="hidden" name="id_unidad_base" value="<?= esc($producto['id_unidad_base'] ?? '') ?>">
                    <div class="inv-solo-lectura">
                        <i class="bi bi-lock"></i>
                        <?= esc(($unidadActual['nombre_unidad'] ?? ('#' . ($producto['id_unidad_base'] ?? '')))
                            . ($abreviatura !== '' ? ' (' . $abreviatura . ')' : '')) ?>
                    </div>
                </div>
            </div>
        </section>

        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso">2</span>
                <div>
                    <h2>Variantes y presentaciones</h2>
                    <p>Editá precios o agregá presentaciones nuevas en cada variante existente.</p>
                </div>
            </div>

            <?php foreach ($variantes as $indice => $variante): ?>
                <?php
                $idVariante      = (int) $variante['id_variante'];
                $valoresVariante = $mapaValores($variante['atributos'] ?? []);
                $nombreVariante  = trim(implode(' · ', array_filter([
                    $variante['nombre_marca'] ?? '',
                    $variante['nombre_color'] ?? '',
                ])));
                ?>
                <article class="inv-variante" data-ref="<?= $idVariante ?>">
                    <div class="inv-variante-cab">
                        <strong class="inv-variante-titulo">
                            Variante <?= $indice + 1 ?><?= $nombreVariante !== '' ? ' — ' . esc($nombreVariante) : '' ?>
                        </strong>
                        <?php if (isset($variante['estado']) && (int) $variante['estado'] === 0): ?>
                            <span class="estado-badge estado-neutro">Inactiva</span>
                        <?php endif; ?>
                    </div>

                    <div class="inv-grid">
                        <div class="inv-campo">
                            <label>Código (opcional)</label>
                            <input type="text"
                                   maxlength="50"
                                   name="variantes[<?= $idVariante ?>][codigo_variante]"
                                   value="<?= esc($variante['codigo_variante'] ?? '') ?>">
                        </div>

                        <div class="inv-campo">
                            <label>Marca</label>
                            <select name="variantes[<?= $idVariante ?>][id_marca]">
                                <option value="">Sin marca</option>
                                <?php foreach ($marcas as $marca): ?>
                                    <option value="<?= esc($marca['id_marca']) ?>"
                                        <?= (string) ($variante['id_marca'] ?? '') === (string) $marca['id_marca'] ? 'selected' : '' ?>>
                                        <?= esc($marca['nombre_marca']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="inv-campo">
                            <label>Color</label>
                            <select name="variantes[<?= $idVariante ?>][id_color]">
                                <option value="">Sin color</option>
                                <?php foreach ($colores as $color): ?>
                                    <option value="<?= esc($color['id_color']) ?>"
                                        <?= (string) ($variante['id_color'] ?? '') === (string) $color['id_color'] ? 'selected' : '' ?>>
                                        <?= esc($color['nombre_color']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="inv-campo">
                            <label>Descripción</label>
                            <input type="text"
                                   maxlength="150"
                                   name="variantes[<?= $idVariante ?>][descripcion_variante]"
                                   value="<?= esc($variante['descripcion_variante'] ?? '') ?>">
                        </div>
                    </div>

                    <?php if (!empty($atributosVariante)): ?>
                        <h4 class="inv-subtitulo">Características de esta variante</h4>
                        <div class="inv-grid">
                            <?php foreach ($atributosVariante as $atributo): ?>
                                <?= $campoAtributo(
                                    $atributo,
                                    'variantes[' . $idVariante . '][atributos][' . $atributo['id_atributo'] . ']',
                                    $valoresVariante[(int) $atributo['id_atributo']] ?? ''
                                ) ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="inv-pres-bloque">
                        <h4>Presentaciones y precios</h4>
                        <span class="inv-ayuda">
                            "Equivale a" indica cuánto stock descuenta en la unidad de control (<?= esc($abreviatura) ?>).
                        </span>

                        <div class="inv-pres-lista">
                            <?php foreach (($presPorVariante[$idVariante] ?? []) as $p): ?>
                                <?= $filaPresentacion($p, $idVariante) ?>
                            <?php endforeach; ?>
                        </div>

                        <div class="inv-pres-chips"></div>
                    </div>
                </article>
            <?php endforeach; ?>

            <?php if (!empty($presGenerales)): ?>
                <article class="inv-variante" data-ref="">
                    <div class="inv-variante-cab">
                        <strong class="inv-variante-titulo">Presentaciones generales (sin variante)</strong>
                    </div>

                    <div class="inv-pres-bloque inv-pres-bloque-sin-borde">
                        <div class="inv-pres-lista">
                            <?php foreach ($presGenerales as $p): ?>
                                <?= $filaPresentacion($p, '') ?>
                            <?php endforeach; ?>
                        </div>
                        <div class="inv-pres-chips"></div>
                    </div>
                </article>
            <?php endif; ?>

            <?php if (empty($variantes)): ?>
                <div class="inv-vacio">Este producto todavía no tiene variantes. Agregá una con el formulario inferior.</div>
            <?php endif; ?>
        </section>

        <div class="inv-barra-guardar">
            <a href="<?= base_url('inventario/productos') ?>" class="btn-taller btn-taller-suave">Cancelar</a>
            <button type="submit" class="btn-taller btn-taller-primario">
                <i class="bi bi-check-circle"></i> Guardar cambios
            </button>
        </div>
    </form>

    <section class="inv-card mt-4">
        <div class="inv-card-cab">
            <span class="inv-paso"><i class="bi bi-plus-lg"></i></span>
            <div>
                <h2>Agregar otra variante</h2>
                <p>Se guarda por separado; luego podés cargarle sus presentaciones en la sección anterior.</p>
            </div>
        </div>

        <form action="<?= base_url('inventario/productos/variantes/agregar/' . $idProducto) ?>" method="post">
            <?= csrf_field() ?>

            <div class="inv-grid">
                <div class="inv-campo">
                    <label for="nuevo_codigo">Código (opcional)</label>
                    <input type="text" id="nuevo_codigo" name="codigo_variante" maxlength="50">
                </div>

                <div class="inv-campo">
                    <label for="nuevo_marca">Marca</label>
                    <select id="nuevo_marca" name="id_marca">
                        <option value="">Sin marca</option>
                        <?php foreach ($marcas as $marca): ?>
                            <option value="<?= esc($marca['id_marca']) ?>"><?= esc($marca['nombre_marca']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="inv-campo">
                    <label for="nuevo_color">Color</label>
                    <select id="nuevo_color" name="id_color">
                        <option value="">Sin color</option>
                        <?php foreach ($colores as $color): ?>
                            <option value="<?= esc($color['id_color']) ?>"><?= esc($color['nombre_color']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="inv-campo">
                    <label for="nuevo_desc">Descripción</label>
                    <input type="text" id="nuevo_desc" name="descripcion_variante" maxlength="150">
                </div>

                <?php foreach ($atributosVariante as $atributo): ?>
                    <?= $campoAtributo(
                        $atributo,
                        'atributos_variante[' . $atributo['id_atributo'] . ']',
                        ''
                    ) ?>
                <?php endforeach; ?>
            </div>

            <div class="barra-acciones-form">
                <button type="submit" class="btn-taller btn-taller-primario">
                    <i class="bi bi-plus-circle"></i> Agregar variante
                </button>
            </div>
        </form>
    </section>

    <script type="application/json" id="datos-producto"><?= json_encode(['abreviatura' => $abreviatura], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?></script>

<?= view('layouts/_pie', ['extraJs' => ['assets/js/producto-form.js']]) ?>
