
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestión de gastos</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="pagina-gastos">
    <?= view('layouts/_barra_superior') ?>
    <?= view('layouts/_menu') ?>

    <div class="contenedor-gastos">

        <!-- ENCABEZADO -->
        <div class="encabezado-gastos">

            <div class="titulo-gastos">

                <div class="icono-encabezado-gastos">
                    <i class="bi bi-wallet2"></i>
                </div>

                <div>
                    <span class="etiqueta-gastos">GESTIÓN FINANCIERA</span>
                    <h2>Gestión de gastos</h2>
                    <p>Control de los gastos realizados con los aportes recibidos de la Municipalidad.</p>
                </div>

            </div>

            <div class="acciones-encabezado-gastos">

                <a href="<?= base_url('inicio') ?>" class="boton-cancelar-aporte">
                    <i class="bi bi-arrow-left"></i>
                    Volver al inicio
                </a>

                <a href="<?= base_url('finanzas/gastos/crear') ?>" class="boton-registrar-gasto">
                    <i class="bi bi-plus-circle"></i>
                    Registrar gasto
                </a>

            </div>

        </div>


        <!-- MENSAJE -->
        <?php if (session()->getFlashdata('mensaje')): ?>

            <div class="mensaje-exito-gastos">
                <i class="bi bi-check-circle"></i>
                <?= esc(session()->getFlashdata('mensaje')) ?>
            </div>

        <?php endif; ?>


        <!-- RESUMEN FINANCIERO -->
        <div class="encabezado-seccion-gastos">
            <div>
                <span class="etiqueta-gastos">RESUMEN GENERAL</span>
                <h3>Estado de los recursos municipales</h3>
                <p>Resumen de los aportes recibidos y los gastos registrados.</p>
            </div>

            <i class="bi bi-bar-chart-line"></i>
        </div>


        <div class="resumen-gastos">

            <div class="tarjeta-gasto tarjeta-aportes-gastos">

                <div class="icono-tarjeta-gastos">
                    <i class="bi bi-bank"></i>
                </div>

                <div>
                    <span class="etiqueta-tarjeta-gastos">RECURSOS RECIBIDOS</span>
                    <h3>Total de aportes recibidos</h3>

                    <p>
                        G. <?= number_format((float) $totalAportes, 0, ',', '.') ?>
                    </p>
                </div>

            </div>


            <div class="tarjeta-gasto tarjeta-total-gastado">

                <div class="icono-tarjeta-gastos">
                    <i class="bi bi-cart-check"></i>
                </div>

                <div>
                    <span class="etiqueta-tarjeta-gastos">EGRESOS REGISTRADOS</span>
                    <h3>Total gastado</h3>

                    <p>
                        G. <?= number_format((float) $totalGastos, 0, ',', '.') ?>
                    </p>
                </div>

            </div>


            <div class="tarjeta-gasto tarjeta-saldo-gastos">

                <div class="icono-tarjeta-gastos">
                    <i class="bi bi-piggy-bank"></i>
                </div>

                <div>
                    <span class="etiqueta-tarjeta-gastos">RECURSOS DISPONIBLES</span>
                    <h3>Saldo disponible</h3>

                    <p>
                        G. <?= number_format((float) $saldoTotal, 0, ',', '.') ?>
                    </p>
                </div>

            </div>


            <div class="tarjeta-gasto tarjeta-cantidad-gastos">

                <div class="icono-tarjeta-gastos">
                    <i class="bi bi-receipt"></i>
                </div>

                <div>
                    <span class="etiqueta-tarjeta-gastos">REGISTROS</span>
                    <h3>Cantidad de gastos</h3>

                    <p>
                        <?= esc((string) $cantidadGastos) ?>
                    </p>
                </div>

            </div>

        </div>


        <!-- CONTROL DE APORTES -->
        <section class="seccion-tabla-gastos">

            <div class="encabezado-tabla-gastos">

                <div>
                    <span class="etiqueta-gastos">SEGUIMIENTO DE RECURSOS</span>
                    <h3>Control de aportes municipales</h3>
                    <p>Detalle del monto recibido, utilizado y disponible por cada aporte.</p>
                </div>

                <div class="icono-seccion-gastos">
                    <i class="bi bi-building"></i>
                </div>

            </div>


            <div class="tabla-gastos-contenedor">

                <table class="tabla-gastos">

                    <thead>
                        <tr>
                            <th>N.º de aporte</th>
                            <th>Fecha de recepción</th>
                            <th>Monto recibido</th>
                            <th>Total gastado</th>
                            <th>Saldo disponible</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($aportes)): ?>

                            <?php foreach ($aportes as $aporte): ?>

                                <tr>

                                    <td>
                                        <span class="numero-aporte-gasto">
                                            #<?= esc($aporte['id_aporte']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="fecha-gasto">
                                            <i class="bi bi-calendar3"></i>
                                            <?= date('d/m/Y', strtotime($aporte['fecha_aporte'])) ?>
                                        </span>
                                    </td>

                                    <td>
                                        G. <?= number_format((float) $aporte['monto'], 0, ',', '.') ?>
                                    </td>

                                    <td class="gastado">
                                        G. <?= number_format((float) $aporte['total_gastado'], 0, ',', '.') ?>
                                    </td>

                                    <td class="saldo">
                                        G. <?= number_format((float) $aporte['saldo_disponible'], 0, ',', '.') ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="sin-datos-gastos">

                                    <div class="contenido-vacio-gastos">
                                        <i class="bi bi-inbox"></i>
                                        <strong>No hay aportes municipales registrados.</strong>
                                        <span>Los aportes recibidos aparecerán en este apartado.</span>
                                    </div>

                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- HISTORIAL DE GASTOS -->
        <section class="seccion-tabla-gastos historial-gastos">

            <div class="encabezado-tabla-gastos">

                <div>
                    <span class="etiqueta-gastos">MOVIMIENTOS REGISTRADOS</span>
                    <h3>Historial de gastos</h3>
                    <p>Consulta de los gastos realizados con los aportes municipales.</p>
                </div>

                <div class="icono-seccion-gastos">
                    <i class="bi bi-journal-text"></i>
                </div>

            </div>


            <div class="tabla-gastos-contenedor">

                <table class="tabla-gastos">

                    <thead>
                        <tr>
                            <th>N.º de gasto</th>
                            <th>N.º de aporte</th>
                            <th>Fecha del gasto</th>
                            <th>Descripción</th>
                            <th>Monto</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($gastos)): ?>

                            <?php foreach ($gastos as $gasto): ?>

                                <tr>

                                    <td>
                                        <span class="numero-gasto">
                                            #<?= esc($gasto['id_gasto']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="numero-aporte-gasto">
                                            #<?= esc($gasto['id_aporte']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="fecha-gasto">
                                            <i class="bi bi-calendar3"></i>
                                            <?= date('d/m/Y', strtotime($gasto['fecha_gasto'])) ?>
                                        </span>
                                    </td>

                                    <td class="descripcion-gasto">
                                        <?= esc($gasto['descripcion'] ?? 'Sin descripción') ?>
                                    </td>

                                    <td class="monto-gasto">
                                        G. <?= number_format((float) $gasto['monto'], 0, ',', '.') ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="sin-datos-gastos">

                                    <div class="contenido-vacio-gastos">
                                        <i class="bi bi-receipt"></i>
                                        <strong>No hay gastos registrados.</strong>
                                        <span>Los gastos que registres aparecerán en este historial.</span>
                                    </div>

                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- NOTA -->
        <div class="nota-gastos">
            <i class="bi bi-info-circle"></i>
            <span>Este apartado permite consultar los recursos municipales recibidos, los gastos realizados y los saldos disponibles.</span>
        </div>

    </div>

</body>
</html>
