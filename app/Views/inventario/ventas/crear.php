
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= esc($titulo) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .contenedor {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 28px;
            border-radius: 12px;
        }

        h2 { margin-top: 0; }

        label {
            display: block;
            margin: 12px 0 6px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .fila {
            display: grid;
            grid-template-columns: 2fr 2fr 1fr 1fr auto;
            gap: 12px;
            align-items: end;
            margin-bottom: 15px;
        }

        .boton {
            display: inline-block;
            padding: 11px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            margin-top: 15px;
        }

        .principal { background: #2563eb; color: white; }
        .secundario { background: #e5e7eb; color: #333; }
        .eliminar { background: #fee2e2; color: #991b1b; }

        .total {
            text-align: right;
            font-size: 22px;
            font-weight: bold;
            margin-top: 25px;
        }

        .mensaje {
            padding: 12px;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        @media (max-width: 750px) {
            .fila { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="contenedor">

    <h2>Registrar venta</h2>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="mensaje">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('inventario/ventas/guardar') ?>" method="post" id="formVenta">
        <?= csrf_field() ?>

        <label>Cliente</label>
        <select name="id_persona" required>
            <option value="">Seleccionar cliente</option>
            <?php foreach ($personas as $persona): ?>
                <option value="<?= esc($persona['id_persona']) ?>">
                    <?= esc($persona['nombre'] . ' ' . $persona['apellido'] . ' - ' . $persona['cedula']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Fecha de venta</label>
        <input type="date" name="fecha_venta"
               value="<?= date('Y-m-d') ?>" required>

        <label>Estado del pago</label>
        <select name="estado_pago" required>
            <option value="Pagado">Pagado</option>
            <option value="Pendiente">Pendiente (a crédito)</option>
        </select>

        <hr style="margin:25px 0;">

        <h3>Productos vendidos</h3>

        <div id="productos"></div>

        <button type="button" class="boton secundario" onclick="agregarProducto()">
            + Agregar producto
        </button>

        <div class="total">
            Total: G. <span id="total">0</span>
        </div>

        <button type="submit" class="boton principal">
            Guardar venta
        </button>

        <a href="<?= base_url('inventario/ventas') ?>" class="boton secundario">
            Cancelar
        </a>
    </form>
</div>

<script>
const productos = <?= json_encode($productos, JSON_UNESCAPED_UNICODE) ?>;
const presentaciones = <?= json_encode($presentaciones, JSON_UNESCAPED_UNICODE) ?>;
const stock = <?= json_encode($stock) ?>;

function agregarProducto() {
    const contenedor = document.getElementById('productos');
    const fila = document.createElement('div');
    fila.className = 'fila';

    fila.innerHTML = `
        <div>
            <label>Producto</label>
            <select name="id_producto[]" class="producto" required>
                <option value="">Seleccionar</option>
                ${productos.map(p => `
                    <option value="${p.id_producto}">
                        ${p.nombre_producto}
                    </option>
                `).join('')}
            </select>
        </div>

        <div>
            <label>Presentación</label>
            <select name="id_presentacion[]" class="presentacion" required>
                <option value="">Seleccionar</option>
            </select>
        </div>

        <div>
            <label>Cantidad</label>
            <input type="number" name="cantidad[]" class="cantidad"
                   min="0.01" step="0.01" required>
        </div>

        <div>
            <label>Precio unitario</label>
            <input type="text" class="precio" readonly>
        </div>

        <div>
            <button type="button" class="boton eliminar"
                    onclick="this.closest('.fila').remove(); calcularTotal();">
                Quitar
            </button>
        </div>
    `;

    contenedor.appendChild(fila);

    const selectProducto = fila.querySelector('.producto');
    const selectPresentacion = fila.querySelector('.presentacion');
    const cantidad = fila.querySelector('.cantidad');

    selectProducto.addEventListener('change', function() {
        const id = this.value;

        selectPresentacion.innerHTML = '<option value="">Seleccionar</option>';

        presentaciones
            .filter(p => String(p.id_producto) === String(id))
            .forEach(p => {
                const opcion = document.createElement('option');
                opcion.value = p.id_presentacion;
                opcion.textContent =
                    p.nombre_presentacion +
                    ' - G. ' + Number(p.precio_venta).toLocaleString('es-PY');

                opcion.dataset.precio = p.precio_venta;
                opcion.dataset.factor = p.factor_conversion;

                selectPresentacion.appendChild(opcion);
            });

        fila.querySelector('.precio').value = '';
        calcularTotal();
    });

    selectPresentacion.addEventListener('change', function() {
        const opcion = this.selectedOptions[0];

        fila.querySelector('.precio').value = opcion && opcion.dataset.precio
            ? Number(opcion.dataset.precio).toLocaleString('es-PY')
            : '';

        calcularTotal();
    });

    cantidad.addEventListener('input', calcularTotal);
}

function calcularTotal() {
    let total = 0;

    document.querySelectorAll('.fila').forEach(fila => {
        const cantidad = Number(fila.querySelector('.cantidad').value) || 0;
        const opcion = fila.querySelector('.presentacion').selectedOptions[0];
        const precio = opcion ? Number(opcion.dataset.precio) || 0 : 0;

        total += cantidad * precio;
    });

    document.getElementById('total').textContent =
        total.toLocaleString('es-PY', {maximumFractionDigits: 2});
}

agregarProducto();
</script>

</body>
</html>
