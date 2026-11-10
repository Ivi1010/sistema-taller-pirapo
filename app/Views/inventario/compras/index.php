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
            max-width: 1250px;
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

        .titulo h1 {
            margin: 0 0 8px;
            font-size: 28px;
        }

        .titulo p {
            margin: 0;
            color: #6b7280;
            font-size: 15px;
        }

        .boton {
            display: inline-block;
            padding: 10px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
            border: none;
            white-space: nowrap;
        }

        .boton-principal {
            background: #2563eb;
            color: white;
            font-size: 14px;
            padding: 11px 18px;
        }

        .boton-principal:hover { background: #1d4ed8; }

        .boton-ver {
            background: #eef2ff;
            color: #3730a3;
        }

        .boton-pagar {
            background: #dcfce7;
            color: #166534;
            margin-top: 6px;
        }

        .tarjeta {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.06);
            overflow: hidden;
        }

        .tabla-contenedor { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        thead { background: #f8fafc; }

        th {
            padding: 14px;
            text-align: left;
            font-size: 12px;
            color: #475569;
            border-bottom: 1px solid #e5e7eb;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #eef0f3;
            font-size: 13px;
        }

        tbody tr:hover { background: #f9fafb; }

        .numero { font-weight: bold; color: #374151; }
        .fecha { color: #4b5563; }
        .total { font-weight: bold; color: #166534; }
        .pagado { color: #166534; font-weight: bold; }
        .saldo { color: #b91c1c; font-weight: bold; }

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

        .acciones {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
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

        .vacio {
            text-align: center;
            padding: 55px 20px;
        }

        .vacio-icono {
            font-size: 45px;
            margin-bottom: 12px;
        }

        .vacio h2 {
            margin: 0 0 8px;
            font-size: 20px;
        }

        .vacio p {
            color: #6b7280;
            margin-bottom: 22px;
        }

        .resumen {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
        }

        @media (max-width: 700px) {
            .encabezado {
                flex-direction: column;
                align-items: flex-start;
            }

            .boton-principal {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>
    
<div class="contenedor">

    <div class="encabezado">
        <div class="titulo">
            <h1>🛒 Compras</h1>
            <p>Consulte las compras realizadas y los pagos pendientes a proveedores.</p>
        </div>

        <a href="<?= base_url('inventario/compras/crear') ?>"
           class="boton boton-principal">
            + Registrar compra
        </a>
            <a href="<?= base_url('inventario') ?>">Volver</a>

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

    <div class="tarjeta">

        <?php if (!empty($compras)): ?>

            <div class="resumen">
                <strong>📋 Compras registradas</strong>
                <span>
                    <?= count($compras) ?>
                    <?= count($compras) == 1 ? 'compra' : 'compras' ?>
                </span>
            </div>

            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>N.º de compra</th>
                            <th>Fecha</th>
                            <th>Proveedor</th>
                            <th>Total</th>
                            <th>Pagado</th>
                            <th>Saldo pendiente</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($compras as $compra): ?>
                        <?php
                            $estado = $compra['estado_pago'] ?? 'Pendiente';
                            $claseEstado = 'estado-pendiente';

                            if ($estado === 'Pagada') {
                                $claseEstado = 'estado-pagada';
                            } elseif ($estado === 'Parcial') {
                                $claseEstado = 'estado-parcial';
                            }

                            $proveedor = trim($compra['proveedor'] ?? '');
                            if ($proveedor === '') {
                                $proveedor = 'Sin proveedor asignado';
                            }
                        ?>

                        <tr>
                            <td class="numero">
                                Compra #<?= esc($compra['id_compra']) ?>
                            </td>

                            <td class="fecha">
                                <?= !empty($compra['fecha_compra'])
                                    ? date('d/m/Y', strtotime($compra['fecha_compra']))
                                    : '-' ?>
                            </td>

                            <td><?= esc($proveedor) ?></td>

                            <td class="total">
                                Gs. <?= number_format((float) $compra['total'], 0, ',', '.') ?>
                            </td>

                            <td class="pagado">
                                Gs. <?= number_format((float) ($compra['monto_pagado'] ?? 0), 0, ',', '.') ?>
                            </td>

                            <td class="saldo">
                                Gs. <?= number_format((float) ($compra['saldo_pendiente'] ?? 0), 0, ',', '.') ?>
                            </td>

                            <td>
                                <span class="estado <?= $claseEstado ?>">
                                    <?= esc($estado) ?>
                                </span>
                            </td>

                            <td>
                                <div class="acciones">
                                    <a
                                        href="<?= base_url('inventario/compras/ver/' . $compra['id_compra']) ?>"
                                        class="boton boton-ver">
                                        👁 Ver detalle
                                    </a>

                                    <?php if ((float) ($compra['saldo_pendiente'] ?? 0) > 0): ?>
                                        <a
                                            href="<?= base_url('inventario/compras/pagar/' . $compra['id_compra']) ?>"
                                            class="boton boton-pagar">
                                            + Registrar pago
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php else: ?>

            <div class="vacio">
                <div class="vacio-icono">🛒</div>
                <h2>Todavía no hay compras registradas</h2>
                <p>Cuando registre una compra, aparecerá aquí.</p>

                <a href="<?= base_url('inventario/compras/crear') ?>"
                   class="boton boton-principal">
                    + Registrar primera compra
                </a>
            </div>

        <?php endif; ?>
    </div>
</div>
</body>
</html>
