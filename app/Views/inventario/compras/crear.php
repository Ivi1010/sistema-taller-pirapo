<?php
$proveedores = $proveedores ?? [];
$productos = $productos ?? [];
$presentacionesPorProducto = $presentacionesPorProducto ?? [];
$titulo = $titulo ?? 'Registrar compra';

// Datos que usa validaciones.js (presentaciones de cada producto).
$datosJs = json_encode(
    ['presentaciones' => $presentacionesPorProducto],
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo) ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/inventario.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/transacciones.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<?= view('layouts/_barra_superior') ?>
<?= view('layouts/_menu') ?>

<main class="contenedor inv-pagina">

    <div class="inv-encabezado">
        <div>
            <span class="inv-etiqueta">INVENTARIO</span>
            <h1>Registrar compra</h1>
            <p class="inv-subtitulo-pagina">
                Los materiales comprados suman stock automáticamente en la unidad de control de cada producto.
            </p>
        </div>

        <div class="inv-acciones-cab">
            <a href="<?= base_url('compras') ?>" class="inv-btn">
                <i class="bi bi-arrow-left"></i> Volver al listado
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="inv-mensaje inv-mensaje-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form action="<?= base_url('compras/guardar') ?>" method="post" id="formCompra">

        <?= csrf_field() ?>

        <!-- 1. DATOS DE LA COMPRA -->
        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso">1</span>
                <div>
                    <h2>Datos de la compra</h2>
                    <p>Cuándo se compró y a quién.</p>
                </div>
            </div>

            <div class="inv-grid">

                <div class="inv-campo">
                    <label for="fecha_compra">Fecha de compra <span class="inv-obligatorio">*</span></label>
                    <input type="date" id="fecha_compra" name="fecha_compra"
                           value="<?= esc(old('fecha_compra', date('Y-m-d'))) ?>" required>
                </div>

                <div class="inv-campo">
                    <label for="id_persona">Proveedor <span class="inv-obligatorio">*</span></label>
                    <select name="id_persona" id="id_persona" required>
                        <option value="">Seleccionar proveedor</option>

                        <?php foreach ($proveedores as $proveedor): ?>
                            <?php
                                $esJuridica = ($proveedor['tipo_persona'] ?? '') === 'Juridica';

                                $nombreProveedor = $esJuridica
                                    ? ($proveedor['razon_social'] ?? '')
                                    : trim(($proveedor['nombre'] ?? '') . ' ' . ($proveedor['apellido'] ?? ''));

                                $documento = $esJuridica
                                    ? ($proveedor['ruc'] ?? '')
                                    : ($proveedor['cedula'] ?? '');
                            ?>
                            <option value="<?= esc($proveedor['id_persona']) ?>"
                                <?= (string) old('id_persona') === (string) $proveedor['id_persona'] ? 'selected' : '' ?>>
                                <?= esc($nombreProveedor) ?> — <?= esc(($esJuridica ? 'RUC: ' : 'C.I.: ') . $documento) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>
        </section>

        <!-- 2. MATERIALES COMPRADOS -->
        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso">2</span>
                <div>
                    <h2>Materiales comprados</h2>
                    <p>Elegí el producto y la presentación en la que lo compraste (la presentación indica la variante).</p>
                </div>

                <button type="button" class="inv-btn" id="btnAgregarLinea">
                    <i class="bi bi-plus-lg"></i> Agregar material
                </button>
            </div>

            <div id="lineas" class="tx-lineas"></div>

            <div class="tx-total">
                <span>Total de la compra</span>
                <strong id="total-texto">Gs. 0</strong>
            </div>
        </section>

        <!-- 3. PAGO -->
        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso">3</span>
                <div>
                    <h2>Pago inicial</h2>
                    <p>Ingresá cero si la compra queda totalmente a crédito. Los pagos siguientes se registran desde el detalle.</p>
                </div>
            </div>

            <div class="tx-pago-grid">

                <div class="inv-campo">
                    <label for="monto_pagado">Monto pagado ahora <span class="inv-obligatorio">*</span></label>
                    <div class="tx-prefijo">
                        <span>Gs.</span>
                        <input type="number" id="monto_pagado" name="monto_pagado"
                               min="0" step="0.01"
                               value="<?= esc(old('monto_pagado', '0')) ?>" required>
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
            <a href="<?= base_url('compras') ?>" class="inv-btn">Cancelar</a>
            <button type="submit" class="inv-btn inv-btn-primario">
                <i class="bi bi-check-circle"></i> Registrar compra
            </button>
        </div>

    </form>

</main>

<!-- Modelo de una línea de compra (lo copia validaciones.js) -->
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
            <input type="number" name="cantidad[]" class="js-cantidad"
                   min="0.01" step="0.01" placeholder="Ej.: 3" required>
            <span class="tx-info js-info-conversion"></span>
        </div>

        <div class="inv-campo">
            <label>Precio de compra</label>
            <input type="number" name="precio[]" class="js-precio"
                   min="0" step="0.01" placeholder="Ej.: 15000" required>
            <span class="tx-info">Por cada presentación</span>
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

<script type="application/json" id="datos-formulario"><?= $datosJs ?></script>
<script src="<?= base_url('assets/js/validaciones.js') ?>"></script>

</body>
</html>