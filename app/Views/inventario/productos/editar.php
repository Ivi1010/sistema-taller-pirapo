<?php
$producto = $producto ?? [];
$variantes = $variantes ?? [];
$presentaciones = $presentaciones ?? [];
$categorias = $categorias ?? [];
$unidades = $unidades ?? [];
$marcas = $marcas ?? [];
$colores = $colores ?? [];
$atributosVariante = $atributosVariante ?? [];
$titulo = $titulo ?? 'Editar producto';

$idProducto = (int) $producto['id_producto'];

// Categoría y unidad actuales (solo lectura: cambiarlas alteraría el stock y el historial).
$categoriaActual = null;
foreach ($categorias as $c) {
    if ((int) $c['id_categoria'] === (int) $producto['id_categoria']) {
        $categoriaActual = $c;
    }
}

$unidadActual = null;
foreach ($unidades as $u) {
    if ((int) $u['id_unidad'] === (int) $producto['id_unidad_base']) {
        $unidadActual = $u;
    }
}

$abreviatura = $unidadActual['abreviatura'] ?? '';

// Convierte lo que devuelve el modelo (filas o mapa) en [id_atributo => valor].
$mapaValores = function ($filas) {
    $mapa = [];

    foreach (($filas ?? []) as $clave => $fila) {
        if (is_array($fila) && isset($fila['id_atributo'])) {
            $mapa[(int) $fila['id_atributo']] = (string) ($fila['valor'] ?? '');
        } elseif (!is_array($fila)) {
            $mapa[(int) $clave] = (string) $fila;
        }
    }

    return $mapa;
};

// Campo HTML de una característica (ya escapado).
$campoAtributo = function (array $atributo, string $nombreCampo, $valor) {
    $tipo = strtolower((string) ($atributo['tipo_dato'] ?? 'texto'));
    $valor = (string) ($valor ?? '');
    $n = esc($nombreCampo);
    $v = esc($valor);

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

// Números para los inputs (punto decimal, sin ceros sobrantes).
$decimal = function ($valor, int $dec) {
    return rtrim(rtrim(number_format((float) $valor, $dec, '.', ''), '0'), '.') ?: '0';
};

// Separar presentaciones por variante.
$presPorVariante = [];
$presGenerales = [];

foreach ($presentaciones as $p) {
    if ($p['id_variante'] === null || $p['id_variante'] === '') {
        $presGenerales[] = $p;
    } else {
        $presPorVariante[(int) $p['id_variante']][] = $p;
    }
}

// Fila de una presentación existente.
$filaPresentacion = function (array $p, $ref) use ($abreviatura, $decimal) {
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
            <input type="number" name="precio_venta[]" min="0" step="any"
                   value="<?= esc($decimal($p['precio_venta'], 2)) ?>" required>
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
    return ob_get_clean();
};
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

<main class="contenedor inv-pagina">

    <div class="inv-encabezado">
        <div>
            <span class="inv-etiqueta">INVENTARIO</span>
            <h1>Editar producto</h1>
            <p class="inv-subtitulo-pagina"><?= esc($producto['nombre_producto']) ?></p>
        </div>

        <div class="inv-acciones-cab">
            <a href="<?= site_url('inventario/productos/ver/' . $idProducto) ?>" class="inv-btn">
                <i class="bi bi-eye"></i> Ver detalle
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

    <form action="<?= site_url('inventario/productos/actualizar/' . $idProducto) ?>"
          method="post"
          id="formularioEditar">

        <?= csrf_field() ?>

        <!-- 1. DATOS DEL PRODUCTO -->
        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso">1</span>
                <div>
                    <h2>Datos del producto</h2>
                    <p>La categoría y la unidad de control no se cambian para no alterar el stock ni el historial.</p>
                </div>
            </div>

            <div class="inv-grid">

                <div class="inv-campo">
                    <label for="nombre_producto">Nombre <span class="inv-obligatorio">*</span></label>
                    <input type="text" id="nombre_producto" name="nombre_producto" maxlength="100"
                           value="<?= esc(old('nombre_producto', $producto['nombre_producto'])) ?>" required>
                </div>

                <div class="inv-campo">
                    <label>Categoría</label>
                    <input type="hidden" name="id_categoria" value="<?= esc($producto['id_categoria']) ?>">
                    <div class="inv-solo-lectura">
                        <i class="bi bi-lock"></i>
                        <?= esc($categoriaActual['nombre_categoria'] ?? ('#' . $producto['id_categoria'])) ?>
                    </div>
                </div>

                <div class="inv-campo">
                    <label>Unidad de control</label>
                    <input type="hidden" name="id_unidad_base" value="<?= esc($producto['id_unidad_base']) ?>">
                    <div class="inv-solo-lectura">
                        <i class="bi bi-lock"></i>
                        <?= esc(($unidadActual['nombre_unidad'] ?? ('#' . $producto['id_unidad_base']))
                            . ($abreviatura !== '' ? ' (' . $abreviatura . ')' : '')) ?>
                    </div>
                </div>

            </div>
        </section>

        <!-- 2. VARIANTES Y PRESENTACIONES -->
        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso">2</span>
                <div>
                    <h2>Variantes y presentaciones</h2>
                    <p>Modificá los datos y precios, o agregá presentaciones nuevas. Para agregar otra variante usá el formulario de más abajo.</p>
                </div>
            </div>

            <?php foreach ($variantes as $indice => $variante): ?>

                <?php
                    $idVariante = (int) $variante['id_variante'];
                    $valoresVariante = $mapaValores($variante['atributos'] ?? []);
                    $nombreVariante = trim(implode(' · ', array_filter([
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
                            <span class="inv-estado inv-estado-historico">Inactiva</span>
                        <?php endif; ?>
                    </div>

                    <div class="inv-grid">
                        <div class="inv-campo">
                            <label>Código (opcional)</label>
                            <input type="text" maxlength="50"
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
                            <input type="text" maxlength="150"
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
                            "Equivale a" indica cuánto stock descuenta en la unidad de control
                            (<?= esc($abreviatura) ?>).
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

                    <div class="inv-pres-bloque" style="margin-top:0;padding-top:0;border-top:0;">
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
                <div class="inv-vacio">Este producto todavía no tiene variantes. Agregá una con el formulario de más abajo.</div>
            <?php endif; ?>
        </section>

        <div class="inv-barra-guardar">
            <a href="<?= site_url('inventario/productos') ?>" class="inv-btn">Cancelar</a>
            <button type="submit" class="inv-btn inv-btn-primario">
                <i class="bi bi-check-circle"></i> Guardar cambios
            </button>
        </div>

    </form>

    <!-- AGREGAR OTRA VARIANTE -->
    <section class="inv-card" style="margin-top:28px;">
        <div class="inv-card-cab">
            <span class="inv-paso"><i class="bi bi-plus-lg"></i></span>
            <div>
                <h2>Agregar otra variante</h2>
                <p>Se guarda por separado. Después podés cargarle sus presentaciones desde este formulario.</p>
            </div>
        </div>

        <form action="<?= base_url('inventario/productos/variantes/agregar/' . $idProducto) ?>" method="post">

            <?= csrf_field() ?>

            <div class="inv-grid">
                <div class="inv-campo">
                    <label>Código (opcional)</label>
                    <input type="text" name="codigo_variante" maxlength="50">
                </div>

                <div class="inv-campo">
                    <label>Marca</label>
                    <select name="id_marca">
                        <option value="">Sin marca</option>
                        <?php foreach ($marcas as $marca): ?>
                            <option value="<?= esc($marca['id_marca']) ?>"><?= esc($marca['nombre_marca']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="inv-campo">
                    <label>Color</label>
                    <select name="id_color">
                        <option value="">Sin color</option>
                        <?php foreach ($colores as $color): ?>
                            <option value="<?= esc($color['id_color']) ?>"><?= esc($color['nombre_color']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="inv-campo">
                    <label>Descripción</label>
                    <input type="text" name="descripcion_variante" maxlength="150">
                </div>

                <?php foreach ($atributosVariante as $atributo): ?>
                    <?= $campoAtributo(
                        $atributo,
                        'atributos_variante[' . $atributo['id_atributo'] . ']',
                        ''
                    ) ?>
                <?php endforeach; ?>
            </div>

            <div style="margin-top:16px;">
                <button type="submit" class="inv-btn inv-btn-primario">
                    <i class="bi bi-plus-circle"></i> Agregar variante
                </button>
            </div>

        </form>
    </section>

</main>

<script src="<?= base_url('assets/js/producto-form.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const ABREVIATURA = <?= json_encode(
        $abreviatura,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    const gestor = window.InvProducto.crearGestor({
        conId: true,
        obtenerAbrev: function () { return ABREVIATURA; }
    });

    gestor.actualizarTodo();

    document.getElementById('formularioEditar').addEventListener('submit', function (evento) {
        const error = gestor.validar(false);

        if (error) {
            evento.preventDefault();
            alert(error);
        }
    });
});
</script>

</body>
</html>