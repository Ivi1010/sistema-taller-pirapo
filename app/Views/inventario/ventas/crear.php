<?php
$personas        = $personas ?? [];
$productos       = $productos ?? [];
$presentaciones  = $presentaciones ?? [];
$reglasDescuento = $reglasDescuento ?? [];
$categoriasMap   = [];
foreach ($productos as $prodItem) {
    $categoriasMap[(string) $prodItem['id_producto']] = (string) ($prodItem['id_categoria'] ?? '');
}
$datosJs = json_encode([
    'presentaciones'  => $presentaciones,
    'categorias'      => $categoriasMap,
    'reglasDescuento' => $reglasDescuento,
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
?>
<?= view('layouts/_head', ['titulo' => $titulo ?? 'Registrar venta', 'extraCss' => ['assets/css/inventario.css', 'assets/css/transacciones.css']]) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Ventas</span>
            <h1>Registrar venta</h1>
            <p>Seleccioná al cliente, la condición de pago y los productos vendidos verificando el stock disponible.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('ventas') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <form action="<?= base_url('ventas/guardar') ?>" method="post" id="formVenta" data-sin-validacion>
        <?= csrf_field() ?>

        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso">1</span>
                <div>
                    <h2>Datos de la venta</h2>
                    <p>Si el pago queda pendiente, el sistema generará una cuenta por cobrar automáticamente.</p>
                </div>
            </div>

            <div class="inv-grid">
                <div class="inv-campo inv-campo-ancho">
                    <label for="id_persona">Cliente / Alumna <span class="inv-obligatorio">*</span></label>
                    <select id="id_persona" name="id_persona" required>
                        <option value="">Seleccionar cliente...</option>
                        <?php foreach ($personas as $persona): ?>
                            <?php
                            $esJur = (($persona['tipo_persona'] ?? 'Fisica') === 'Juridica');
                            $nombreCli = $esJur
                                ? (string) ($persona['razon_social'] ?? '')
                                : trim((string) (($persona['nombre'] ?? '') . ' ' . ($persona['apellido'] ?? '')));
                            $docCli = $esJur ? ($persona['ruc'] ?? '') : ($persona['cedula'] ?? '');
                            ?>
                            <option value="<?= esc($persona['id_persona']) ?>"
                                <?= (string) old('id_persona') === (string) $persona['id_persona'] ? 'selected' : '' ?>>
                                <?= esc($nombreCli) ?><?= $docCli !== '' ? ' — ' . esc(($esJur ? 'RUC: ' : 'CI: ') . $docCli) : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="inv-campo">
                    <label for="fecha_venta">Fecha de venta <span class="inv-obligatorio">*</span></label>
                    <input type="date"
                           id="fecha_venta"
                           name="fecha_venta"
                           value="<?= esc(old('fecha_venta', date('Y-m-d'))) ?>"
                           required>
                </div>

                <div class="inv-campo">
                    <label for="estado_pago">Estado del pago <span class="inv-obligatorio">*</span></label>
                    <select id="estado_pago" name="estado_pago" required>
                        <option value="Pagado" <?= old('estado_pago') === 'Pagado' ? 'selected' : '' ?>>Pagado (Contado)</option>
                        <option value="Pendiente" <?= old('estado_pago') === 'Pendiente' ? 'selected' : '' ?>>Pendiente (A crédito)</option>
                    </select>
                </div>
            </div>
        </section>

        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso">2</span>
                <div>
                    <h2>Productos vendidos</h2>
                    <p>El precio unitario y el descuento de stock se calculan según la presentación elegida.</p>
                </div>

                <button type="button" class="btn-taller btn-taller-suave btn-taller-sm" id="btn-agregar-linea">
                    <i class="bi bi-plus-circle"></i> Agregar producto
                </button>
            </div>

            <div id="lineas" class="tx-lineas"></div>

            <div id="aviso-descuento" class="tx-aviso-descuento" hidden></div>

            <div class="tx-total">
                <span>Total de la venta</span>
                <strong id="total-general">Gs. 0</strong>
            </div>
        </section>

        <div class="inv-barra-guardar">
            <a href="<?= base_url('ventas') ?>" class="btn-taller btn-taller-suave">Cancelar</a>
            <button type="submit" class="btn-taller btn-taller-primario">
                <i class="bi bi-check-circle"></i> Guardar venta
            </button>
        </div>
    </form>

    <template id="plantilla-linea">
        <div class="tx-linea js-linea">
            <div class="inv-campo">
                <label>Producto</label>
                <select name="id_producto[]" class="js-producto" required>
                    <option value="">Seleccionar producto</option>
                    <?php foreach ($productos as $producto): ?>
                        <option value="<?= esc($producto['id_producto']) ?>"
                                data-unidad="<?= esc($producto['abreviatura'] ?? ($producto['nombre_unidad'] ?? '')) ?>">
                            <?= esc($producto['nombre_producto']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="tx-info js-info-unidad"></span>
            </div>

            <div class="inv-campo">
                <label>Presentación</label>
                <select name="id_presentacion[]" class="js-presentacion" required>
                    <option value="">Primero elegí el producto</option>
                </select>
                <input type="hidden" name="id_variante[]" class="js-variante">
                <span class="tx-info js-info-stock"></span>
                <span class="tx-aviso tx-aviso-error js-aviso"></span>
            </div>

            <div class="inv-campo">
                <label>Cantidad</label>
                <input type="number"
                       name="cantidad[]"
                       class="js-cantidad"
                       min="0.01"
                       step="0.01"
                       placeholder="0"
                       required>
                <span class="tx-info js-info-conversion"></span>
            </div>

            <div class="inv-campo">
                <label>Precio unitario</label>
                <input type="text" class="js-precio-texto" placeholder="Gs. 0" readonly tabindex="-1">
            </div>

            <div class="inv-campo">
                <label>Subtotal</label>
                <span class="tx-subtotal js-subtotal">Gs. 0</span>
            </div>

            <div class="tx-linea-accion">
                <button type="button" class="inv-btn-icono js-quitar" title="Quitar producto">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    </template>

    <script type="application/json" id="datos-transaccion"><?= $datosJs ?></script>

<?= view('layouts/_pie', ['extraJs' => ['assets/js/transacciones.js']]) ?>
