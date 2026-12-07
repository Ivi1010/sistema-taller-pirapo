<?php
$productos = $productos ?? [];
$variantesPorProducto = $variantesPorProducto ?? [];
$titulo = $titulo ?? 'Registrar entrada de inventario';

$datosJs = json_encode(
    ['variantes' => $variantesPorProducto],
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
            <h1>Registrar entrada manual</h1>
            <p class="inv-subtitulo-pagina">
                Para cargar stock que no viene de una compra (por ejemplo, el stock inicial).
                Las compras ya suman stock solas.
            </p>
        </div>

        <div class="inv-acciones-cab">
            <a href="<?= site_url('inventario/movimientos') ?>" class="inv-btn">
                <i class="bi bi-arrow-left"></i> Volver a movimientos
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="inv-mensaje inv-mensaje-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form action="<?= site_url('inventario/movimientos/entrada/guardar') ?>" method="post" id="formEntrada">

        <?= csrf_field() ?>

        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso"><i class="bi bi-box-arrow-in-down"></i></span>
                <div>
                    <h2>Datos de la entrada</h2>
                    <p>La cantidad se ingresa en la unidad de control del producto.</p>
                </div>
            </div>

            <div class="inv-grid">

                <div class="inv-campo">
                    <label for="id_producto">Producto <span class="inv-obligatorio">*</span></label>
                    <select name="id_producto" id="id_producto" required>
                        <option value="">Seleccionar producto</option>
                        <?php foreach ($productos as $producto): ?>
                            <option value="<?= esc($producto['id_producto']) ?>"
                                    data-unidad="<?= esc($producto['abreviatura'] ?? '') ?>"
                                <?= (string) old('id_producto') === (string) $producto['id_producto'] ? 'selected' : '' ?>>
                                <?= esc($producto['nombre_producto']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="inv-campo">
                    <label for="id_variante">Variante <span class="inv-obligatorio">*</span></label>
                    <select name="id_variante" id="id_variante" required>
                        <option value="">Primero elegí el producto</option>
                    </select>
                </div>

                <div class="inv-campo">
                    <label for="cantidad">
                        Cantidad <span class="inv-obligatorio">*</span>
                        <span id="unidad-texto" class="inv-ayuda" style="display:inline;"></span>
                    </label>
                    <input type="number" name="cantidad" id="cantidad"
                           min="0.01" step="0.01"
                           value="<?= esc(old('cantidad')) ?>" required>
                </div>

                <div class="inv-campo">
                    <label for="fecha">Fecha <span class="inv-obligatorio">*</span></label>
                    <input type="date" name="fecha" id="fecha"
                           value="<?= esc(old('fecha', date('Y-m-d'))) ?>" required>
                </div>

            </div>
        </section>

        <div class="inv-barra-guardar">
            <a href="<?= site_url('inventario/movimientos') ?>" class="inv-btn">Cancelar</a>
            <button type="submit" class="inv-btn inv-btn-primario">
                <i class="bi bi-check-circle"></i> Registrar entrada
            </button>
        </div>

    </form>

</main>

<script type="application/json" id="datos-formulario"><?= $datosJs ?></script>
<script src="<?= base_url('assets/js/validaciones.js') ?>"></script>

</body>
</html>