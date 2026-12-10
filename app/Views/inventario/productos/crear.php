<?php
$categorias            = $categorias ?? [];
$unidades              = $unidades ?? [];
$marcas                = $marcas ?? [];
$colores               = $colores ?? [];
$atributosPorCategoria = $atributosPorCategoria ?? [];

$configuracion = [
    'atributos' => $atributosPorCategoria,
    'marcas'    => array_map(static fn ($m) => ['id' => $m['id_marca'], 'nombre' => $m['nombre_marca']], $marcas),
    'colores'   => array_map(static fn ($c) => ['id' => $c['id_color'], 'nombre' => $c['nombre_color']], $colores),
];
?>
<?= view('layouts/_head', ['titulo' => $titulo ?? 'Registrar producto', 'extraCss' => ['assets/css/inventario.css']]) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Inventario</span>
            <h1>Registrar producto</h1>
            <p>Definí el producto, su unidad de control, las variantes disponibles y sus presentaciones de venta.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('inventario/productos') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver al listado
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <form action="<?= base_url('inventario/productos/guardar') ?>" method="post" id="formularioProducto">
        <?= csrf_field() ?>

        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso">1</span>
                <div>
                    <h2>Datos básicos del producto</h2>
                    <p>La unidad de control define en qué medida se calcula todo el stock (ej.: cm, m, un).</p>
                </div>
            </div>

            <div class="inv-grid">
                <div class="inv-campo">
                    <label for="nombre_producto">Nombre del producto <span class="inv-obligatorio">*</span></label>
                    <input type="text"
                           id="nombre_producto"
                           name="nombre_producto"
                           maxlength="100"
                           value="<?= esc(old('nombre_producto')) ?>"
                           placeholder="Ej.: Tela tropical, Hilo de coser, Cierre invisible"
                           required>
                </div>

                <div class="inv-campo">
                    <label for="id_categoria">Categoría <span class="inv-obligatorio">*</span></label>
                    <select id="id_categoria" name="id_categoria" required>
                        <option value="">Seleccionar categoría...</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= esc($cat['id_categoria']) ?>"
                                <?= (string) old('id_categoria') === (string) $cat['id_categoria'] ? 'selected' : '' ?>>
                                <?= esc($cat['nombre_categoria']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="inv-campo">
                    <label for="id_unidad_base">Unidad de control <span class="inv-obligatorio">*</span></label>
                    <select id="id_unidad_base" name="id_unidad_base" required>
                        <option value="">Seleccionar unidad...</option>
                        <?php foreach ($unidades as $uni): ?>
                            <option value="<?= esc($uni['id_unidad']) ?>"
                                    data-abrev="<?= esc($uni['abreviatura']) ?>"
                                    <?= (string) old('id_unidad_base') === (string) $uni['id_unidad'] ? 'selected' : '' ?>>
                                <?= esc($uni['nombre_unidad']) ?> (<?= esc($uni['abreviatura']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </section>

        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso">2</span>
                <div>
                    <h2>Variantes y presentaciones</h2>
                    <p>Podés crear una o más variantes (por marca, color o código) y configurar cómo se venden.</p>
                </div>
            </div>

            <div id="contenedorVariantes"></div>

            <div class="inv-acciones-variantes">
                <button type="button" class="inv-btn" id="btnAgregarVariante">
                    <i class="bi bi-plus-circle"></i> Agregar otra variante
                </button>
            </div>
        </section>

        <div class="inv-barra-guardar">
            <a href="<?= base_url('inventario/productos') ?>" class="btn-taller btn-taller-suave">Cancelar</a>
            <button type="submit" class="btn-taller btn-taller-primario">
                <i class="bi bi-check-circle"></i> Guardar producto
            </button>
        </div>
    </form>

    <script type="application/json" id="datos-producto"><?= json_encode($configuracion, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?></script>

<?= view('layouts/_pie', ['extraJs' => ['assets/js/producto-form.js']]) ?>
