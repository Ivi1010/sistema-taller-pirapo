<?php
$personas = $personas ?? [];
$productos = $productos ?? [];
$presentaciones = $presentaciones ?? [];
$titulo = $titulo ?? 'Registrar venta';

// Datos que usa validaciones.js. Cada presentación puede traer, además:
//   id_variante, variante (texto: marca · color · código) y stock (en la unidad de control).
$datosJs = json_encode(
    ['presentaciones' => $presentaciones],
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
            <h1>Registrar venta</h1>
            <p class="inv-subtitulo-pagina">
                La venta descuenta stock de la variante elegida, según lo que equivale cada presentación.
            </p>
        </div>

        <div class="inv-acciones-cab">
            <a href="<?= base_url('ventas') ?>" class="inv-btn">
                <i class="bi bi-arrow-left"></i> Volver al listado
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="inv-mensaje inv-mensaje-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form action="<?= base_url('ventas/guardar') ?>" method="post" id="formVenta">

        <?= csrf_field() ?>

        <!-- 1. DATOS DE LA VENTA -->
        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso">1</span>
                <div>
                    <h2>Datos de la venta</h2>
                    <p>Cliente, fecha y forma de pago.</p>
                </div>
            </div>

            <div class="inv-grid">

                <div class="inv-campo">
                    <label for="id_persona">Cliente <span class="inv-obligatorio">*</span></label>
                    <select name="id_persona" id="id_persona" required>
                        <option value="">Seleccionar cliente</option>
                        <?php foreach ($personas as $persona): ?>
                            <option value="<?= esc($persona['id_persona']) ?>"
                                <?= (string) old('id_persona') === (string) $persona['id_persona'] ? 'selected' : '' ?>>
                                <?= esc(trim(($persona['nombre'] ?? '') . ' ' . ($persona['apellido'] ?? ''))) ?>
                                <?= !empty($persona['cedula']) ? ' — ' . esc($persona['cedula']) : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="inv-campo">
                    <label for="fecha_venta">Fecha de venta <span class="inv-obligatorio">*</span></label>
                    <input type="date" name="fecha_venta" id="fecha_venta"
                           value="<?= esc(old('fecha_venta', date('Y-m-d'))) ?>" required>
                </div>

                <div class="inv-campo">
                    <label for="estado_pago">Estado del pago <span class="inv-obligatorio">*</span></label>
                    <select name="estado_pago" id="estado_pago" required>
                        <option value="Pagado" <?= old('estado_pago') === 'Pagado' ? 'selected' : '' ?>>Pagado</option>
                        <option value="Pendiente" <?= old('estado_pago') === 'Pendiente' ? 'selected' : '' ?>>Pendiente (a crédito)</option>
                    </select>
                    <span class="inv-ayuda">Si queda pendiente, se genera una cuenta por cobrar.</span>
                </div>

            </div>
        </section>

        <!-- 2. PRODUCTOS VENDIDOS -->
        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso">2</span>
                <div>
                    <h2>Productos vendidos</h2>
                    <p>Elegí el producto y la presentación. El precio se completa solo.</p>
                </div>

                <button type="button" class="inv-btn" id="btnAgregarLinea">
                    <i class="bi bi-plus-lg"></i> Agregar producto
                </button>
            </div>

            <div id="lineas" class="tx-lineas"></div>

            <div class="tx-total">
                <span>Total de la venta</span>
                <strong id="total-texto">Gs. 0</strong>
            </div>
        </section>

        <div class="inv-barra-guardar">
            <a href="<?= base_url('ventas') ?>" class="inv-btn">Cancelar</a>
            <button type="submit" class="inv-btn inv-btn-primario">
                <i class="bi bi-check-circle"></i> Guardar venta
            </button>
        </div>

    </form>

</main>

<!-- Modelo de una línea de venta (lo copia validaciones.js) -->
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
            <input type="number" name="cantidad[]" class="js-cantidad"
                   min="0.01" step="0.01" placeholder="0" required>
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

<script type="application/json" id="datos-formulario"><?= $datosJs ?></script>
<script src="<?= base_url('assets/js/validaciones.js') ?>"></script>

</body>
</html>