<?php
// =====================================================
// Identificar rol de usuario
// =====================================================
$rolAcceso = session()->get('rol');

$esAdministrador = $rolAcceso === 'Administrador';
$esAyudante = $rolAcceso === 'Ayudante';
$cantidadModulos = $esAdministrador ? 8 : 6;
?>

<!DOCTYPE html>
<html lang="es">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inicio | Taller de Confección Municipal de Pirapó</title>

    <!-- Bootstrap 5.3.3 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">

    <!-- CSS global del sistema -->
    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
</head>


<body>
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <!-- FONDO PARA EL MENÚ MÓVIL -->
    <div class="fondo-menu" id="fondoMenu"></div>

    <!-- ==================================
         CONTENIDO PRINCIPAL
    ================================== -->

    <div class="contenido-principal">

        <!-- BIENVENIDA -->

        <section class="bienvenida">

            <div class="bienvenida-contenido">

                <span class="bienvenida-etiqueta">
                    <i class="bi bi-stars"></i>
                    Sistema administrativo
                </span>

                <h2>¡Bienvenida!</h2>

                <p>
                    Bienvenida al sistema de gestión administrativa
                    del <span class="bienvenida-nombre">
                        Taller de Confección Municipal de Pirapó
                    </span>.
                    <br>
                    Seleccione un módulo para comenzar a trabajar.
                </p>

            </div>

            <i class="bi bi-scissors detalle-textil" aria-hidden="true"></i>

        </section>

        <!-- MÓDULOS -->

        <main class="seccion-modulos">

            <div class="seccion-encabezado">

                <div>
                    <div class="seccion-etiqueta">
                        Organización y gestión
                    </div>

                    <h3>Módulos del sistema</h3>

                    <p>
                        Acceda a las funciones administrativas del taller.
                    </p>
                </div>

                <span class="modulo-contador">
                    <?= sprintf('%02d', $cantidadModulos) ?> MÓDULOS
                </span>

            </div>

            <div class="row g-4">

                <!-- INVENTARIO -->

<div class="col-12 col-sm-6 col-xl-4">
                    <article class="modulo-card inventario">

                        <div class="modulo-superior">

                            <div class="modulo-icono">
                                <i class="bi bi-box-seam"></i>
                            </div>

                            <span class="modulo-numero">01</span>

                        </div>

                        <h4>Inventario</h4>

<p>
    <?php if ($esAdministrador): ?>
        Administre los productos, las categorías y controle
        las existencias disponibles del taller.
    <?php else: ?>
        Consulte los productos, las categorías y las existencias
        disponibles del inventario.
    <?php endif; ?>
</p>

                        <a
                              href="<?= base_url('inventario/productos') ?>"
                                class="modulo-boton">

                            <span>Ingresar al módulo</span>

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </article>

                </div>

                <!-- PERSONAS -->

<div class="col-12 col-sm-6 col-xl-4">
                    <article class="modulo-card personas">

                        <div class="modulo-superior">

                            <div class="modulo-icono">
                                <i class="bi bi-people"></i>
                            </div>

                            <span class="modulo-numero">02</span>

                        </div>

                        <h4>Personas</h4>

                        <p>
                            Gestione los datos de las alumnas,
                            sus inscripciones y la información registrada.
                        </p>

                        <a
                            href="<?= base_url('personas') ?>"
                            class="modulo-boton">

                            <span>Ingresar al módulo</span>

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </article>

                </div>

<!-- CURSOS -->

<div class="col-12 col-sm-6 col-xl-4">
    <article class="modulo-card personas">

        <div class="modulo-superior">
            <div class="modulo-icono">
                <i class="bi bi-journal-bookmark"></i>
            </div>

            <span class="modulo-numero">03</span>
        </div>

        <h4>Cursos</h4>

        <p>
            Consulte los cursos disponibles y la información
            relacionada con las actividades del taller.
        </p>

        <a href="<?= base_url('cursos') ?>" class="modulo-boton">
            <span>Ingresar al módulo</span>
            <i class="bi bi-arrow-right"></i>
        </a>

    </article>
</div>

                
<!-- MENSUALIDADES -->

<div class="col-12 col-sm-6 col-xl-4">

    <article class="modulo-card mensualidades">

        <div class="modulo-superior">

            <div class="modulo-icono">
                <i class="bi bi-calendar-check"></i>
            </div>

            <span class="modulo-numero">04</span>

            </div>

            <h4>Mensualidades</h4>

<p>
    <?php if ($esAdministrador): ?>
        Registre y consulte los pagos mensuales de las alumnas,
        controle las cuotas pendientes y el estado de cada mensualidad.
    <?php else: ?>
        Consulte los pagos mensuales, las cuotas pendientes
        y el estado de las mensualidades de las alumnas.
    <?php endif; ?>
</p>

            <a
                href="<?= base_url('mensualidades') ?>"
                class="modulo-boton">

                <span>Ingresar al módulo</span>

                <i class="bi bi-arrow-right"></i>

            </a>

        </article>

</div>

<!-- CUENTAS POR COBRAR -->

<div class="col-12 col-sm-6 col-xl-4">
    <article class="modulo-card finanzas">

        <div class="modulo-superior">
            <div class="modulo-icono">
                <i class="bi bi-wallet2"></i>
            </div>

            <span class="modulo-numero">05</span>
        </div>

        <h4>Cuentas por cobrar</h4>

        <p>
            Consulte las cuentas pendientes y los saldos
            que se encuentran registrados.
        </p>

        <a href="<?= base_url('finanzas/cuentas-por-cobrar') ?>"
           class="modulo-boton">
            <span>Ingresar al módulo</span>
            <i class="bi bi-arrow-right"></i>
        </a>

    </article>
</div>

<!-- USUARIOS: SOLO ADMINISTRADOR -->

<?php if ($esAdministrador): ?>

<div class="col-12 col-sm-6 col-xl-4">
    <article class="modulo-card personas">

        <div class="modulo-superior">
            <div class="modulo-icono">
                <i class="bi bi-person-lock"></i>
            </div>

            <span class="modulo-numero">06</span>
        </div>

        <h4>Usuarios</h4>

        <p>
            Administre las cuentas de acceso, los roles
            y los permisos de los usuarios del sistema.
        </p>

        <a href="<?= base_url('usuarios') ?>" class="modulo-boton">
            <span>Ingresar al módulo</span>
            <i class="bi bi-arrow-right"></i>
        </a>

    </article>
</div>

<?php endif; ?>


                <!-- FINANZAS -->
<?php if ($esAdministrador): ?>
<div class="col-12 col-sm-6 col-xl-4">
                    <article class="modulo-card finanzas">

                        <div class="modulo-superior">

                            <div class="modulo-icono">
                                <i class="bi bi-cash-coin"></i>
                            </div>

                            <span class="modulo-numero">07</span>

                        </div>

                        <h4>Finanzas</h4>

                        <p>
                            Controle los pagos, las mensualidades,
                            las ventas, las deudas, los aportes y los gastos.
                        </p>

                        <a
                            href="<?= base_url('finanzas') ?>"
                            class="modulo-boton">

                            <span>Ingresar al módulo</span>

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </article>

                </div>
<?php endif; ?>
                <!-- REPORTES -->

<div class="col-12 col-sm-6 col-xl-4">
                    <article class="modulo-card reportes">

                        <div class="modulo-superior">

                            <div class="modulo-icono">
                                <i class="bi bi-bar-chart-line"></i>
                            </div>

                            <span class="modulo-numero">08</span>

                        </div>

                        <h4>Reportes</h4>

                        <p>
                            Consulte informes para conocer la información
                            registrada en los diferentes módulos.
                        </p>

                        <a
                            href="<?= base_url('reportes') ?>"
                            class="modulo-boton">

                            <span>Ingresar al módulo</span>

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </article>

                </div>

            </div>

        </main>

        <!-- PIE DE PÁGINA -->

        <footer class="pie-pagina">

            <div class="pie-marca">
                <i class="bi bi-scissors"></i>
                Taller de Confección Municipal de Pirapó
            </div>

            <div>
                Sistema de Gestión Administrativa
            </div>

        </footer>

    </div>
</body>

</html>