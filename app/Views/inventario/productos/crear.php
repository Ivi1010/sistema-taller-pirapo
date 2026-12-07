<?php
$categorias = $categorias ?? [];
$unidades = $unidades ?? [];
$marcas = $marcas ?? [];
$colores = $colores ?? [];
$atributosPorCategoria = $atributosPorCategoria ?? [];
$titulo = $titulo ?? 'Registrar producto';

$configuracion = [
    'atributos' => $atributosPorCategoria,
    'marcas' => array_map(function ($m) {
        return ['id' => $m['id_marca'], 'nombre' => $m['nombre_marca']];
    }, $marcas),
    'colores' => array_map(function ($c) {
        return ['id' => $c['id_color'], 'nombre' => $c['nombre_color']];
    }, $colores),
];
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
            <h1>Registrar producto</h1>
            <p class="inv-subtitulo-pagina">
                Registrar un producto no agrega stock: las existencias se cargan con una compra.
            </p>
        </div>

        <div class="inv-acciones-cab">
            <a href="<?= base_url('inventario/productos') ?>" class="inv-btn">
                <i class="bi bi-arrow-left"></i> Volver al inventario
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="inv-mensaje inv-mensaje-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="inv-mensaje inv-mensaje-ok"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <form action="<?= base_url('inventario/productos/guardar') ?>" method="post" id="formularioProducto">

        <?= csrf_field() ?>

        <!-- 1. DATOS DEL PRODUCTO -->
        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso">1</span>
                <div>
                    <h2>Datos del producto</h2>
                    <p>Qué es el producto y cómo se controla su stock.</p>
                </div>
            </div>

            <div class="inv-grid">

                <div class="inv-campo">
                    <label for="nombre_producto">Nombre <span class="inv-obligatorio">*</span></label>
                    <input type="text"
                           id="nombre_producto"
                           name="nombre_producto"
                           maxlength="100"
                           placeholder="Ej.: Tela de algodón"
                           value="<?= esc(old('nombre_producto')) ?>"
                           required>
                </div>

                <div class="inv-campo">
                    <label for="id_categoria">Categoría <span class="inv-obligatorio">*</span></label>
                    <select id="id_categoria" name="id_categoria" required>
                        <option value="">Seleccionar categoría</option>
                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?= esc($categoria['id_categoria']) ?>"
                                <?= (string) old('id_categoria') === (string) $categoria['id_categoria'] ? 'selected' : '' ?>>
                                <?= esc($categoria['nombre_categoria']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="inv-campo">
                    <label for="id_unidad_base">Unidad de control <span class="inv-obligatorio">*</span></label>
                    <select id="id_unidad_base" name="id_unidad_base" required>
                        <option value="">Seleccionar unidad</option>
                        <?php foreach ($unidades as $unidad): ?>
                            <option value="<?= esc($unidad['id_unidad']) ?>"
                                    data-abrev="<?= esc($unidad['abreviatura']) ?>"
                                <?= (string) old('id_unidad_base') === (string) $unidad['id_unidad'] ? 'selected' : '' ?>>
                                <?= esc($unidad['nombre_unidad']) ?> (<?= esc($unidad['abreviatura']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="inv-ayuda">
                        En esta unidad se cuenta el stock. Ej.: las telas en cm, las agujas en unidades.
                        No se puede cambiar después.
                    </span>
                </div>

            </div>
        </section>

        <!-- 2. VARIANTES Y PRESENTACIONES -->
        <section class="inv-card">
            <div class="inv-card-cab">
                <span class="inv-paso">2</span>
                <div>
                    <h2>Variantes y presentaciones</h2>
                    <p>
                        Una variante es una versión del producto (marca, color, modelo). Si el producto
                        es uno solo, dejá los datos de la variante vacíos y completá las presentaciones.
                    </p>
                </div>

                <button type="button" class="inv-btn" id="btnAgregarVariante">
                    <i class="bi bi-plus-lg"></i> Agregar otra variante
                </button>
            </div>

            <div id="contenedorVariantes"></div>
        </section>

        <div class="inv-barra-guardar">
            <a href="<?= base_url('inventario/productos') ?>" class="inv-btn">Cancelar</a>
            <button type="submit" class="inv-btn inv-btn-primario">
                <i class="bi bi-check-circle"></i> Guardar producto
            </button>
        </div>

    </form>

</main>

<script src="<?= base_url('assets/js/validaciones.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const P = window.InvProducto;

    const CFG = <?= json_encode(
        $configuracion,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    const selCategoria = document.getElementById('id_categoria');
    const selUnidad = document.getElementById('id_unidad_base');
    const contVariantes = document.getElementById('contenedorVariantes');

    function abreviatura() {
        const opcion = selUnidad.options[selUnidad.selectedIndex];
        return opcion && opcion.value ? (opcion.dataset.abrev || '') : '';
    }

    const gestor = P.crearGestor({ conId: false, obtenerAbrev: abreviatura });

    function atributosDe(nivel) {
        const datos = CFG.atributos[selCategoria.value] || {};
        return datos[nivel] || [];
    }

    // ---------- Variantes ----------

    function opciones(lista, textoVacio) {
        return '<option value="">' + textoVacio + '</option>' + lista.map(function (x) {
            return '<option value="' + P.esc(x.id) + '">' + P.esc(x.nombre) + '</option>';
        }).join('');
    }

    function htmlAtributosVariante(indice) {
        const lista = atributosDe('variante');

        if (!lista.length) {
            return '';
        }

        return '<h4 class="inv-subtitulo">Características de esta variante</h4>' +
            '<div class="inv-grid">' +
            lista.map(function (atributo) {
                return P.campoAtributo(
                    atributo,
                    'atributos_variante[' + indice + '][' + atributo.id_atributo + ']'
                );
            }).join('') +
            '</div>';
    }

    function agregarVariante() {
        const indice = contVariantes.querySelectorAll('.inv-variante').length;

        const tarjeta = document.createElement('article');
        tarjeta.className = 'inv-variante';
        tarjeta.dataset.ref = indice;

        tarjeta.innerHTML =
            '<div class="inv-variante-cab">' +
                '<strong class="inv-variante-titulo">Variante ' + (indice + 1) + '</strong>' +
                '<button type="button" class="inv-btn inv-btn-peligro inv-btn-chico inv-quitar-variante">' +
                    '<i class="bi bi-trash"></i> Quitar variante' +
                '</button>' +
            '</div>' +

            '<div class="inv-grid">' +
                '<div class="inv-campo">' +
                    '<label>Código (opcional)</label>' +
                    '<input type="text" name="codigo_variante[]" maxlength="50" placeholder="Ej.: B-27">' +
                '</div>' +
                '<div class="inv-campo">' +
                    '<label>Marca</label>' +
                    '<select name="id_marca[]">' + opciones(CFG.marcas, 'Sin marca') + '</select>' +
                '</div>' +
                '<div class="inv-campo">' +
                    '<label>Color</label>' +
                    '<select name="id_color[]">' + opciones(CFG.colores, 'Sin color') + '</select>' +
                '</div>' +
                '<div class="inv-campo">' +
                    '<label>Descripción</label>' +
                    '<input type="text" name="descripcion_variante[]" maxlength="150" placeholder="Opcional">' +
                '</div>' +
            '</div>' +

            '<div class="inv-atributos-variante">' + htmlAtributosVariante(indice) + '</div>' +

            '<div class="inv-pres-bloque">' +
                '<h4>Presentaciones y precios</h4>' +
                '<span class="inv-ayuda">' +
                    'Cada forma de vender esta variante. "Equivale a" indica cuánto stock descuenta ' +
                    'en la unidad de control (ej.: 1 Metro = 100 cm).' +
                '</span>' +
                '<div class="inv-pres-lista"></div>' +
                '<div class="inv-pres-chips"></div>' +
            '</div>';

        contVariantes.appendChild(tarjeta);
        gestor.actualizarTodo();

        return tarjeta;
    }

    // Mantiene la numeración al quitar variantes, para que cada variante
    // quede asociada a sus características y presentaciones.
    function renumerar() {
        contVariantes.querySelectorAll('.inv-variante').forEach(function (tarjeta, i) {
            tarjeta.dataset.ref = i;
            tarjeta.querySelector('.inv-variante-titulo').textContent = 'Variante ' + (i + 1);

            tarjeta.querySelectorAll('[name^="atributos_variante["]').forEach(function (campo) {
                campo.name = campo.name.replace(/^atributos_variante\[\d+\]/, 'atributos_variante[' + i + ']');
            });

            tarjeta.querySelectorAll('.inv-ref').forEach(function (oculto) {
                oculto.value = i;
            });
        });
    }

    // ---------- Eventos ----------

    selCategoria.addEventListener('change', function () {
        contVariantes.querySelectorAll('.inv-variante').forEach(function (tarjeta) {
            tarjeta.querySelector('.inv-atributos-variante').innerHTML =
                htmlAtributosVariante(tarjeta.dataset.ref);
        });
    });

    selUnidad.addEventListener('change', function () {
        gestor.actualizarTodo();
    });

    document.getElementById('btnAgregarVariante').addEventListener('click', function () {
        agregarVariante();
    });

    contVariantes.addEventListener('click', function (evento) {
        const boton = evento.target.closest('.inv-quitar-variante');

        if (!boton) {
            return;
        }

        if (!confirm('¿Quitar esta variante y sus presentaciones?')) {
            return;
        }

        boton.closest('.inv-variante').remove();
        renumerar();
    });

    document.getElementById('formularioProducto').addEventListener('submit', function (evento) {
        const error = gestor.validar(true);

        if (error) {
            evento.preventDefault();
            alert(error);
        }
    });

    // ---------- Inicio ----------

    agregarVariante();
});
</script>

</body>
</html>