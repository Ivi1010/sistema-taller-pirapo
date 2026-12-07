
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
<link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">

</head>

<body>
    <?= view('layouts/_barra_superior') ?>
    <?= view('layouts/_menu') ?>
    <!-- CONTENIDO PRINCIPAL -->

    <div class="contenido-principal">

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
