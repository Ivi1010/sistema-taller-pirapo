<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inicio | Taller de Confección Municipal de Pirapó</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <!-- Tipografías -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --bordo: #54283f;
            --bordo-oscuro: #351b2b;
            --bordo-claro: #79435e;
            --rosa: #c96c8b;
            --rosa-suave: #f8edf1;
            --crema: #fcfaf8;
            --texto: #382b33;
            --texto-secundario: #81747c;
            --borde: #eee5e9;
            --blanco: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--crema);
            color: var(--texto);
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
        }

        /* ==================================
           BARRA LATERAL
        ================================== */

        .sidebar {
            width: 255px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            display: flex;
            flex-direction: column;
            background: linear-gradient(
                180deg,
                var(--bordo-oscuro) 0%,
                var(--bordo) 100%
            );
            color: var(--blanco);
            padding: 28px 18px 20px;
            overflow-y: auto;
            transition: transform 0.3s ease;
        }

        .marca {
            text-align: center;
            padding: 8px 5px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.13);
        }

        .marca-icono {
            font-size: 43px;
            color: #f1c8d7;
            display: block;
            margin-bottom: 9px;
        }

        .marca h1 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            line-height: 1.3;
            margin: 0;
            color: var(--blanco);
        }

        .marca p {
            color: #e8cdd8;
            font-size: 12px;
            margin: 7px 0 0;
            letter-spacing: 0.4px;
        }

        .menu-titulo {
            margin: 28px 12px 12px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.8px;
            color: #c9aab9;
            text-transform: uppercase;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu-enlace {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            border-radius: 10px;
            color: #f3e9ee;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .menu-enlace i {
            width: 21px;
            font-size: 18px;
            text-align: center;
        }

        .menu-enlace:hover,
        .menu-enlace.activo {
            color: var(--blanco);
            background: rgba(219, 143, 173, 0.23);
        }

        .menu-enlace.activo {
            box-shadow: inset 3px 0 0 #e6a6bd;
        }

        .sidebar-frase {
            margin-top: auto;
            padding: 35px 10px 8px;
            text-align: center;
            color: #e5c8d5;
        }

        .sidebar-frase i {
            font-size: 25px;
            color: #d997b1;
        }

        .sidebar-frase p {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 14px;
            line-height: 1.8;
            margin: 10px 0 0;
        }

        /* ==================================
           CONTENIDO PRINCIPAL
        ================================== */

        .contenido-principal {
            margin-left: 255px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ==================================
           BARRA SUPERIOR
        ================================== */

        .barra-superior {
            min-height: 76px;
            background: rgba(255, 255, 255, 0.94);
            border-bottom: 1px solid var(--borde);
            padding: 14px 34px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .boton-menu {
            display: none;
            border: none;
            background: transparent;
            color: var(--bordo);
            font-size: 25px;
        }

        .ubicacion {
            color: var(--texto-secundario);
            font-size: 13px;
        }

        .ubicacion i {
            color: var(--rosa);
            margin-right: 6px;
        }

        .usuario {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .usuario-icono {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--rosa-suave);
            color: var(--bordo);
            font-size: 21px;
        }

        .usuario-texto small {
            display: block;
            color: var(--texto-secundario);
            font-size: 11px;
        }

        .usuario-texto strong {
            font-size: 13px;
            color: var(--texto);
        }

        .cerrar-sesion {
            width: 38px;
            height: 38px;
            border: 1px solid var(--borde);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--bordo);
            transition: all 0.2s ease;
        }

        .cerrar-sesion:hover {
            background: var(--rosa-suave);
            color: var(--bordo-oscuro);
        }

        /* ==================================
           BIENVENIDA
        ================================== */

        .bienvenida {
            position: relative;
            overflow: hidden;
            min-height: 245px;
            padding: 43px 45px;
            display: flex;
            align-items: center;
            background:
                radial-gradient(
                    circle at 95% 10%,
                    rgba(201, 108, 139, 0.15),
                    transparent 30%
                ),
                linear-gradient(110deg, #f8edf1 0%, #fcf8f5 65%, #f3e2e8 100%);
            border-bottom: 1px solid #f0e3e8;
        }

        .bienvenida::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border: 1px solid rgba(121, 67, 94, 0.12);
            border-radius: 50%;
            right: -85px;
            top: -115px;
            box-shadow:
                0 0 0 25px rgba(121, 67, 94, 0.025),
                0 0 0 50px rgba(121, 67, 94, 0.025);
        }

        .bienvenida-contenido {
            position: relative;
            z-index: 1;
            max-width: 700px;
        }

        .bienvenida-etiqueta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--bordo-claro);
            background: rgba(255, 255, 255, 0.75);
            border: 1px solid #ead5de;
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
        }

        .bienvenida h2 {
            margin: 17px 0 10px;
            color: var(--bordo-oscuro);
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 3.2vw, 43px);
            font-weight: 600;
        }

        .bienvenida p {
            color: #71616a;
            font-size: 14px;
            line-height: 1.9;
            margin: 0;
        }

        .bienvenida-nombre {
            color: var(--bordo);
            font-weight: 700;
        }

        .detalle-textil {
            position: absolute;
            right: 65px;
            bottom: 0;
            font-size: 115px;
            color: rgba(84, 40, 63, 0.09);
            transform: rotate(-12deg);
        }

        /* ==================================
           SECCIÓN DE MÓDULOS
        ================================== */

        .seccion-modulos {
            flex: 1;
            padding: 37px 38px 45px;
        }

        .seccion-encabezado {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 15px;
            margin-bottom: 26px;
        }

        .seccion-etiqueta {
            color: var(--rosa);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .seccion-encabezado h3 {
            font-family: 'Playfair Display', serif;
            color: var(--bordo-oscuro);
            font-size: 27px;
            margin: 0;
            font-weight: 600;
        }

        .seccion-encabezado p {
            color: var(--texto-secundario);
            font-size: 13px;
            margin: 8px 0 0;
        }

        .modulo-contador {
            color: var(--bordo-claro);
            background: var(--rosa-suave);
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* ==================================
           TARJETAS
        ================================== */

        .modulo-card {
            --acento: #79435e;
            --fondo-icono: #f6e8ee;

            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 275px;
            height: 100%;
            padding: 25px 23px 21px;
            overflow: hidden;
            background: var(--blanco);
            border: 1px solid var(--borde);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(53, 27, 43, 0.035);
            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease,
                border-color 0.25s ease;
        }

        .modulo-card::after {
            content: "";
            position: absolute;
            height: 4px;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--acento);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.25s ease;
        }

        .modulo-card:hover {
            transform: translateY(-5px);
            border-color: #e5cbd6;
            box-shadow: 0 13px 28px rgba(53, 27, 43, 0.09);
        }

        .modulo-card:hover::after {
            transform: scaleX(1);
        }

        .modulo-card.inventario {
            --acento: #79435e;
            --fondo-icono: #f6e8ee;
        }

        .modulo-card.personas {
            --acento: #bf6484;
            --fondo-icono: #f9eaf0;
        }

        .modulo-card.mensualidades {
            --acento: #8b6a9e;
            --fondo-icono: #f1eaf5;
        }

        .modulo-card.finanzas {
            --acento: #ae853f;
            --fondo-icono: #f8f0df;
        }

        .modulo-card.reportes {
            --acento: #47768a;
            --fondo-icono: #eaf2f5;
        }

        .modulo-superior {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 22px;
        }

        .modulo-icono {
            width: 57px;
            height: 57px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: var(--fondo-icono);
            color: var(--acento);
            font-size: 27px;
        }

        .modulo-numero {
            font-size: 11px;
            color: #b5a7ae;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .modulo-card h4 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 600;
            color: var(--bordo-oscuro);
            margin-bottom: 11px;
        }

        .modulo-card p {
            color: var(--texto-secundario);
            font-size: 12px;
            line-height: 1.9;
            margin-bottom: 22px;
            flex: 1;
        }

        .modulo-boton {
            min-height: 43px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 11px 14px;
            border: 1px solid var(--borde);
            border-radius: 9px;
            background: #fff;
            color: var(--acento);
            font-size: 12px;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .modulo-boton:hover {
            background: var(--acento);
            border-color: var(--acento);
            color: var(--blanco);
        }

        .modulo-boton i {
            font-size: 16px;
            transition: transform 0.2s ease;
        }

        .modulo-boton:hover i {
            transform: translateX(3px);
        }

        /* ==================================
           PIE DE PÁGINA
        ================================== */

        .pie-pagina {
            min-height: 62px;
            padding: 16px 35px;
            background: #fff;
            border-top: 1px solid var(--borde);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            color: var(--texto-secundario);
            font-size: 11px;
        }

        .pie-marca {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--bordo);
            font-weight: 700;
        }

        /* ==================================
           RESPONSIVE
        ================================== */

        .fondo-menu {
            display: none;
        }

        @media (max-width: 1100px) {
            .sidebar {
                width: 230px;
            }

            .contenido-principal {
                margin-left: 230px;
            }

            .seccion-modulos {
                padding: 30px 25px 35px;
            }

            .bienvenida {
                padding: 35px 30px;
            }

            .detalle-textil {
                right: 25px;
                font-size: 90px;
            }
        }

        @media (max-width: 767px) {
            .sidebar {
                width: 255px;
                transform: translateX(-100%);
            }

            .sidebar.abierto {
                transform: translateX(0);
            }

            .fondo-menu.visible {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(30, 15, 24, 0.45);
                z-index: 1020;
            }

            .contenido-principal {
                margin-left: 0;
            }

            .barra-superior {
                min-height: 67px;
                padding: 12px 17px;
            }

            .boton-menu {
                display: block;
            }

            .ubicacion {
                display: none;
            }

            .bienvenida {
                min-height: 220px;
                padding: 32px 23px;
            }

            .bienvenida h2 {
                font-size: 32px;
            }

            .bienvenida p {
                font-size: 13px;
            }

            .detalle-textil {
                right: -10px;
                bottom: -12px;
                font-size: 75px;
                opacity: 0.6;
            }

            .seccion-modulos {
                padding: 30px 18px;
            }

            .seccion-encabezado {
                align-items: start;
            }

            .seccion-encabezado h3 {
                font-size: 24px;
            }

            .modulo-contador {
                font-size: 10px;
            }

            .modulo-card {
                min-height: 260px;
            }

            .pie-pagina {
                padding: 17px;
                justify-content: center;
                text-align: center;
            }
        }

        @media (max-width: 380px) {
            .usuario-texto {
                display: none;
            }

            .bienvenida h2 {
                font-size: 28px;
            }

            .seccion-encabezado {
                flex-direction: column;
                align-items: start;
            }
        }
    </style>
</head>

<body>

    <!-- FONDO PARA EL MENÚ MÓVIL -->
    <div class="fondo-menu" id="fondoMenu"></div>

    <!-- ==================================
         BARRA LATERAL
    ================================== -->

    <aside class="sidebar" id="sidebar">

        <div class="marca">
            <i class="bi bi-scissors marca-icono"></i>

            <h1>Taller de Confección</h1>

            <p>Municipalidad de Pirapó</p>
        </div>

        <div class="menu-titulo">Menú principal</div>

        <nav class="menu">

            <a href="<?= base_url('inicio') ?>"
               class="menu-enlace activo">
                <i class="bi bi-house-door"></i>
                <span>Inicio</span>
            </a>


            <a href="<?= base_url('inventario') ?>"
                 class="menu-enlace">
                <i class="bi bi-box-seam"></i>
                <span>Inventario</span>
            </a>

            <a href="<?= base_url('personas') ?>"
               class="menu-enlace">
                <i class="bi bi-people"></i>
                <span>Personas</span>
            </a>

            <a href="<?= base_url('mensualidades') ?>"
                class="menu-enlace">
                    <i class="bi bi-calendar-check"></i>
                    <span>Mensualidades</span>
            </a>

            <a href="<?= base_url('finanzas') ?>"
               class="menu-enlace">
                <i class="bi bi-cash-coin"></i>
                <span>Finanzas</span>
            </a>

            <a href="<?= base_url('reportes') ?>"
               class="menu-enlace">
                <i class="bi bi-bar-chart-line"></i>
                <span>Reportes</span>
            </a>

        </nav>

        <div class="sidebar-frase">
            <i class="bi bi-heart"></i>

            <p>
                Cada puntada cuenta.<br>
                Cada detalle importa.
            </p>
        </div>

    </aside>

    <!-- ==================================
         CONTENIDO PRINCIPAL
    ================================== -->

    <div class="contenido-principal">

        <!-- BARRA SUPERIOR -->

        <header class="barra-superior">

            <div class="d-flex align-items-center gap-3">

                <button
                    type="button"
                    class="boton-menu"
                    id="botonMenu"
                    aria-label="Abrir menú"
                    aria-controls="sidebar"
                    aria-expanded="false">

                    <i class="bi bi-list"></i>

                </button>

                <div class="ubicacion">
                    <i class="bi bi-house-door"></i>
                    Inicio / Módulos del sistema
                </div>

            </div>

            <div class="usuario">

                <div class="usuario-icono">
                    <i class="bi bi-person"></i>
                </div>

                <div class="usuario-texto">
                    <small>Bienvenida</small>

                    <strong>
                        <?= esc(session()->get('nombre_usuario') ?? 'Encargada') ?>
                    </strong>
                </div>

                <!--
                    Este enlace apunta a la ruta real
                    de cierre de sesión de tu proyecto.
                -->

                <a
                    href="<?= base_url('logout') ?>"
                    class="cerrar-sesion"
                    title="Cerrar sesión"
                    aria-label="Cerrar sesión"
                    onclick="return confirm('¿Desea cerrar la sesión?');">

                    <i class="bi bi-box-arrow-right"></i>

                </a>

            </div>

        </header>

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
                   04 MÓDULOS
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
                            Administre los productos, las categorías,
                            las compras y las existencias disponibles.
                        </p>

                        <a
                            href="<?= base_url('inventario') ?>"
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

                
<!-- MENSUALIDADES -->

<div class="col-12 col-sm-6 col-xl-4">

    <article class="modulo-card mensualidades">

        <div class="modulo-superior">

            <div class="modulo-icono">
                <i class="bi bi-calendar-check"></i>
            </div>

            <span class="modulo-numero">03</span>

            </div>

            <h4>Mensualidades</h4>

            <p>
                Registre y consulte los pagos mensuales de las alumnas,
                controle las cuotas pendientes y el estado de cada mensualidad.
            </p>

            <a
                href="<?= base_url('mensualidades') ?>"
                class="modulo-boton">

                <span>Ingresar al módulo</span>

                <i class="bi bi-arrow-right"></i>

            </a>

        </article>

</div>


                <!-- FINANZAS -->

<div class="col-12 col-sm-6 col-xl-4">
                    <article class="modulo-card finanzas">

                        <div class="modulo-superior">

                            <div class="modulo-icono">
                                <i class="bi bi-cash-coin"></i>
                            </div>

                            <span class="modulo-numero">04</span>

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

                <!-- REPORTES -->

<div class="col-12 col-sm-6 col-xl-4">
                    <article class="modulo-card reportes">

                        <div class="modulo-superior">

                            <div class="modulo-icono">
                                <i class="bi bi-bar-chart-line"></i>
                            </div>

                            <span class="modulo-numero">05</span>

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

    <!-- MENÚ RESPONSIVE -->

    <script>
        const sidebar = document.getElementById('sidebar');
        const botonMenu = document.getElementById('botonMenu');
        const fondoMenu = document.getElementById('fondoMenu');

        function abrirMenu() {
            sidebar.classList.add('abierto');
            fondoMenu.classList.add('visible');
            botonMenu.setAttribute('aria-expanded', 'true');
        }

        function cerrarMenu() {
            sidebar.classList.remove('abierto');
            fondoMenu.classList.remove('visible');
            botonMenu.setAttribute('aria-expanded', 'false');
        }

        botonMenu.addEventListener('click', function () {
            if (sidebar.classList.contains('abierto')) {
                cerrarMenu();
            } else {
                abrirMenu();
            }
        });

        fondoMenu.addEventListener('click', cerrarMenu);

        document.addEventListener('keydown', function (evento) {
            if (evento.key === 'Escape') {
                cerrarMenu();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 767) {
                cerrarMenu();
            }
        });
    </script>

</body>

</html>