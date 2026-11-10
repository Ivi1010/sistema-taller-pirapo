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
            background: #f5f7fa;
            color: #1f2937;
        }

        .contenedor {
            max-width: 1100px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        h1 { margin: 0 0 8px; font-size: 28px; }

        .descripcion {
            margin: 0;
            color: #6b7280;
            font-size: 15px;
        }

        .boton {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            border: none;
        }

        .boton-volver {
            background: #e5e7eb;
            color: #374151;
        }

        .boton-pagar {
            background: #2563eb;
            color: white;
        }

        .tarjeta {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.06);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .seccion-titulo {
            padding: 17px 22px;
            margin: 0;
            font-size: 17px;
            border-bottom: 1px solid #e5e7eb;
            background: #f8fafc;
        }

        .informacion {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            padding: 22px;
        }

        .dato {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
        }

        .dato-label {
            display: block;
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .dato-valor {
            font-size: 16px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .resumen-pagos {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            padding: 22px;
        }

        .monto {
            background: #f8fafc;
            padding: 18px;
            border-radius: 8px;
        }

        .monto span {
            display: block;
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .monto strong {
            font-size: 20px;
        }

        .monto-total strong { color: #166534; }
        .monto-pagado strong { color: #166534; }
        .monto-saldo strong { color: #b91c1c; }

        .estado {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .estado-pagada {
            background: #dcfce7;
            color: #166534;
        }

        .estado-parcial {
            background: #fef3c7;
            color: #92400e;
        }

        .estado-pendiente {
            background: #fee2e2;
            color: #991b1b;
        }

        .tabla-contenedor { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead { background: #f8fafc; }

        th {
            padding: 14px 15px;
            text-align: left;
            font-size: 13px;
            color: #475569;
            border-bottom: 1px solid #e5e7eb;
        }

        td {
            padding: 14px 15px;
            border-bottom: 1px solid #eef0f3;
            font-size: 14px;
        }

        .cantidad { font-weight: bold; }
        .precio, .subtotal { text-align: right; }

        .total {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 20px;
            padding: 20px;
            background: #f8fafc;
        }

        .total-label { font-size: 16px; font-weight: bold; }
        .total-valor { font-size: 22px; font-weight: bold; color: #166534; }

        .mensaje-vacio {
            text-align: center;
            padding: 30px;
            color: #6b7280;
        }

        .mensaje {
            margin-bottom: 20px;
            padding: 13px 16px;
            border-radius: 8px;
            font-size: 14px;
        }

        .mensaje-exito {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .mensaje-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .acciones {
            display: flex;
            justify-content: flex-end;
            padding: 0 22px 22px;
        }

        @media (max-width: 700px) {
            .encabezado {
                flex-direction: column;
                align-items: flex-start;
            }

            .informacion,
            .resumen-pagos {
                grid-template-columns: 1fr;
            }

            th, td { white-space: nowrap; }
        }
    </style>
</head>

<body>
<div class="contenedor">

    <div class="encabezado">
        <div>
            <h1>🧾 Detalle de compra #<?= esc($compra['id_compra']) ?></h1>
            <p class="descripcion">Información de la compra, proveedor y pagos realizados.</p>
        </div>

        <a href="<?= base_url('inventario/compras') ?>"
           class="boton boton-volver">
            ← Volver a compras
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="mensaje mensaje-exito">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="mensaje mensaje-error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php
        $totalCompra = (float) $compra['total'];
        $pagado = (float) ($totalPagado ?? 0);
        $saldo = (float) ($saldoPendiente ?? max(0, $totalCompra - $pagado));

        if ($saldo <= 0) {
            $estado = 'Pagada';
            $claseEstado = 'estado-pagada';
        } elseif ($pagado > 0) {
            $estado = 'Parcial';
            $claseEstado = 'estado-parcial';
        } else {
            $estado = 'Pendiente';
            $claseEstado = 'estado-pendiente';
        }

        $nombreProveedor = trim($compra['proveedor'] ?? '');
        if ($nombreProveedor === '') {
            $nombreProveedor = 'Sin proveedor asignado';
        }
    ?>

    <!-- DATOS DEL PROVEEDOR Y COMPRA -->
    <div class="tarjeta">
        <h2 class="seccion-titulo">Información de la compra y del proveedor</h2>

        <div class="informacion">
            <div class="dato">
                <span class="dato-label">Número de compra</span>
                <span class="dato-valor">#<?= esc($compra['id_compra']) ?></span>
            </div>

            <div class="dato">
                <span class="dato-label">Fecha de compra</span>
                <span class="dato-valor">
                    <?= !empty($compra['fecha_compra'])
                        ? date('d/m/Y', strtotime($compra['fecha_compra']))
                        : '-' ?>
                </span>
            </div>

            <div class="dato">
                <span class="dato-label">Proveedor</span>
                <span class="dato-valor"><?= esc($nombreProveedor) ?></span>
            </div>

            <div class="dato">
                <span class="dato-label">
                    <?= ($compra['tipo_persona'] ?? '') === 'Juridica' ? 'RUC' : 'Cédula' ?>
                </span>
                <span class="dato-valor">
                    <?= esc(
                        ($compra['tipo_persona'] ?? '') === 'Juridica'
                            ? ($compra['ruc'] ?? '-')
                            : ($compra['cedula'] ?? '-')
                    ) ?>
                </span>
            </div>

            <div class="dato">
                <span class="dato-label">Teléfono</span>
                <span class="dato-valor"><?= esc($compra['telefono'] ?? '-') ?></span>
            </div>

            <div class="dato">
                <span class="dato-label">Dirección</span>
                <span class="dato-valor"><?= esc($compra['direccion'] ?? '-') ?></span>
            </div>
        </div>
    </div>

    <!-- ESTADO DE LA CUENTA -->
    <div class="tarjeta">
        <h2 class="seccion-titulo">Estado de pago de la compra</h2>

        <div class="resumen-pagos">
            <div class="monto monto-total">
                <span>Total de la compra</span>
                <strong>Gs. <?= number_format($totalCompra, 0, ',', '.') ?></strong>
            </div>

            <div class="monto monto-pagado">
                <span>Total pagado</span>
                <strong>Gs. <?= number_format($pagado, 0, ',', '.') ?></strong>
            </div>

            <div class="monto monto-saldo">
                <span>Saldo pendiente</span>
                <strong>Gs. <?= number_format($saldo, 0, ',', '.') ?></strong>
            </div>
        </div>

        <div style="padding: 0 22px 20px;">
            <strong>Estado: </strong>
            <span class="estado <?= $claseEstado ?>">
                <?= esc($estado) ?>
            </span>
        </div>

        <?php if ($saldo > 0): ?>
            <div class="acciones">
                <a
                    href="<?= base_url('inventario/compras/pagar/' . $compra['id_compra']) ?>"
                    class="boton boton-pagar">
                    + Registrar pago al proveedor
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- MATERIALES COMPRADOS -->
    <div class="tarjeta">
        <h2 class="seccion-titulo">Materiales incluidos en la compra</h2>

        <?php if (!empty($detalles)): ?>
            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>Material</th>
                            <th>Cantidad</th>
                            <th>Unidad</th>
                            <th class="precio">Precio por unidad</th>
                            <th class="precio">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($detalles as $detalle): ?>
                        <tr>
                            <td><strong><?= esc($detalle['nombre_producto']) ?></strong></td>
                            <td class="cantidad"><?= esc($detalle['cantidad']) ?></td>
                            <td>
                                <?= esc(
                                    $detalle['nombre_presentacion']
                                    ?? $detalle['abreviatura']
                                    ?? $detalle['nombre_unidad']
                                    ?? ''
                                ) ?>
                            </td>
                            <td class="precio">
                                Gs. <?= number_format((float) $detalle['precio'], 0, ',', '.') ?>
                            </td>
                            <td class="subtotal">
                                Gs. <?= number_format(
                                    (float) $detalle['cantidad'] * (float) $detalle['precio'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="total">
                <span class="total-label">Total de la compra:</span>
                <span class="total-valor">
                    Gs. <?= number_format($totalCompra, 0, ',', '.') ?>
                </span>
            </div>
        <?php else: ?>
            <div class="mensaje-vacio">
                No hay materiales registrados en esta compra.
            </div>
        <?php endif; ?>
    </div>

    <!-- HISTORIAL DE PAGOS -->
    <div class="tarjeta">
        <h2 class="seccion-titulo">Historial de pagos al proveedor</h2>

        <?php if (!empty($pagos)): ?>
            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>N.º de pago</th>
                            <th>Fecha de pago</th>
                            <th class="precio">Monto abonado</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($pagos as $pago): ?>
                        <tr>
                            <td>#<?= esc($pago['id_pago_compra']) ?></td>
                            <td>
                                <?= !empty($pago['fecha_pago'])
                                    ? date('d/m/Y', strtotime($pago['fecha_pago']))
                                    : '-' ?>
                            </td>
                            <td class="precio" style="font-weight: bold; color: #166534;">
                                Gs. <?= number_format((float) $pago['monto_pagado'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="mensaje-vacio">
                Todavía no se registraron pagos para esta compra.
            </div>
        <?php endif; ?>
    </div>

</div>
</body>
</html>
