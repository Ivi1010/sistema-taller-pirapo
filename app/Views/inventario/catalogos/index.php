
<?php
$tipoEdicion = $tipoEdicion ?? null;
$editar = $editar ?? null;

$secciones = [
    'categoria' => [
        'titulo' => 'Categorías',
        'singular' => 'Categoría',
        'icono' => 'bi-tags',
        'nombre' => 'nombre_categoria',
        'id' => 'id_categoria',
        'campos' => [
            'nombre_categoria' => 'Nombre de la categoría'
        ],
        'guardar' => 'inventario/catalogos/categoria/guardar',
        'actualizar' => 'inventario/catalogos/categoria/actualizar/'
    ],
    'unidad' => [
        'titulo' => 'Unidades de medida',
        'singular' => 'Unidad de medida',
        'icono' => 'bi-rulers',
        'nombre' => 'nombre_unidad',
        'id' => 'id_unidad',
        'campos' => [
            'nombre_unidad' => 'Nombre de la unidad',
            'abreviatura' => 'Abreviatura'
        ],
        'guardar' => 'inventario/catalogos/unidad/guardar',
        'actualizar' => 'inventario/catalogos/unidad/actualizar/'
    ],
    'marca' => [
        'titulo' => 'Marcas',
        'singular' => 'Marca',
        'icono' => 'bi-award',
        'nombre' => 'nombre_marca',
        'id' => 'id_marca',
        'campos' => [
            'nombre_marca' => 'Nombre de la marca'
        ],
        'guardar' => 'inventario/catalogos/marca/guardar',
        'actualizar' => 'inventario/catalogos/marca/actualizar/'
    ],
    'color' => [
        'titulo' => 'Colores',
        'singular' => 'Color',
        'icono' => 'bi-palette',
        'nombre' => 'nombre_color',
        'id' => 'id_color',
        'campos' => [
            'nombre_color' => 'Nombre del color',
            'codigo_hex' => 'Código hexadecimal (opcional)'
        ],
        'guardar' => 'inventario/catalogos/color/guardar',
        'actualizar' => 'inventario/catalogos/color/actualizar/'
    ]
];

$tabInicial = $tipoEdicion ?: 'categoria';
?>

<style>
.catalogos-contenedor {
    padding: 24px;
}

.catalogos-encabezado {
    margin-bottom: 24px;
}

.catalogos-encabezado h2 {
    color: #572034;
    font-weight: 700;
    margin-bottom: 6px;
}

.catalogos-encabezado p {
    color: #777;
    margin: 0;
}

.catalogos-pestanas {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 22px;
    padding: 10px;
    background: #faf6f0;
    border-radius: 12px;
}

.catalogos-pestanas button {
    border: none;
    background: transparent;
    color: #572034;
    padding: 11px 17px;
    border-radius: 9px;
    font-weight: 600;
    transition: .2s;
}

.catalogos-pestanas button:hover,
.catalogos-pestanas button.activa {
    background: #762c45;
    color: white;
}

.catalogos-panel {
    display: none;
}

.catalogos-panel.activo {
    display: block;
}

.catalogos-tarjeta {
    background: #fff;
    border: 1px solid #eee3e6;
    border-radius: 13px;
    padding: 22px;
    margin-bottom: 22px;
    box-shadow: 0 3px 12px rgba(87, 32, 52, .04);
}

.catalogos-tarjeta h5 {
    color: #572034;
    font-weight: 700;
    margin-bottom: 18px;
}

.catalogos-contenedor .form-label {
    color: #572034;
    font-weight: 600;
}

.catalogos-contenedor .form-control {
    border-radius: 8px;
    border-color: #e5d6db;
    padding: 10px 12px;
}

.catalogos-contenedor .form-control:focus {
    border-color: #a65b72;
    box-shadow: 0 0 0 .2rem rgba(118, 44, 69, .10);
}

.catalogos-boton {
    background: #762c45;
    border: none;
    color: white;
    border-radius: 8px;
    padding: 10px 17px;
    font-weight: 600;
}

.catalogos-boton:hover {
    background: #572034;
    color: white;
}

.catalogos-boton-secundario {
    background: #f4e8ec;
    color: #762c45;
    border: none;
    border-radius: 8px;
    padding: 10px 17px;
    font-weight: 600;
    text-decoration: none;
}

.catalogos-tabla th {
    background: #faf6f0;
    color: #572034;
    font-weight: 700;
    white-space: nowrap;
}

.catalogos-tabla td {
    vertical-align: middle;
}

.catalogos-estado {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}

.catalogos-activo {
    background: #e3f3e8;
    color: #267344;
}

.catalogos-inactivo {
    background: #f8e5e5;
    color: #a33c3c;
}

.catalogos-acciones {
    display: flex;
    gap: 7px;
    flex-wrap: wrap;
}

.catalogos-editar {
    color: #762c45;
    background: #f4e8ec;
    border: none;
    border-radius: 7px;
    padding: 7px 11px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}

.catalogos-estado-btn {
    border: none;
    border-radius: 7px;
    padding: 7px 11px;
    font-size: 13px;
    font-weight: 600;
}

.catalogos-color {
    width: 25px;
    height: 25px;
    display: inline-block;
    border-radius: 6px;
    border: 1px solid #ddd;
    vertical-align: middle;
    margin-right: 7px;
}

.catalogos-vacio {
    text-align: center;
    padding: 25px;
    color: #888;
}

@media (max-width: 768px) {
    .catalogos-contenedor {
        padding: 12px;
    }

    .catalogos-pestanas {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .catalogos-pestanas button {
        width: 100%;
    }
}
</style>

<div class="catalogos-contenedor">

    <div class="catalogos-encabezado">
        <h2><i class="bi bi-collection me-2"></i>Catálogos del inventario</h2>
        <p>Administración de categorías, unidades de medida, marcas y colores.</p>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="catalogos-pestanas">
        <?php foreach ($secciones as $tipo => $seccion): ?>
            <button
                type="button"
                class="catalogos-tab <?= $tabInicial === $tipo ? 'activa' : '' ?>"
                data-tab="<?= esc($tipo) ?>">
                <i class="bi <?= esc($seccion['icono']) ?> me-2"></i>
                <?= esc($seccion['titulo']) ?>
            </button>
        <?php endforeach; ?>
    </div>

    <?php foreach ($secciones as $tipo => $seccion): ?>

        <?php
        $esEdicion = ($tipoEdicion === $tipo && $editar !== null);

        $accion = $esEdicion
            ? site_url($seccion['actualizar'] . $editar[$seccion['id']])
            : site_url($seccion['guardar']);
        ?>

        <section
            class="catalogos-panel <?= $tabInicial === $tipo ? 'activo' : '' ?>"
            id="panel-<?= esc($tipo) ?>">

            <!-- FORMULARIO -->
            <div class="catalogos-tarjeta">

                <h5>
                    <i class="bi <?= esc($seccion['icono']) ?> me-2"></i>
                    <?= $esEdicion
                        ? 'Editar ' . esc($seccion['singular'])
                        : 'Registrar ' . esc($seccion['singular']) ?>
                </h5>

                <form action="<?= $accion ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="row g-3">

                        <?php foreach ($seccion['campos'] as $campo => $etiqueta): ?>

                            <div class="<?= $campo === 'codigo_hex' ? 'col-md-6' : 'col-md-6' ?>">

                                <label class="form-label" for="<?= esc($campo) ?>">
                                    <?= esc($etiqueta) ?>
                                    <?php if ($campo === 'codigo_hex'): ?>
                                        <small class="text-muted">(opcional)</small>
                                    <?php else: ?>
                                        <span class="text-danger">*</span>
                                    <?php endif; ?>
                                </label>

                                <?php
                                $valor = old(
                                    $campo,
                                    $esEdicion ? ($editar[$campo] ?? '') : ''
                                );
                                ?>

                                <?php if ($campo === 'codigo_hex'): ?>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="<?= esc($campo) ?>"
                                        name="<?= esc($campo) ?>"
                                        value="<?= esc($valor) ?>"
                                        placeholder="#762C45"
                                        maxlength="7"
                                        pattern="#[0-9A-Fa-f]{6}"
                                        title="Ingresá un código hexadecimal como #762C45">
                                <?php else: ?>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="<?= esc($campo) ?>"
                                        name="<?= esc($campo) ?>"
                                        value="<?= esc($valor) ?>"
                                        placeholder="Ingresar <?= strtolower(esc($etiqueta)) ?>"
                                        maxlength="<?= $campo === 'abreviatura' ? '10' : ($campo === 'nombre_marca' ? '80' : '50') ?>"
                                        required>
                                <?php endif; ?>

                            </div>

                        <?php endforeach; ?>

                        <div class="col-12 d-flex gap-2 flex-wrap">

                            <button type="submit" class="catalogos-boton">
                                <i class="bi bi-save me-2"></i>
                                <?= $esEdicion ? 'Guardar cambios' : 'Registrar' ?>
                            </button>

                            <?php if ($esEdicion): ?>
                                <a href="<?= site_url('inventario/catalogos') ?>"
                                   class="catalogos-boton-secundario">
                                    <i class="bi bi-x-circle me-2"></i>
                                    Cancelar
                                </a>
                            <?php endif; ?>

                        </div>

                    </div>
                </form>

            </div>

            <!-- TABLA -->
            <div class="catalogos-tarjeta">

                <h5>
                    <i class="bi bi-list-ul me-2"></i>
                    <?= esc($seccion['titulo']) ?> registradas
                </h5>

                <div class="table-responsive">
                    <table class="table table-hover catalogos-tabla align-middle">

                        <thead>
                            <tr>
                                <th>Código</th>

                                <?php foreach ($seccion['campos'] as $campo => $etiqueta): ?>
                                    <th>
                                        <?= esc($etiqueta) ?>
                                    </th>
                                <?php endforeach; ?>

                                <?php if ($tipo !== 'categoria'): ?>
                                    <th>Estado</th>
                                <?php endif; ?>

                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php
                            $lista = [
                                'categoria' => $categorias,
                                'unidad' => $unidades,
                                'marca' => $marcas,
                                'color' => $colores
                            ][$tipo];
                            ?>

                            <?php if (!empty($lista)): ?>

                                <?php foreach ($lista as $registro): ?>

                                    <tr>
                                        <td><?= esc($registro[$seccion['id']]) ?></td>

                                        <?php foreach ($seccion['campos'] as $campo => $etiqueta): ?>
                                            <td>

                                                <?php if ($campo === 'codigo_hex'): ?>

                                                    <?php if (!empty($registro[$campo])): ?>
                                                        <span
                                                            class="catalogos-color"
                                                            style="background-color: <?= esc($registro[$campo]) ?>;">
                                                        </span>
                                                        <?= esc($registro[$campo]) ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">Sin código</span>
                                                    <?php endif; ?>

                                                <?php else: ?>
                                                    <?= esc($registro[$campo]) ?>
                                                <?php endif; ?>

                                            </td>
                                        <?php endforeach; ?>

                                        <?php if ($tipo !== 'categoria'): ?>
                                            <td>
                                                <?php
                                                $estaActivo = $tipo === 'unidad'
                                                    ? $registro['estado'] === 'Activo'
                                                    : (int) $registro['estado'] === 1;
                                                ?>

                                                <span class="catalogos-estado <?= $estaActivo ? 'catalogos-activo' : 'catalogos-inactivo' ?>">
                                                    <?= $estaActivo ? 'Activo' : 'Inactivo' ?>
                                                </span>
                                            </td>
                                        <?php endif; ?>

                                        <td>
                                            <div class="catalogos-acciones justify-content-center">

                                                <a
                                                    href="<?= site_url('inventario/catalogos/' . $tipo . '/editar/' . $registro[$seccion['id']]) ?>"
                                                    class="catalogos-editar">
                                                    <i class="bi bi-pencil-square me-1"></i>
                                                    Editar
                                                </a>

                                                <?php if ($tipo !== 'categoria'): ?>

                                                    <?php
                                                    $rutaEstado = [
                                                        'unidad' => 'unidad',
                                                        'marca' => 'marca',
                                                        'color' => 'color'
                                                    ][$tipo];
                                                    ?>

                                                    <form
                                                        action="<?= site_url('inventario/catalogos/' . $rutaEstado . '/cambiar-estado/' . $registro[$seccion['id']]) ?>"
                                                        method="post"
                                                        onsubmit="return confirm('¿Deseás cambiar el estado de este registro?');">

                                                        <?= csrf_field() ?>

                                                        <button
                                                            type="submit"
                                                            class="catalogos-estado-btn <?= $estaActivo ? 'btn btn-outline-danger' : 'btn btn-outline-success' ?>">
                                                            <i class="bi <?= $estaActivo ? 'bi-toggle-off' : 'bi-toggle-on' ?> me-1"></i>
                                                            <?= $estaActivo ? 'Desactivar' : 'Activar' ?>
                                                        </button>

                                                    </form>

                                                <?php endif; ?>

                                            </div>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="<?= $tipo === 'categoria' ? 3 : count($seccion['campos']) + 3 ?>"
                                        class="catalogos-vacio">
                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                        No hay registros disponibles.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>
                </div>

            </div>

        </section>

    <?php endforeach; ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const botones = document.querySelectorAll('.catalogos-tab');
    const paneles = document.querySelectorAll('.catalogos-panel');

    botones.forEach(function (boton) {

        boton.addEventListener('click', function () {

            const tipo = this.dataset.tab;

            botones.forEach(function (b) {
                b.classList.remove('activa');
            });

            paneles.forEach(function (panel) {
                panel.classList.remove('activo');
            });

            this.classList.add('activa');

            const panelSeleccionado = document.getElementById('panel-' + tipo);

            if (panelSeleccionado) {
                panelSeleccionado.classList.add('activo');
            }

        });

    });

});
</script>
