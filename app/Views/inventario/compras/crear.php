<?php
$proveedores               = $proveedores ?? [];
$productos                 = $productos ?? [];
$presentacionesPorProducto = $presentacionesPorProducto ?? [];
$datosJs                   = json_encode(['presentaciones' => $presentacionesPorProducto], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
?>
<?= view('layouts/_head', ['titulo' => $titulo ?? 'Registrar compra', 'extraCss' => ['assets/css/inventario.css', 'assets/css/transacciones.css']]) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Compras</span>
            <h1>Registrar compra a proveedor</h1>
            <p>Ingresá los materiales adquiridos; el sistema calculará el total y sumará el stock en unidad base.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('compras') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <form action="<?= base_url('compras/guardar') ?>" method="post" id="formCompra" data-sin-validacion>
        <?= csrf_field() ?>

        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso">1</span>
                <div>
                    <h2>Datos de la compra</h2>
                    <p>Seleccioná la fecha del comprobante y el proveedor.</p>
                </div>
            </div>

            <div class="inv-grid">
                <div class="inv-campo">
                    <label for="fecha_compra">Fecha de compra <span class="inv-obligatorio">*</span></label>
                    <input type="date"
                           id="fecha_compra"
                           name="fecha_compra"
                           value="<?= esc(old('fecha_compra', date('Y-m-d'))) ?>"
                           required>
                </div>

                <div class="inv-campo inv-campo-ancho">
                    <label for="id_persona">Proveedor <span class="inv-obligatorio">*</span></label>
                    <select id="id_persona" name="id_persona" required>
                        <option value="">Seleccionar proveedor...</option>
                        <?php foreach ($proveedores as $proveedor): ?>
                            <?php
                            $esJuridica = (($proveedor['tipo_persona'] ?? 'Fisica') === 'Juridica');
                            $nombreProv = $esJuridica
                                ? (string) ($proveedor['razon_social'] ?? '')
                                : trim((string) (($proveedor['nombre'] ?? '') . ' ' . ($proveedor['apellido'] ?? '')));
                            $doc = $esJuridica ? ($proveedor['ruc'] ?? '') : ($proveedor['cedula'] ?? '');
                            ?>
                            <option value="<?= esc($proveedor['id_persona']) ?>"
                                <?= (string) old('id_persona') === (string) $proveedor['id_persona'] ? 'selected' : '' ?>>
                                <?= esc($nombreProv) ?><?= $doc !== '' ? ' — ' . esc(($esJuridica ? 'RUC: ' : 'CI: ') . $doc) : '' ?>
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
                    <h2>Materiales comprados</h2>
                    <p>Elegí el producto, la presentación y el costo por cada presentación adquirida.</p>
                </div>

                <button type="button" class="btn-taller btn-taller-suave btn-taller-sm" id="btn-agregar-linea">
                    <i class="bi bi-plus-circle"></i> Agregar material
                </button>
            </div>

            <div id="lineas" class="tx-lineas"></div>

            <div class="tx-total">
                <span>Total de la compra</span>
                <strong id="total-general">Gs. 0</strong>
            </div>
        </section>

        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso">3</span>
                <div>
                    <h2>Pago inicial</h2>
                    <p>Ingresá 0 si la compra queda a crédito. Los abonos posteriores se cargan desde el detalle.</p>
                </div>
            </div>

            <div class="tx-pago-grid">
                <div class="inv-campo">
                    <label for="monto_pagado">Monto pagado ahora (Gs.) <span class="inv-obligatorio">*</span></label>
                    <div class="input-prefijo-gs">
                        <span class="prefijo">Gs.</span>
                        <input type="text"
                               inputmode="numeric"
                               id="monto_pagado"
                               name="monto_pagado"
                               data-moneda-gs
                               data-min="0"
                               value="<?= esc(old('monto_pagado') !== null ? formatear_input_gs(old('monto_pagado')) : '0') ?>"
                               placeholder="0"
                               required>
                    </div>
                </div>

                <div class="tx-resumen-pago">
                    <span>Monto pagado</span>
                    <strong id="resumen-pagado">Gs. 0</strong>
                </div>

                <div class="tx-resumen-pago">
                    <span>Saldo pendiente</span>
                    <strong id="resumen-saldo">Gs. 0</strong>
                </div>
            </div>
        </section>

        <div class="inv-barra-guardar">
            <a href="<?= base_url('compras') ?>" class="btn-taller btn-taller-suave">Cancelar</a>
            <button type="submit" class="btn-taller btn-taller-primario">
                <i class="bi bi-check-circle"></i> Registrar compra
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
                <span class="tx-info js-info-unidad">Elegí el material que compraste.</span>
            </div>

            <div class="inv-campo">
                <label>Presentación</label>
                <select name="id_presentacion[]" class="js-presentacion" required>
                    <option value="">Primero elegí el producto</option>
                </select>
                <input type="hidden" name="id_variante[]" class="js-variante">
            </div>

            <div class="inv-campo">
                <label>Cantidad</label>
                <input type="number"
                       name="cantidad[]"
                       class="js-cantidad"
                       min="0.01"
                       step="0.01"
                       placeholder="Ej.: 3"
                       required>
                <span class="tx-info js-info-conversion"></span>
            </div>

            <div class="inv-campo">
                <label>Precio compra (Gs.)</label>
                <input type="text"
                       inputmode="numeric"
                       name="precio[]"
                       class="js-precio"
                       data-moneda-gs
                       data-min="0"
                       placeholder="Ej.: 15.000"
                       required>
                <span class="tx-info">Por presentación</span>
            </div>

            <div class="inv-campo">
                <label>Subtotal</label>
                <span class="tx-subtotal js-subtotal">Gs. 0</span>
            </div>

            <div class="tx-linea-accion">
                <button type="button" class="inv-btn-icono js-quitar" title="Quitar material">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    </template>

    <script type="application/json" id="datos-transaccion"><?= $datosJs ?></script>

<?= view('layouts/_pie', ['extraJs' => ['assets/js/transacciones.js']]) ?>
