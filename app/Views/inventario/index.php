
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inventario | Taller de Confección Municipal de Pirapó</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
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
            min-height: 100vh;
            background: var(--crema);
            color: var(--texto);
            font-family: 'DM Sans', sans-serif;
        }

        a {
            text-decoration: none;
        }

        /* BARRA LATERAL */

        .sidebar {
            width: 255px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            display: flex;
            flex-direction: column;
            background: linear-gradient(180deg, var(--bordo-oscuro), var(--bordo));
            color: var(--blanco);
            padding: 28px 18px 20px;
            overflow-y: auto;
            transition: transform 0.3s ease;
        }

        .marca {
            text-align: center;
            padding: 8px 5px 30px;
            border-bottom: 1px solid rgba(255,255,255,.13);
        }

        .marca-icono {
            display: block;
            margin-bottom: 9px;
            color: #f1c8d7;
            font-size: 43px;
        }

        .marca h1 {
            margin: 0;
            color: var(--blanco);
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            line-height: 1.3;
        }

        .marca p {
            margin: 7px 0 0;
            color: #e8cdd8;
            font-size: 12px;
            letter-spacing: .4px;
        }

        .menu-titulo {
            margin: 28px 12px 12px;
            color: #c9aab9;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.8px;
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
            transition: all .2s ease;
        }

        .menu-enlace i {
            width: 21px;
            font-size: 18px;
            text-align: center;
        }

        .menu-enlace:hover,
        .menu-enlace.activo {
            color: var(--blanco);
            background: rgba(219,143,173,.23);
        }

        .menu-enlace.activo {
            box-shadow: inset 3px 0 0 #e6a6bd;
        }

        .menu-enlace.deshabilitado {
            opacity: .55;
            cursor: not-allowed;
        }

        .etiqueta-proximamente {
            margin-left: auto;
            color: #f1c8d7;
            font-size: 9px;
            text-transform: uppercase;
        }

        .sidebar-frase {
            margin-top: auto;
            padding: 35px 10px 8px;
            color: #e5c8d5;
            text-align: center;
        }

        .sidebar-frase i {
            color: #d997b1;
            font-size: 25px;
        }

        .sidebar-frase p {
            margin: 10px 0 0;
            font-family: 'Playfair Display', serif;
            font-size: 14px;
            font-style: italic;
            line-height: 1.8;
        }

        /* CONTENIDO */

        .contenido-principal {
            min-height: 100vh;
            margin-left: 255px;
            display: flex;
            flex-direction: column;
        }

        .barra-superior {
            min-height: 76px;
            padding: 14px 34px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            background: rgba(255,255,255,.94);
            border-bottom: 1px solid var(--borde);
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
            margin-right: 6px;
            color: var(--rosa);
        }

        .usuario {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .usuario-icono {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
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
            color: var(--texto);
            font-size: 13px;
        }

        .cerrar-sesion {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--borde);
            border-radius: 10px;
            color: var(--bordo);
        }

        .cerrar-sesion:hover {
            background: var(--rosa-suave);
        }

        /* BIENVENIDA */

        .bienvenida {
            position: relative;
            min-height: 225px;
            padding: 40px 45px;
            display: flex;
            align-items: center;
            overflow: hidden;
            background:
                radial-gradient(circle at 95% 10%, rgba(201,108,139,.15), transparent 30%),
                linear-gradient(110deg, #f8edf1 0%, #fcf8f5 65%, #f3e2e8 100%);
            border-bottom: 1px solid #f0e3e8;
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
            padding: 7px 12px;
            border: 1px solid #ead5de;
            border-radius: 30px;
            background: rgba(255,255,255,.75);
            color: var(--bordo-claro);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .bienvenida h2 {
            margin: 17px 0 10px;
            color: var(--bordo-oscuro);
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 3.2vw, 40px);
            font-weight: 600;
        }

        .bienvenida p {
            margin: 0;
            color: #71616a;
            font-size: 14px;
            line-height: 1.9;
        }

        .detalle-textil {
            position: absolute;
            right: 65px;
            bottom: 0;
            color: rgba(84,40,63,.09);
            font-size: 110px;
            transform: rotate(-12deg);
        }

        /* SECCIÓN DE OPCIONES */

        .seccion-modulos {
            flex: 1;
            padding: 37px 38px 45px;
        }

        .seccion-encabezado {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 26px;
        }

        .seccion-etiqueta {
            margin-bottom: 7px;
            color: var(--rosa);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .seccion-encabezado h3 {
            margin: 0;
            color: var(--bordo-oscuro);
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 600;
        }

        .seccion-encabezado p {
            margin: 8px 0 0;
            color: var(--texto-secundario);
            font-size: 13px;
        }

        .modulo-contador {
            padding: 8px 12px;
            border-radius: 8px;
            background: var(--rosa-suave);
            color: var(--bordo-claro);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* TARJETAS */

        .modulo-card {
            --acento: #79435e;
            --fondo-icono: #f6e8ee;

            position: relative;
            height: 100%;
            min-height: 260px;
            padding: 25px 23px 21px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid var(--borde);
            border-radius: 15px;
            background: var(--blanco);
            box-shadow: 0 4px 15px rgba(53,27,43,.035);
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .modulo-card::after {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            height: 4px;
            background: var(--acento);
            content: "";
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .25s ease;
        }

        .modulo-card:hover {
            transform: translateY(-5px);
            border-color: #e5cbd6;
            box-shadow: 0 13px 28px rgba(53,27,43,.09);
        }

        .modulo-card:hover::after {
            transform: scaleX(1);
        }

        .productos {
            --acento: #79435e;
            --fondo-icono: #f6e8ee;
        }

        .compras {
            --acento: #ae853f;
            --fondo-icono: #f8f0df;
        }

        .ventas {
            --acento: #47768a;
            --fondo-icono: #eaf2f5;
        }

        .movimientos {
            --acento: #8b6a9e;
            --fondo-icono: #f1eaf5;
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
            color: #b5a7ae;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .modulo-card h4 {
            margin-bottom: 11px;
            color: var(--bordo-oscuro);
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 600;
        }

        .modulo-card p {
            flex: 1;
            margin-bottom: 22px;
            color: var(--texto-secundario);
            font-size: 12px;
            line-height: 1.9;
        }

        .modulo-boton {
            min-height: 43px;
            padding: 11px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            border: 1px solid var(--borde);
            border-radius: 9px;
            background: #fff;
            color: var(--acento);
            font-size: 12px;
            font-weight: 700;
            transition: all .2s ease;
        }

        .modulo-boton:hover {
            border-color: var(--acento);
            background: var(--acento);
            color: var(--blanco);
        }

        .modulo-boton i {
            font-size: 16px;
            transition: transform .2s ease;
        }

        .modulo-boton:hover i {
            transform: translateX(3px);
        }

        .modulo-boton.deshabilitado {
            opacity: .55;
            cursor: not-allowed;
        }

        /* PIE DE PÁGINA */

        .pie-pagina {
            min-height: 62px;
            padding: 16px 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            border-top: 1px solid var(--borde);
            background: #fff;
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

        /* RESPONSIVE */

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
                position: fixed;
                inset: 0;
                z-index: 1020;
                display: block;
                background: rgba(30,15,24,.45);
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
                min-height: 210px;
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
                opacity: .6;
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

            .modulo-card {
                min-height: 250px;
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

    <div class="fondo-menu" id="fondoMenu"></div>

    <!-- BARRA LATERAL -->

    <aside class="sidebar" id="sidebar">

        <div class="marca">
            <i class="bi bi-scissors marca-icono"></i>
            <h1>Taller de Confección</h1>
            <p>Municipalidad de Pirapó</p>
        </div>

        <div class="menu-titulo">Menú principal</div>

        <nav class="menu">

            <a href="<?= base_url('inicio') ?>" class="menu-enlace">
                <i class="bi bi-house-door"></i>
                <span>Inicio</span>
            </a>

            <a href="<?= base_url('inventario') ?>" class="menu-enlace activo">
                <i class="bi bi-box-seam"></i>
                <span>Inventario</span>
            </a>

            <a href="<?= base_url('inventario/productos') ?>" class="menu-enlace">
                <i class="bi bi-tags"></i>
                <span>Productos</span>
            </a>

            <a href="<?= base_url('inventario/compras') ?>" class="menu-enlace">
                <i class="bi bi-cart-plus"></i>
                <span>Compras</span>
            </a>

            <a href="<?= base_url('inventario/ventas') ?>" class="menu-enlace">
                <i class="bi bi-cart-check"></i>
                <span>Ventas</span>
            </a>

            <a href="<?= base_url('inventario/movimientos') ?>" class="menu-enlace">
                <i class="bi bi-arrow-left-right"></i>
                <span>Movimientos</span>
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

    <!-- CONTENIDO PRINCIPAL -->

    <div class="contenido-principal">

        <header class="barra-superior">

            <div class="d-flex align-items-center gap-3">

                <button type="button"
                        class="boton-menu"
                        id="botonMenu"
                        aria-label="Abrir menú"
                        aria-controls="sidebar"
                        aria-expanded="false">
                    <i class="bi bi-list"></i>
                </button>

                <div class="ubicacion">
                    <i class="bi bi-house-door"></i>
                    Inicio / Inventario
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

                <a href="<?= base_url('logout') ?>"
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
                    <i class="bi bi-box-seam"></i>
                    Gestión de existencias
                </span>

                <h2>Inventario</h2>

                <p>
                    Administre los productos y materiales del
                    Taller de Confección Municipal de Pirapó.
                    <br>
                    Seleccione una opción para comenzar.
                </p>

            </div>

            <i class="bi bi-box-seam detalle-textil" aria-hidden="true"></i>

        </section>

        <!-- OPCIONES DE INVENTARIO -->

        <main class="seccion-modulos">

            <div class="seccion-encabezado">

                <div>
                    <div class="seccion-etiqueta">
                        Administración de inventario
                    </div>

                    <h3>Opciones del módulo</h3>

                    <p>
                        Acceda a las funciones para administrar los productos y sus movimientos.
                    </p>
                </div>

                <span class="modulo-contador">
                    04 OPCIONES
                </span>

            </div>

            <div class="row g-4">

                <!-- PRODUCTOS -->

                <div class="col-12 col-sm-6 col-xl-4">

                    <article class="modulo-card productos">

                        <div class="modulo-superior">
                            <div class="modulo-icono">
                                <i class="bi bi-tags"></i>
                            </div>
                            <span class="modulo-numero">01</span>
                        </div>

                        <h4>Productos</h4>

                        <p>
                            Registre, consulte y administre los productos
                            y materiales disponibles en el taller.
                        </p>

                        <a href="<?= base_url('inventario/productos') ?>"
                           class="modulo-boton">
                            <span>Ingresar a productos</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </article>

                </div>

                <!-- COMPRAS -->

                <div class="col-12 col-sm-6 col-xl-4">

                    <article class="modulo-card compras">

                        <div class="modulo-superior">
                            <div class="modulo-icono">
                                <i class="bi bi-cart-plus"></i>
                            </div>
                            <span class="modulo-numero">03</span>
                        </div>

                        <h4>Compras</h4>

                        <p>
                            Registre las compras de productos y materiales
                            para controlar las entradas al inventario.
                        </p>

                        <a href="<?= base_url('inventario/compras') ?>"
                           class="modulo-boton">
                            <span>Ingresar a compras</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </article>

                </div>

                <!-- VENTAS -->

                <div class="col-12 col-sm-6 col-xl-4">

                    <article class="modulo-card ventas">

                        <div class="modulo-superior">
                            <div class="modulo-icono">
                                <i class="bi bi-cart-check"></i>
                            </div>
                            <span class="modulo-numero">04</span>
                        </div>

                        <h4>Ventas</h4>

                        <p>
                            Permita registrar las ventas de materiales
                            y controlar las salidas de productos del inventario.
                        </p>

                        <a href="<?= base_url('inventario/ventas') ?>"
                           class="modulo-boton">
                            <span>Ingresar a ventas</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </article>

                </div>

                <!-- MOVIMIENTOS -->

                <div class="col-12 col-sm-6 col-xl-4">

                    <article class="modulo-card movimientos">

                        <div class="modulo-superior">
                            <div class="modulo-icono">
                                <i class="bi bi-arrow-left-right"></i>
                            </div>
                            <span class="modulo-numero">05</span>
                        </div>

                        <h4>Movimientos</h4>

                        <p>
                            Consulte los movimientos de entrada y salida
                            registrados para los productos del inventario.
                        </p>

                        <a href="<?= base_url('inventario/movimientos') ?>"
                           class="modulo-boton">
                            <span>Ingresar a movimientos</span>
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
