
<?php
$segmento = service('uri')->getSegment(1) ?? '';

$ubicaciones = [
    'inicio' => 'Inicio',
    'inventario' => 'Inicio / Inventario',
    'productos' => 'Inicio / Inventario / Productos',
    'catalogos' => 'Inicio / Inventario / Catálogos',
    'compras' => 'Inicio / Inventario / Compras',
    'ventas' => 'Inicio / Inventario / Ventas',
    'movimientos' => 'Inicio / Inventario / Movimientos',
    'personas' => 'Inicio / Personas',
    'cursos' => 'Inicio / Personas / Cursos',
    'inscripciones' => 'Inicio / Personas / Inscripciones',
    'mensualidades' => 'Inicio / Mensualidades',
    'finanzas' => 'Inicio / Finanzas',
    'cuentas-por-cobrar' => 'Inicio / Finanzas / Cuentas por cobrar',
    'pagos-de-deudas' => 'Inicio / Finanzas / Pagos de deudas',
    'aportes' => 'Inicio / Finanzas / Aportes municipales',
    'gastos' => 'Inicio / Finanzas / Gastos',
    'reportes' => 'Inicio / Reportes'
];

$ubicacionActual = $ubicaciones[$segmento] ?? 'Inicio / Sistema';
?>

<header class="barra-superior-global">

    <div class="barra-superior-izquierda">
        
        <div class="ubicacion">

            <i class="bi bi-house-door"></i>

            <span><?= esc($ubicacionActual) ?></span>

        </div>

    </div>

    <div class="barra-superior-usuario">

        <div class="usuario-icono">
            <i class="bi bi-person"></i>
        </div>

        <div class="usuario-texto">

            <small>Bienvenida</small>

            <strong>
                <?= esc(session()->get('nombre_usuario') ?? 'Encargada') ?>
            </strong>

        </div>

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

<script>
document.addEventListener('DOMContentLoaded', function () {

    const botonMenu = document.getElementById('botonMenu');
    const sidebar = document.getElementById('tallerSidebar');
    const overlay = document.getElementById('tallerSidebarOverlay');

    if (!botonMenu || !sidebar || !overlay) return;

    botonMenu.addEventListener('click', function () {

        const abierto = sidebar.classList.toggle('abierto');

        overlay.classList.toggle('visible', abierto);

        botonMenu.setAttribute('aria-expanded', abierto);

    });

    overlay.addEventListener('click', function () {

        sidebar.classList.remove('abierto');
        overlay.classList.remove('visible');

        botonMenu.setAttribute('aria-expanded', 'false');

    });

});
</script>