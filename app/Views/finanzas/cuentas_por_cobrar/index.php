
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cuentas por cobrar</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="pagina-cuentas">
    <?= view('layouts/_barra_superior') ?>
    <?= view('layouts/_menu') ?>

    <div class="contenedor-cuentas">

        <!-- ENCABEZADO -->
        <div class="encabezado-cuentas">

            <div class="titulo-cuentas">
                <div class="icono-encabezado-cuentas">
                    <i class="bi bi-wallet2"></i>
                </div>

                <div>
                    <span class="etiqueta-cuentas">GESTIÓN FINANCIERA</span>
                    <h2>Cuentas por cobrar</h2>
                    <p>Consulta y control de las ventas pendientes de pago.</p>
                </div>
            </div>

            <a href="<?= base_url('inicio') ?>" class="boton-cancelar-aporte">
                <i class="bi bi-arrow-left"></i>
                Volver al inicio
            </a>

        </div>


        <!-- RESUMEN -->
        <div class="resumen-cuentas">

            <div class="tarjeta-cuenta tarjeta-pendiente-total">

                <div class="icono-tarjeta-cuenta">
                    <i class="bi bi-cash-stack"></i>
                </div>

                <div class="contenido-tarjeta-cuenta">
                    <span class="etiqueta-tarjeta-cuenta">SALDO PENDIENTE</span>
                    <h3>Total pendiente de cobro</h3>

                    <p>
                        G. <?= number_format($totalPendiente, 0, ',', '.') ?>
                    </p>
                </div>

            </div>


            <div class="tarjeta-cuenta tarjeta-cantidad">

                <div class="icono-tarjeta-cuenta">
                    <i class="bi bi-receipt"></i>
                </div>

                <div class="contenido-tarjeta-cuenta">
                    <span class="etiqueta-tarjeta-cuenta">REGISTROS ACTIVOS</span>
                    <h3>Cuentas con saldo pendiente</h3>

                    <p>
                        <?= esc((string) $cantidadPendientes) ?>
                    </p>
                </div>

            </div>

        </div>


        <!-- LISTADO -->
        <div class="seccion-listado-cuentas">

            <div class="encabezado-listado-cuentas">
                <div>
                    <span class="etiqueta-cuentas">REGISTROS</span>
                    <h3>Listado de cuentas</h3>
                    <p>Detalle de las ventas que tienen pagos pendientes.</p>
                </div>

                <div class="icono-listado-cuentas">
                    <i class="bi bi-card-list"></i>
                </div>
            </div>


            <!-- BUSCADOR -->
            <div class="buscador-contenedor">

                <label for="buscarCuenta">
                    <i class="bi bi-search"></i>
                    Buscar cuenta por cobrar
                </label>

                <div class="campo-buscador-cuentas">
                    <i class="bi bi-search"></i>

                    <input
                        type="text"
                        id="buscarCuenta"
                        class="buscador-cuentas"
                        placeholder="Nombre, cédula, N.º de cuenta o venta..."
                        autocomplete="off"
                    >
                </div>

                <small>Podés buscar utilizando cualquiera de los datos de la cuenta.</small>

            </div>


            <!-- TABLA -->
            <div class="tabla-contenedor">

                <table class="tabla-cuentas">

                    <thead>
                        <tr>
                            <th>N.º Cuenta</th>
                            <th>Cliente</th>
                            <th>Cédula</th>
                            <th>Fecha de venta</th>
                            <th>Monto total</th>
                            <th>Saldo pendiente</th>
                            <th>Estado</th>
                            <th>Acción</th>
                        </tr>
                    </thead>


                    <tbody id="tablaCuentas">

                        <?php if (!empty($cuentas)): ?>

                            <?php foreach ($cuentas as $cuenta): ?>

                                <tr class="fila-cuenta">

                                    <td>
                                        <span class="numero-cuenta">
                                            #<?= esc($cuenta['id_cuenta_cobrar']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="nombre-cliente-cuenta">
                                            <?= esc($cuenta['nombre'] . ' ' . $cuenta['apellido']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= esc($cuenta['cedula']) ?>
                                    </td>

                                    <td>
                                        <span class="fecha-cuenta">
                                            <i class="bi bi-calendar3"></i>
                                            <?= esc($cuenta['fecha_venta']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        G. <?= number_format($cuenta['monto_total'], 0, ',', '.') ?>
                                    </td>

                                    <td>
                                        <span class="saldo-cuenta">
                                            G. <?= number_format($cuenta['saldo_pendiente'], 0, ',', '.') ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if ((float) $cuenta['saldo_pendiente'] > 0): ?>

                                            <span class="estado-pendiente">
                                                <i class="bi bi-clock-history"></i>
                                                <?= esc($cuenta['estado']) ?>
                                            </span>

                                        <?php else: ?>

                                            <span class="estado-pagada">
                                                <i class="bi bi-check-circle"></i>
                                                Pagada
                                            </span>

                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if ((float) $cuenta['saldo_pendiente'] > 0): ?>

                                            <a
                                                href="<?= base_url('finanzas/cuentas-por-cobrar/pagar/' . $cuenta['id_cuenta_cobrar']) ?>"
                                                class="boton-pago"
                                            >
                                                <i class="bi bi-cash-coin"></i>
                                                Registrar pago
                                            </a>

                                        <?php else: ?>

                                            <span class="sin-accion-cuenta">—</span>

                                        <?php endif; ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="8" class="sin-datos">
                                    <div class="contenido-sin-cuentas">
                                        <i class="bi bi-inbox"></i>
                                        <strong>No hay cuentas por cobrar registradas.</strong>
                                        <span>Cuando existan ventas con saldo pendiente, aparecerán en este listado.</span>
                                    </div>
                                </td>
                            </tr>

                        <?php endif; ?>


                        <!-- MENSAJE DE BÚSQUEDA -->
                        <tr id="sinResultados" class="sin-resultados">
                            <td colspan="8">
                                <i class="bi bi-search"></i>
                                No se encontraron cuentas que coincidan con la búsqueda.
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- NOTA -->
        <div class="nota-cuentas">
            <i class="bi bi-info-circle"></i>
            <span>Desde este apartado podés consultar los saldos pendientes y registrar los pagos realizados por los clientes.</span>
        </div>

    </div>


    <!-- BUSCADOR DINÁMICO -->
    <script>

        const buscador = document.getElementById('buscarCuenta');

        const filas = document.querySelectorAll('.fila-cuenta');

        const mensajeSinResultados = document.getElementById('sinResultados');


        buscador.addEventListener('input', function () {

            const texto = this.value
                .toLowerCase()
                .trim()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '');

            let resultados = 0;


            filas.forEach(function (fila) {

                const contenido = fila.textContent
                    .toLowerCase()
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '');


                if (contenido.includes(texto)) {

                    fila.style.display = '';
                    resultados++;

                } else {

                    fila.style.display = 'none';

                }

            });


            mensajeSinResultados.style.display =
                resultados === 0 && filas.length > 0
                    ? 'table-row'
                    : 'none';

        });

    </script>

</body>
</html>
