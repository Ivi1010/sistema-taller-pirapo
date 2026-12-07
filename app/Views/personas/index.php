<?php
$rolAcceso = session()->get('rol');

$esAdministrador = $rolAcceso === 'Administrador';
$esAyudante = $rolAcceso === 'Ayudante';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Personas | Taller de Confección</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
</head>

<body class="pagina-personas">
    <?= view('layouts/_menu') ?>

<div class="contenedor-personas">

    <!-- ENCABEZADO -->
    <header class="encabezado-personas">

        <div class="encabezado-personas-texto">

            <span class="etiqueta-personas">
                <i class="bi bi-people"></i>
                Administración
            </span>

            <h1>Gestión de personas</h1>

            <p>
                <?= $esAdministrador
                    ? 'Administrá y consultá las personas registradas en el sistema.'
                    : 'Consultá las personas registradas y gestioná las alumnas.' ?>
            </p>

        </div>

        <div class="acciones-encabezado-personas">

            <a href="<?= base_url('inicio') ?>" class="boton-volver-personas">
                <i class="bi bi-arrow-left"></i>
                Volver al inicio
            </a>

            <a href="<?= base_url('personas/nueva') ?>" class="boton-nueva-persona">
                <i class="bi bi-plus-lg"></i>
                <?= $esAdministrador ? 'Nueva persona' : 'Nueva alumna' ?>
            </a>

        </div>

    </header>


    <!-- AVISO PARA AYUDANTE -->
    <?php if ($esAyudante): ?>

        <div class="aviso-personas">
            <i class="bi bi-info-circle-fill"></i>

            <div>
                <strong>Acceso de ayudante</strong>
                <p>
                    Puede consultar todas las personas y registrar o editar únicamente alumnas.
                </p>
            </div>
        </div>

    <?php endif; ?>


    <!-- CONTENIDO PRINCIPAL -->
    <section class="panel-personas">

        <div class="panel-personas-encabezado">

            <div>
                <h2>Personas registradas</h2>
                <p>Consultá la información y utilizá los filtros para encontrar registros.</p>
            </div>

            <div class="icono-panel-personas">
                <i class="bi bi-person-lines-fill"></i>
            </div>

        </div>


        <!-- FILTROS -->
        <div class="filtros-personas">

            <span class="filtros-personas-titulo">
                <i class="bi bi-funnel"></i>
                Filtrar por rol
            </span>

            <div class="filtros-personas-botones">

                <button
                    type="button"
                    class="filtro-btn activo"
                    data-filtro="todas"
                >
                    Todas
                </button>

                <button
                    type="button"
                    class="filtro-btn"
                    data-filtro="alumna"
                >
                    <i class="bi bi-mortarboard"></i>
                    Alumnas
                </button>

                <button
                    type="button"
                    class="filtro-btn"
                    data-filtro="cliente"
                >
                    <i class="bi bi-person"></i>
                    Clientes
                </button>

                <button
                    type="button"
                    class="filtro-btn"
                    data-filtro="proveedor"
                >
                    <i class="bi bi-truck"></i>
                    Proveedores
                </button>

            </div>

        </div>


        <!-- BUSCADOR -->
        <div class="buscador-personas">

            <label for="buscador">
                Buscar persona
            </label>

            <div class="buscador-personas-campo">

                <i class="bi bi-search"></i>

                <input
                    type="text"
                    id="buscador"
                    placeholder="Cédula, nombre, razón social o RUC..."
                    autocomplete="off"
                >

            </div>

            <span class="ayuda-buscador-personas">
                Podés buscar por datos personales o identificación.
            </span>

        </div>


        <!-- TABLA -->
        <div class="tabla-personas-contenedor">

            <table class="tabla-personas">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tipo</th>
                        <th>Identificación</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th>Roles</th>
                        <th>Curso</th>
                        <th>Estado</th>
                        <th class="columna-acciones-personas">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($personas)): ?>

                        <?php foreach ($personas as $persona): ?>

                            <?php
                            $rolesPersona = strtolower(
                                trim($persona['roles'] ?? '')
                            );

                            $listaRoles = preg_split('/[,;|]/', $rolesPersona);
                            $listaRoles = array_map('trim', $listaRoles);

                            $esAlumna = in_array('alumna', $listaRoles, true);

                            $puedeEditarPersona =
                                $esAdministrador ||
                                ($esAyudante && $esAlumna);

                            $tipoPersona = $persona['tipo_persona'] ?? 'Fisica';

                            $esJuridica = strtolower($tipoPersona) === 'juridica';
                            ?>

                            <tr
                                class="persona-fila"
                                data-roles="<?= esc($rolesPersona) ?>"
                            >

                                <td>
                                    <span class="id-persona">
                                        #<?= esc($persona['id_persona']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?php if ($esJuridica): ?>

                                        <span class="tipo-persona tipo-juridica">
                                            <i class="bi bi-building"></i>
                                            Jurídica
                                        </span>

                                    <?php else: ?>

                                        <span class="tipo-persona tipo-fisica">
                                            <i class="bi bi-person"></i>
                                            Física
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <td class="identificacion-persona">

                                    <?php if ($esJuridica): ?>

                                        <strong>
                                            <?= esc($persona['razon_social'] ?? '') ?>
                                        </strong>

                                        <span>
                                            RUC:
                                            <?= esc($persona['ruc'] ?? 'No registrado') ?>
                                        </span>

                                    <?php else: ?>

                                        <strong>
                                            <?= esc(
                                                trim(
                                                    ($persona['nombre'] ?? '') . ' ' .
                                                    ($persona['apellido'] ?? '')
                                                )
                                            ) ?>
                                        </strong>

                                        <span>
                                            C.I.:
                                            <?= esc($persona['cedula'] ?? 'No registrada') ?>
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>
                                    <span class="dato-tabla-personas">
                                        <i class="bi bi-telephone"></i>
                                        <?= esc($persona['telefono'] ?? '—') ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="direccion-persona">
                                        <?= esc($persona['direccion'] ?? '—') ?>
                                    </span>
                                </td>

                                <td>

                                    <?php if (!empty($persona['roles'])): ?>

                                        <span class="roles-persona">
                                            <?= esc($persona['roles']) ?>
                                        </span>

                                    <?php else: ?>

                                        <span class="dato-vacio-personas">
                                            Sin rol
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <?php if (!empty($persona['nombre_curso'])): ?>

                                        <span class="curso-persona">
                                            <?= esc($persona['nombre_curso']) ?>
                                        </span>

                                    <?php else: ?>

                                        <span class="dato-vacio-personas">
                                            No corresponde
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <?php if (!empty($persona['estado_inscripcion'])): ?>

                                        <?php if ($persona['estado_inscripcion'] === 'Activa'): ?>

                                            <span class="estado-persona estado-activa">
                                                <span></span>
                                                Activa
                                            </span>

                                        <?php else: ?>

                                            <span class="estado-persona estado-inactiva">
                                                <span></span>
                                                Inactiva
                                            </span>

                                        <?php endif; ?>

                                    <?php else: ?>

                                        <span class="dato-vacio-personas">
                                            No corresponde
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td class="acciones-persona">

                                    <?php if ($puedeEditarPersona): ?>

                                        <a
                                            href="<?= base_url('personas/editar/' . $persona['id_persona']) ?>"
                                            class="boton-editar-persona"
                                            title="Editar persona"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                            Editar
                                        </a>

                                    <?php endif; ?>

                                    <?php if ($esAdministrador): ?>

                                        <a
                                            href="<?= base_url('personas/eliminar/' . $persona['id_persona']) ?>"
                                            class="boton-eliminar-persona"
                                            title="Eliminar persona"
                                            onclick="return confirm('¿Está segura de que desea eliminar esta persona?')"
                                        >
                                            <i class="bi bi-trash3"></i>
                                            Eliminar
                                        </a>

                                    <?php endif; ?>

                                    <?php if (!$puedeEditarPersona && !$esAdministrador): ?>

                                        <span class="solo-consulta-persona">
                                            <i class="bi bi-eye"></i>
                                            Solo consulta
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        <tr id="sinResultados" style="display: none;">

                            <td colspan="9" class="sin-resultados-personas">
                                <i class="bi bi-search"></i>
                                <strong>No se encontraron personas</strong>
                                <span>Probá con otro término o seleccioná un filtro diferente.</span>
                            </td>

                        </tr>

                    <?php else: ?>

                        <tr>
                            <td colspan="9" class="sin-resultados-personas">
                                <i class="bi bi-people"></i>
                                <strong>No hay personas registradas</strong>
                                <span>Cuando registres una persona, aparecerá en esta lista.</span>
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <div class="pie-tabla-personas">
            <i class="bi bi-shield-check"></i>
            La información se muestra según los permisos de acceso del usuario.
        </div>

    </section>

</div>


<script>
/*
|--------------------------------------------------------------------------
| FILTROS DE PERSONAS
|--------------------------------------------------------------------------
*/

const botonesFiltro = document.querySelectorAll('.filtro-btn');
const filas = document.querySelectorAll('.persona-fila');
const buscador = document.getElementById('buscador');
const sinResultados = document.getElementById('sinResultados');

let filtroActual = 'todas';


/*
|--------------------------------------------------------------------------
| NORMALIZAR TEXTO
|--------------------------------------------------------------------------
*/

function normalizarTexto(texto) {
    return texto
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .trim();
}


/*
|--------------------------------------------------------------------------
| CAMBIAR FILTRO
|--------------------------------------------------------------------------
*/

botonesFiltro.forEach(function (boton) {

    boton.addEventListener('click', function () {

        botonesFiltro.forEach(function (b) {
            b.classList.remove('activo');
        });

        this.classList.add('activo');

        filtroActual = this.dataset.filtro;

        aplicarFiltros();

    });

});


/*
|--------------------------------------------------------------------------
| BUSCADOR
|--------------------------------------------------------------------------
*/

if (buscador) {

    buscador.addEventListener('input', function () {
        aplicarFiltros();
    });

}


/*
|--------------------------------------------------------------------------
| APLICAR FILTROS Y BÚSQUEDA
|--------------------------------------------------------------------------
*/

function aplicarFiltros() {

    const texto = buscador ? normalizarTexto(buscador.value) : '';

    let cantidadVisible = 0;

    filas.forEach(function (fila) {

        const contenido = normalizarTexto(fila.textContent);
        const roles = normalizarTexto(fila.dataset.roles || '');

        let coincideCategoria = false;

        if (filtroActual === 'todas') {
            coincideCategoria = true;

        } else if (filtroActual === 'alumna') {
            coincideCategoria = roles.includes('alumna');

        } else if (filtroActual === 'cliente') {
            coincideCategoria = roles.includes('cliente');

        } else if (filtroActual === 'proveedor') {
            coincideCategoria = roles.includes('proveedor');
        }

        const coincideBusqueda = contenido.includes(texto);

        if (coincideCategoria && coincideBusqueda) {

            fila.style.display = '';
            cantidadVisible++;

        } else {

            fila.style.display = 'none';

        }

    });

    if (sinResultados) {

        sinResultados.style.display =
            cantidadVisible === 0 ? '' : 'none';

    }

}
</script>

</body>
</html>