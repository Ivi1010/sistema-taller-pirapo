<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo) ?></title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            color: #333;
        }

        .contenedor {
            max-width: 1250px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .encabezado, .tarjeta {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .encabezado { margin-bottom: 20px; }
        .encabezado h1 { margin: 0 0 8px; font-size: 26px; }
        .encabezado p { margin: 0; color: #666; font-size: 14px; }

        .datos-compra {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .campo label, label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 14px;
            background: white;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #555;
        }

        .ayuda {
            display: block;
            color: #777;
            font-size: 12px;
            margin-top: 5px;
        }

        .titulo-detalle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .titulo-detalle h2 { margin: 0; font-size: 18px; }

        .btn-agregar {
            background: #198754;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-agregar:hover { background: #157347; }

        .tabla-contenedor { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th {
            background: #f0f1f3;
            padding: 12px;
            text-align: left;
            font-size: 13px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        .conversion {
            display: block;
            color: #0d6efd;
            font-size: 12px;
            font-weight: bold;
            margin-top: 5px;
        }

        .subtotal { font-weight: bold; white-space: nowrap; }

        .btn-eliminar {
            background: #dc3545;
            color: white;
            border: none;
            padding: 9px 12px;
            border-radius: 6px;
            cursor: pointer;
        }

        .total-contenedor {
            margin-top: 25px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 20px;
        }

        .total-label { font-size: 16px; font-weight: bold; }
        .total { font-size: 24px; font-weight: bold; }

        .pago-contenedor {
            margin-top: 25px;
            padding: 22px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .pago-contenedor h2 {
            margin: 0 0 18px;
            font-size: 18px;
        }

        .pago-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            align-items: end;
        }

        .resumen-pago {
            background: white;
            padding: 13px;
            border-radius: 7px;
            border: 1px solid #e5e5e5;
        }

        .resumen-pago strong {
            display: block;
            margin-top: 5px;
            font-size: 17px;
        }

        .acciones {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            padding: 12px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
        }

        .btn-cancelar { background: #6c757d; color: white; }
        .btn-guardar { background: #0d6efd; color: white; }
        .btn-guardar:hover { background: #0b5ed7; }

        .mensaje {
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 20px;
            background: #fff3cd;
            color: #664d03;
        }

        .sin-presentacion {
            color: #dc3545;
            font-size: 12px;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .contenedor { padding: 0 12px; }
            .encabezado, .tarjeta { padding: 17px; }
            .titulo-detalle { align-items: flex-start; gap: 10px; flex-direction: column; }
            .total-contenedor { flex-direction: column; align-items: flex-end; gap: 8px; }
            .acciones { gap: 10px; }
        }
    </style>
</head>

<body>

<div class="contenedor">

    <div class="encabezado">
        <h1>🛒 Registrar una compra</h1>
        <p>
            Registre los materiales adquiridos por el Taller,
            seleccione el proveedor y detalle el pago realizado.
        </p>
    </div>

    <div class="tarjeta">

        <?php if (session()->getFlashdata('error')): ?>
            <div class="mensaje">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('inventario/compras/guardar') ?>" method="post">
            <?= csrf_field() ?>

            <!-- DATOS DE LA COMPRA -->

            <div class="datos-compra">

                <div class="campo">
                    <label for="fecha_compra">Fecha de compra</label>
                    <input
                        type="date"
                        id="fecha_compra"
                        name="fecha_compra"
                        value="<?= esc(old('fecha_compra', date('Y-m-d'))) ?>"
                        required
                    >
                    <span class="ayuda">Fecha en que se realizó la compra.</span>
                </div>

                <div class="campo">
                    <label for="id_persona">Proveedor</label>

                    <select name="id_persona" id="id_persona" required>
                        <option value="">-- Seleccione un proveedor --</option>

                        <?php foreach ($proveedores as $proveedor): ?>

                            <?php
                                $esJuridica = $proveedor['tipo_persona'] === 'Juridica';

                                $nombreProveedor = $esJuridica
                                    ? $proveedor['razon_social']
                                    : trim(($proveedor['nombre'] ?? '') . ' ' . ($proveedor['apellido'] ?? ''));

                                $documento = $esJuridica
                                    ? ($proveedor['ruc'] ?? '')
                                    : ($proveedor['cedula'] ?? '');

                                $tipoDocumento = $esJuridica ? 'RUC' : 'C.I.';
                            ?>

                            <option
                                value="<?= $proveedor['id_persona'] ?>"
                                <?= old('id_persona') == $proveedor['id_persona'] ? 'selected' : '' ?>
                            >
                                <?= esc($nombreProveedor) ?>
                                — <?= esc($tipoDocumento . ': ' . $documento) ?>
                            </option>

                        <?php endforeach; ?>
                    </select>

                    <span class="ayuda">
                        Seleccione la persona o empresa que suministró los materiales.
                    </span>
                </div>

            </div>

            <!-- DETALLE -->

            <div class="titulo-detalle">
                <h2>📦 Materiales comprados</h2>

                <button type="button" class="btn-agregar" onclick="agregarFila()">
                    + Agregar material
                </button>
            </div>

            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 25%;">Material</th>
                            <th style="width: 25%;">Presentación</th>
                            <th style="width: 13%;">Cantidad</th>
                            <th style="width: 17%;">Precio de compra</th>
                            <th style="width: 15%;">Subtotal</th>
                            <th style="width: 5%;">Acción</th>
                        </tr>
                    </thead>

                    <tbody id="detalle-compra">

                        <tr class="fila-compra">

                            <td>
                                <select
                                    name="id_producto[]"
                                    onchange="actualizarPresentaciones(this)"
                                    required
                                >
                                    <option value="">-- Seleccione un material --</option>

                                    <?php foreach ($productos as $producto): ?>
                                        <option
                                            value="<?= $producto['id_producto'] ?>"
                                            data-unidad="<?= esc($producto['abreviatura'] ?? $producto['nombre_unidad']) ?>"
                                        >
                                            <?= esc($producto['nombre_producto']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <span class="ayuda unidad-texto">
                                    Seleccione el material que compró.
                                </span>
                            </td>

                            <td>
                                <select
                                    name="id_presentacion[]"
                                    onchange="actualizarInformacionPresentacion(this)"
                                    required
                                    disabled
                                >
                                    <option value="">-- Primero seleccione material --</option>
                                </select>

                                <span class="ayuda presentacion-ayuda">
                                    Seleccione cómo compró el material.
                                </span>
                            </td>

                            <td>
                                <input
                                    type="number"
                                    name="cantidad[]"
                                    min="0.01"
                                    step="0.01"
                                    placeholder="Ej.: 3"
                                    oninput="calcularFila(this)"
                                    required
                                    disabled
                                >

                                <span class="ayuda unidad-cantidad">Cantidad</span>
                                <span class="conversion">Entrada: 0</span>
                            </td>

                            <td>
                                <input
                                    type="number"
                                    name="precio[]"
                                    min="0"
                                    step="0.01"
                                    placeholder="Ej.: 15000"
                                    oninput="calcularFila(this)"
                                    required
                                    disabled
                                >

                                <span class="ayuda">
                                    Precio por cada presentación.
                                </span>
                            </td>

                            <td>
                                <span class="subtotal">Gs. 0</span>
                            </td>

                            <td>
                                <button
                                    type="button"
                                    class="btn-eliminar"
                                    onclick="eliminarFila(this)"
                                >
                                    🗑
                                </button>
                            </td>

                        </tr>

                    </tbody>
                </table>
            </div>

            <!-- TOTAL -->

            <div class="total-contenedor">
                <span class="total-label">Total de la compra:</span>
                <span class="total" id="total-compra">Gs. 0</span>
            </div>

            <!-- PAGO INICIAL -->

            <div class="pago-contenedor">

                <h2>💰 Pago de la compra</h2>

                <div class="pago-grid">

                    <div class="campo">
                        <label for="monto_pagado">Monto pagado inicialmente</label>

                        <input
                            type="number"
                            id="monto_pagado"
                            name="monto_pagado"
                            min="0"
                            step="0.01"
                            value="<?= esc(old('monto_pagado', '0')) ?>"
                            oninput="actualizarResumenPago()"
                            required
                        >

                        <span class="ayuda">
                            Ingrese cero si la compra queda totalmente a crédito.
                        </span>
                    </div>

                    <div class="resumen-pago">
                        <span class="ayuda">Monto pagado</span>
                        <strong id="resumen-pagado">Gs. 0</strong>
                    </div>

                    <div class="resumen-pago">
                        <span class="ayuda">Saldo pendiente</span>
                        <strong id="resumen-saldo">Gs. 0</strong>
                    </div>

                </div>

                <span class="ayuda" style="margin-top: 15px;">
                    El monto pagado no puede superar el total de la compra.
                    Los pagos posteriores se registrarán desde el detalle de la compra.
                </span>

            </div>

            <!-- BOTONES -->

            <div class="acciones">

                <a href="<?= base_url('inventario/compras') ?>" class="btn btn-cancelar">
                    ← Cancelar
                </a>

                <button type="submit" class="btn btn-guardar">
                    💾 Registrar compra
                </button>

            </div>

        </form>

    </div>

</div>

<script>

/*
|--------------------------------------------------------------------------
| PRESENTACIONES DISPONIBLES
|--------------------------------------------------------------------------
*/

const presentacionesPorProducto =
    <?= json_encode($presentacionesPorProducto ?? [], JSON_UNESCAPED_UNICODE) ?>;


/*
|--------------------------------------------------------------------------
| FORMATEAR GUARANÍES
|--------------------------------------------------------------------------
*/

function formatearGuaranies(valor)
{
    return 'Gs. ' + Number(valor).toLocaleString('es-PY');
}


/*
|--------------------------------------------------------------------------
| ACTUALIZAR PRESENTACIONES
|--------------------------------------------------------------------------
*/

function actualizarPresentaciones(selectProducto)
{
    const fila = selectProducto.closest('.fila-compra');

    const selectPresentacion = fila.querySelector('select[name="id_presentacion[]"]');
    const inputCantidad = fila.querySelector('input[name="cantidad[]"]');
    const inputPrecio = fila.querySelector('input[name="precio[]"]');

    const unidadTexto = fila.querySelector('.unidad-texto');
    const unidadCantidad = fila.querySelector('.unidad-cantidad');
    const presentacionAyuda = fila.querySelector('.presentacion-ayuda');
    const conversion = fila.querySelector('.conversion');

    selectPresentacion.innerHTML = '';
    inputCantidad.value = '';
    inputPrecio.value = '';

    inputCantidad.disabled = true;
    inputPrecio.disabled = true;
    selectPresentacion.disabled = true;

    fila.querySelector('.subtotal').textContent = 'Gs. 0';
    conversion.textContent = 'Entrada: 0';

    calcularTotal();

    if (!selectProducto.value) {
        selectPresentacion.innerHTML =
            '<option value="">-- Primero seleccione material --</option>';

        unidadTexto.textContent = 'Seleccione el material que compró.';
        unidadCantidad.textContent = 'Cantidad';
        return;
    }

    const opcion = selectProducto.options[selectProducto.selectedIndex];
    const unidad = opcion.dataset.unidad || 'unidad';

    unidadTexto.textContent = 'Unidad de control: ' + unidad;
    unidadCantidad.textContent = 'Cantidad de presentaciones';

    const idProducto = selectProducto.value;
    const presentaciones = presentacionesPorProducto[idProducto] || [];

    if (presentaciones.length === 0) {
        selectPresentacion.innerHTML =
            '<option value="">-- Este material no tiene presentaciones --</option>';

        presentacionAyuda.innerHTML =
            '<span class="sin-presentacion">Este material no tiene presentaciones registradas.</span>';

        return;
    }

    selectPresentacion.innerHTML =
        '<option value="">-- Seleccione una presentación --</option>';

    presentaciones.forEach(function(presentacion) {

        const option = document.createElement('option');

        option.value = presentacion.id_presentacion;

        option.textContent =
            presentacion.nombre_presentacion +
            ' — contiene ' +
            presentacion.factor_conversion +
            ' ' +
            unidad;

        option.dataset.factor = presentacion.factor_conversion;

        selectPresentacion.appendChild(option);
    });

    selectPresentacion.disabled = false;

    presentacionAyuda.textContent =
        'Seleccione la presentación que compró.';
}


/*
|--------------------------------------------------------------------------
| INFORMACIÓN DE LA PRESENTACIÓN
|--------------------------------------------------------------------------
*/

function actualizarInformacionPresentacion(selectPresentacion)
{
    const fila = selectPresentacion.closest('.fila-compra');

    const inputCantidad = fila.querySelector('input[name="cantidad[]"]');
    const inputPrecio = fila.querySelector('input[name="precio[]"]');

    if (!selectPresentacion.value) {
        inputCantidad.value = '';
        inputPrecio.value = '';

        inputCantidad.disabled = true;
        inputPrecio.disabled = true;

        fila.querySelector('.conversion').textContent = 'Entrada: 0';

        fila.querySelector('.subtotal').textContent = 'Gs. 0';

        calcularTotal();
        return;
    }

    const opcion = selectPresentacion.options[selectPresentacion.selectedIndex];
    const factor = parseFloat(opcion.dataset.factor) || 0;

    inputCantidad.disabled = false;
    inputPrecio.disabled = false;

    inputCantidad.focus();

    actualizarConversion(fila, factor);
}


/*
|--------------------------------------------------------------------------
| CALCULAR FILA
|--------------------------------------------------------------------------
*/

function calcularFila(elemento)
{
    const fila = elemento.closest('.fila-compra');

    const cantidad = parseFloat(
        fila.querySelector('input[name="cantidad[]"]').value
    ) || 0;

    const precio = parseFloat(
        fila.querySelector('input[name="precio[]"]').value
    ) || 0;

    const subtotal = cantidad * precio;

    fila.querySelector('.subtotal').textContent =
        formatearGuaranies(subtotal);

    const selectPresentacion =
        fila.querySelector('select[name="id_presentacion[]"]');

    if (selectPresentacion.value) {
        const opcion = selectPresentacion.options[
            selectPresentacion.selectedIndex
        ];

        const factor = parseFloat(opcion.dataset.factor) || 0;

        actualizarConversion(fila, factor);
    }

    calcularTotal();
}


/*
|--------------------------------------------------------------------------
| ACTUALIZAR CONVERSIÓN
|--------------------------------------------------------------------------
*/

function actualizarConversion(fila, factor)
{
    const cantidad = parseFloat(
        fila.querySelector('input[name="cantidad[]"]').value
    ) || 0;

    const entrada = cantidad * factor;

    const selectProducto =
        fila.querySelector('select[name="id_producto[]"]');

    let unidad = 'unidad';

    if (selectProducto.value) {
        const opcion = selectProducto.options[selectProducto.selectedIndex];
        unidad = opcion.dataset.unidad || 'unidad';
    }

    fila.querySelector('.conversion').textContent =
        'Entrada al inventario: ' +
        Number(entrada).toLocaleString('es-PY') +
        ' ' +
        unidad;
}


/*
|--------------------------------------------------------------------------
| CALCULAR TOTAL
|--------------------------------------------------------------------------
*/

function calcularTotal()
{
    let total = 0;

    document.querySelectorAll('.fila-compra').forEach(function(fila) {

        const cantidad = parseFloat(
            fila.querySelector('input[name="cantidad[]"]').value
        ) || 0;

        const precio = parseFloat(
            fila.querySelector('input[name="precio[]"]').value
        ) || 0;

        total += cantidad * precio;
    });

    document.getElementById('total-compra').textContent =
        formatearGuaranies(total);

    actualizarResumenPago();
}


/*
|--------------------------------------------------------------------------
| ACTUALIZAR RESUMEN DEL PAGO
|--------------------------------------------------------------------------
*/

function actualizarResumenPago()
{
    let total = 0;

    document.querySelectorAll('.fila-compra').forEach(function(fila) {

        const cantidad = parseFloat(
            fila.querySelector('input[name="cantidad[]"]').value
        ) || 0;

        const precio = parseFloat(
            fila.querySelector('input[name="precio[]"]').value
        ) || 0;

        total += cantidad * precio;
    });

    const inputPago = document.getElementById('monto_pagado');

    let pagado = parseFloat(inputPago.value) || 0;

    document.getElementById('resumen-pagado').textContent =
        formatearGuaranies(pagado);

    document.getElementById('resumen-saldo').textContent =
        formatearGuaranies(Math.max(0, total - pagado));

    inputPago.max = total;

    if (pagado > total) {
        inputPago.setCustomValidity(
            'El monto pagado no puede superar el total de la compra.'
        );
    } else {
        inputPago.setCustomValidity('');
    }
}


/*
|--------------------------------------------------------------------------
| AGREGAR FILA
|--------------------------------------------------------------------------
*/

function agregarFila()
{
    const tabla = document.getElementById('detalle-compra');

    const filaOriginal = tabla.querySelector('.fila-compra');
    const nuevaFila = filaOriginal.cloneNode(true);

    nuevaFila.querySelectorAll('input').forEach(function(input) {
        input.value = '';
        input.disabled = true;
    });

    const selectProducto =
        nuevaFila.querySelector('select[name="id_producto[]"]');

    selectProducto.selectedIndex = 0;

    const selectPresentacion =
        nuevaFila.querySelector('select[name="id_presentacion[]"]');

    selectPresentacion.innerHTML =
        '<option value="">-- Primero seleccione material --</option>';

    selectPresentacion.selectedIndex = 0;
    selectPresentacion.disabled = true;

    nuevaFila.querySelector('.subtotal').textContent = 'Gs. 0';
    nuevaFila.querySelector('.unidad-texto').textContent =
        'Seleccione el material que compró.';

    nuevaFila.querySelector('.unidad-cantidad').textContent = 'Cantidad';

    nuevaFila.querySelector('.presentacion-ayuda').textContent =
        'Seleccione cómo compró el material.';

    nuevaFila.querySelector('.conversion').textContent = 'Entrada: 0';

    tabla.appendChild(nuevaFila);

    calcularTotal();
}


/*
|--------------------------------------------------------------------------
| ELIMINAR FILA
|--------------------------------------------------------------------------
*/

function eliminarFila(boton)
{
    const filas = document.querySelectorAll('.fila-compra');

    if (filas.length <= 1) {
        alert('Debe existir al menos un material en la compra.');
        return;
    }

    boton.closest('.fila-compra').remove();

    calcularTotal();
}


// Inicializar resumen al cargar el formulario.
actualizarResumenPago();

</script>

</body>
</html>
