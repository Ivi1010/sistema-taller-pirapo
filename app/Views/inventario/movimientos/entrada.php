<?php
$productos            = $productos ?? [];
$variantesPorProducto = $variantesPorProducto ?? [];
?>
<?= view('layouts/_head', ['titulo' => 'Registrar entrada de inventario', 'extraCss' => ['assets/css/transacciones.css']]) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Inventario</span>
            <h1>Registrar entrada manual</h1>
            <p>Ingresá existencias iniciales o ajustes positivos directamente en la unidad de control de una variante.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('inventario/movimientos') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <section class="tarjeta-sistema tarjeta-formulario-angosta">
        <div class="tarjeta-cabecera">
            <div class="tarjeta-icono"><i class="bi bi-box-arrow-in-down"></i></div>
            <div>
                <h2>Detalle de la entrada</h2>
                <p>Seleccioná primero el producto, luego la variante específica y la cantidad a incorporar.</p>
            </div>
        </div>

        <form action="<?= base_url('inventario/movimientos/entrada/guardar') ?>" method="post" id="formEntrada">
            <?= csrf_field() ?>

            <div class="grid-formulario">
                <div class="campo-grupo campo-grupo-completo">
                    <label for="selectProductoEntrada">Producto <span class="requerido">*</span></label>
                    <select id="selectProductoEntrada" name="id_producto" required>
                        <option value="">Seleccionar producto...</option>
                        <?php foreach ($productos as $prod): ?>
                            <?php $unidadTxt = $prod['abreviatura'] ?: ($prod['nombre_unidad'] ?? 'un.'); ?>
                            <option value="<?= esc($prod['id_producto']) ?>"
                                    data-unidad="<?= esc($unidadTxt) ?>"
                                    <?= (string) old('id_producto') === (string) $prod['id_producto'] ? 'selected' : '' ?>>
                                <?= esc($prod['nombre_producto']) ?> (<?= esc($prod['nombre_unidad'] ?? $unidadTxt) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo-grupo campo-grupo-completo">
                    <label for="selectVarianteEntrada">Variante <span class="requerido">*</span></label>
                    <select id="selectVarianteEntrada" name="id_variante" required>
                        <option value="">Seleccionar variante...</option>
                        <?php foreach ($variantesPorProducto as $idProd => $listaVar): ?>
                            <?php foreach ($listaVar as $v): ?>
                                <option value="<?= esc($v['id']) ?>"
                                        data-producto="<?= esc($idProd) ?>"
                                        <?= (string) old('id_variante') === (string) $v['id'] ? 'selected' : '' ?>>
                                    <?= esc($v['texto']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="campo-grupo">
                    <label for="cantidad">Cantidad a ingresar (<span id="unidadEntrada">un.</span>) <span class="requerido">*</span></label>
                    <input type="number"
                           id="cantidad"
                           name="cantidad"
                           min="0.0001"
                           step="any"
                           value="<?= esc(old('cantidad')) ?>"
                           placeholder="Ej.: 100"
                           required>
                </div>

                <div class="campo-grupo">
                    <label for="fecha">Fecha del movimiento <span class="requerido">*</span></label>
                    <input type="date"
                           id="fecha"
                           name="fecha"
                           value="<?= esc(old('fecha', date('Y-m-d'))) ?>"
                           required>
                </div>
            </div>

            <div class="barra-acciones-form">
                <a href="<?= base_url('inventario/movimientos') ?>" class="btn-taller btn-taller-suave">Cancelar</a>
                <button type="submit" class="btn-taller btn-taller-primario">
                    <i class="bi bi-check-circle"></i> Registrar entrada
                </button>
            </div>
        </form>
    </section>

<?= view('layouts/_pie', ['extraJs' => ['assets/js/transacciones.js']]) ?>
