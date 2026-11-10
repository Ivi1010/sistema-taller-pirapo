<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($titulo) ?></title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #222;
        }

        .contenedor {
            max-width: 950px;
            margin: auto;
        }

        .encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0;
        }

        h2 {
            margin-top: 0;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .campo {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .campo-completo {
            grid-column: 1 / -1;
        }

        label {
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
            background: white;
        }

        .ayuda {
            color: #6c757d;
            font-size: 13px;
            margin-top: 4px;
        }

        .tabla-contenedor {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            text-align: left;
            background: #f1f3f5;
            padding: 12px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            vertical-align: middle;
        }

        td input {
            min-width: 120px;
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 7px;
            padding: 10px 16px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-volver {
            background: #6c757d;
            color: white;
        }

        .btn-agregar {
            background: #0d6efd;
            color: white;
            margin-top: 15px;
        }

        .btn-eliminar {
            background: #dc3545;
            color: white;
            padding: 8px 11px;
        }

        .btn-guardar {
            background: #198754;
            color: white;
        }

        .acciones {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .alerta {
            background: #f8d7da;
            color: #842029;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .check-variable {
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 7px;
            font-weight: normal;
        }

        .check-variable input {
            width: auto;
        }

        @media (max-width: 700px) {

            body {
                padding: 15px;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .encabezado {
                gap: 15px;
                align-items: flex-start;
                flex-direction: column;
            }

        }

    </style>

</head>

<body>

<div class="contenedor">

    <div class="encabezado">

        <h1>Registrar producto</h1>

        <a
            href="<?= site_url('inventario/productos') ?>"
            class="btn btn-volver"
        >
            ← Volver a productos
        </a>

    </div>


    <?php if (session()->getFlashdata('error')): ?>

        <div class="alerta">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>

    <?php endif; ?>


    <form
        action="<?= site_url('inventario/productos/guardar') ?>"
        method="post"
    >

        <?= csrf_field() ?>


        <!-- INFORMACIÓN BÁSICA -->

        <div class="card">

            <h2>Información del producto</h2>

            <div class="grid">

                <div class="campo campo-completo">

                    <label for="nombre_producto">
                        Nombre del producto
                    </label>

                    <input
                        type="text"
                        id="nombre_producto"
                        name="nombre_producto"
                        maxlength="100"
                        placeholder="Ej.: Tela de algodón"
                        value="<?= old('nombre_producto') ?>"
                        required
                    >

                </div>


                <div class="campo">

                    <label for="id_categoria">
                        Categoría
                    </label>

                    <select
                        id="id_categoria"
                        name="id_categoria"
                        required
                    >

                        <option value="">
                            Seleccione una categoría
                        </option>

                        <?php foreach ($categorias as $categoria): ?>

                            <option
                                value="<?= $categoria['id_categoria'] ?>"
                                <?= old('id_categoria') == $categoria['id_categoria'] ? 'selected' : '' ?>
                            >
                                <?= esc($categoria['nombre_categoria']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="campo">

                    <label for="id_unidad_base">
                        Unidad de control
                    </label>

                    <select
                        id="id_unidad_base"
                        name="id_unidad_base"
                        required
                    >

                        <option value="">
                            Seleccione una unidad
                        </option>

                        <?php foreach ($unidades as $unidad): ?>

                            <option
                                value="<?= $unidad['id_unidad'] ?>"
                                data-abreviatura="<?= esc($unidad['abreviatura']) ?>"
                                <?= old('id_unidad_base') == $unidad['id_unidad'] ? 'selected' : '' ?>
                            >
                                <?= esc($unidad['nombre_unidad']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <span class="ayuda">
                        Es la unidad que utilizará el sistema para controlar el stock.
                    </span>

                </div>

            </div>

        </div>


        <!-- PRESENTACIONES -->

        <div class="card">

            <h2>Presentaciones</h2>

            <p class="ayuda">
                Indicá cómo se vende o se presenta este producto,
                cuánto contiene y su precio.
            </p>


            <div class="tabla-contenedor">

                <table>

                    <thead>

                        <tr>

                            <th>Presentación</th>

                            <th>Contiene</th>

                            <th>Precio de venta</th>

                            <th></th>

                        </tr>

                    </thead>


                    <tbody id="lista-presentaciones">

                        <tr class="fila-presentacion">

                            <td>

                                <input
                                    type="text"
                                    name="nombre_presentacion[]"
                                    placeholder="Ej.: Unidad"
                                    required
                                >

                            </td>


                            <td>

                                <div style="display:flex; gap:6px; align-items:center;">

                                    <input
                                        type="number"
                                        name="contenido_presentacion[]"
                                        min="0.0001"
                                        step="0.0001"
                                        placeholder="1"
                                        required
                                    >

                                    <span class="unidad-texto">
                                        unidad
                                    </span>

                                </div>

                            </td>


                            <td>

                                <input
                                    type="number"
                                    name="precio_venta[]"
                                    min="0"
                                    step="0.01"
                                    placeholder="0"
                                    required
                                >

                            </td>


                            <td>

                                <button
                                    type="button"
                                    class="btn btn-eliminar"
                                    onclick="eliminarPresentacion(this)"
                                >
                                    ✕
                                </button>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>


            <button
                type="button"
                class="btn btn-agregar"
                onclick="agregarPresentacion()"
            >
                + Agregar presentación
            </button>


            <div class="ayuda" style="margin-top:15px;">

                Ejemplo: una presentación "Paquete" puede contener
                10 unidades. Un "Rollo" puede contener 50 metros.

            </div>

        </div>


        <div class="acciones">

            <a
                href="<?= site_url('inventario/productos') ?>"
                class="btn btn-volver"
            >
                Cancelar
            </a>

            <button
                type="submit"
                class="btn btn-guardar"
            >
                Guardar producto
            </button>

        </div>

    </form>

</div>


<script>

let unidadSeleccionada = 'unidad';


document.getElementById('id_unidad_base')
    .addEventListener('change', actualizarUnidades);


function actualizarUnidades()
{
    const select = document.getElementById('id_unidad_base');

    const opcion = select.options[select.selectedIndex];

    if (!opcion || !opcion.value) {
        unidadSeleccionada = 'unidad';
    } else {
        unidadSeleccionada = opcion.textContent.trim();
    }

    document
        .querySelectorAll('.unidad-texto')
        .forEach(elemento => {
            elemento.textContent = unidadSeleccionada;
        });
}


function agregarPresentacion()
{
    const lista = document.getElementById('lista-presentaciones');

    const fila = document.createElement('tr');

    fila.className = 'fila-presentacion';

    fila.innerHTML = `

        <td>

            <input
                type="text"
                name="nombre_presentacion[]"
                placeholder="Ej.: Paquete"
                required
            >

        </td>

        <td>

            <div style="display:flex; gap:6px; align-items:center;">

                <input
                    type="number"
                    name="contenido_presentacion[]"
                    min="0.0001"
                    step="0.0001"
                    placeholder="10"
                    required
                >

                <span class="unidad-texto">
                    ${unidadSeleccionada}
                </span>

            </div>

        </td>

        <td>

            <input
                type="number"
                name="precio_venta[]"
                min="0"
                step="0.01"
                placeholder="0"
                required
            >

        </td>

        <td>

            <button
                type="button"
                class="btn btn-eliminar"
                onclick="eliminarPresentacion(this)"
            >
                ✕
            </button>

        </td>

    `;

    lista.appendChild(fila);
}


function eliminarPresentacion(boton)
{
    const filas = document.querySelectorAll('.fila-presentacion');

    if (filas.length <= 1) {
        alert('Debe existir al menos una presentación.');
        return;
    }

    boton.closest('tr').remove();
}

</script>

</body>

</html>