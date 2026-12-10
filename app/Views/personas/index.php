<?php
$personas           = $personas ?? [];
$rolUsuario         = (string) (session()->get('rol') ?? '');
$esAdmin            = ($rolUsuario === 'Administrador');
$esEncargadaAlumnas = ($rolUsuario === 'Encargada de Alumnas');
$esEncargadaVentas  = ($rolUsuario === 'Encargada de Ventas');
$alumnas            = 0;
$empresas           = 0;

foreach ($personas as $p) {
    if (stripos((string) ($p['roles'] ?? ''), 'alumna') !== false) {
        $alumnas++;
    }
    if (($p['tipo_persona'] ?? 'Fisica') === 'Juridica') {
        $empresas++;
    }
}

$subtituloPersonas = 'Registro unificado de alumnas, clientes, proveedores y contactos del taller.';
$botonNuevoTexto   = 'Nueva persona';
if ($esEncargadaAlumnas) {
    $subtituloPersonas = 'Consulta y gestión de alumnas registradas y sus niveles de curso.';
    $botonNuevoTexto   = 'Registrar alumna';
} elseif ($esEncargadaVentas) {
    $subtituloPersonas = 'Consulta y registro de clientes para ventas de materiales.';
    $botonNuevoTexto   = 'Registrar cliente';
}
?>
<?= view('layouts/_head', ['titulo' => $esEncargadaVentas ? 'Clientes' : 'Personas']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo"><?= $esEncargadaVentas ? 'Comercio y Ventas' : 'Taller y Formación' ?></span>
            <h1><?= $esEncargadaVentas ? 'Clientes' : 'Personas' ?></h1>
            <p><?= esc($subtituloPersonas) ?></p>
        </div>

        <div class="acciones-encabezado">
            <?php if ($esAdmin || $esEncargadaAlumnas): ?>
                <a href="<?= base_url('cursos') ?>" class="btn-taller btn-taller-suave">
                    <i class="bi bi-layers"></i> Niveles de curso
                </a>
            <?php endif; ?>
            <a href="<?= base_url('personas/nueva') ?>" class="btn-taller btn-taller-primario">
                <i class="bi bi-person-plus"></i> <?= esc($botonNuevoTexto) ?>
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <div class="grid-kpi">
        <article class="tarjeta-kpi kpi-bordo">
            <span class="kpi-etiqueta"><?= $esEncargadaVentas ? 'Total clientes' : 'Total registradas' ?></span>
            <strong class="kpi-valor"><?= count($personas) ?></strong>
        </article>
        <?php if ($esAdmin || $esEncargadaAlumnas): ?>
            <article class="tarjeta-kpi kpi-exito">
                <span class="kpi-etiqueta">Alumnas</span>
                <strong class="kpi-valor"><?= $alumnas ?></strong>
            </article>
        <?php endif; ?>
        <?php if ($esAdmin || $esEncargadaVentas): ?>
            <article class="tarjeta-kpi">
                <span class="kpi-etiqueta">Personas jurídicas</span>
                <strong class="kpi-valor"><?= $empresas ?></strong>
            </article>
        <?php endif; ?>
    </div>

    <section class="tarjeta-sistema">
        <div class="barra-filtros">
            <div class="buscador-caja">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search"
                       data-tabla-buscar="#tablaPersonas"
                       placeholder="Buscar por nombre, razón social, cédula, RUC o nivel..."
                       aria-label="Buscar persona">
            </div>

            <?php if ($esAdmin): ?>
                <div class="grupo-pildoras" role="group" aria-label="Filtrar por rol">
                    <button type="button" class="pildora-filtro activa" data-filtro-tabla="#tablaPersonas" data-estado="todos">Todos</button>
                    <button type="button" class="pildora-filtro" data-filtro-tabla="#tablaPersonas" data-estado="alumna">Alumnas</button>
                    <button type="button" class="pildora-filtro" data-filtro-tabla="#tablaPersonas" data-estado="cliente">Clientes</button>
                    <button type="button" class="pildora-filtro" data-filtro-tabla="#tablaPersonas" data-estado="proveedor">Proveedores</button>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($personas)): ?>
            <div class="tabla-contenedor">
                <table class="tabla-sistema" id="tablaPersonas">
                    <thead>
                        <tr>
                            <th>Persona / Razón social</th>
                            <th>Documento</th>
                            <th>Teléfono</th>
                            <th>Roles</th>
                            <?php if ($esAdmin || $esEncargadaAlumnas): ?>
                                <th>Nivel de curso</th>
                            <?php endif; ?>
                            <th class="centro">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($personas as $persona): ?>
                            <?php
                            $esJuridica     = (($persona['tipo_persona'] ?? 'Fisica') === 'Juridica');
                            $nombreMostrado = $esJuridica
                                ? (string) ($persona['razon_social'] ?? '')
                                : trim((string) (($persona['nombre'] ?? '') . ' ' . ($persona['apellido'] ?? '')));
                            $documento      = $esJuridica ? ($persona['ruc'] ?? '') : ($persona['cedula'] ?? '');
                            $rolesTexto     = (string) ($persona['roles'] ?? '');
                            $rolesAttr      = strtolower(str_replace(', ', '|', $rolesTexto));
                            $esAlumna       = stripos($rolesTexto, 'alumna') !== false;
                            $esCliente      = stripos($rolesTexto, 'cliente') !== false;
                            $puedeEditar    = $esAdmin || ($esEncargadaAlumnas && $esAlumna) || ($esEncargadaVentas && $esCliente);
                            $busquedaTxt    = mb_strtolower($nombreMostrado . ' ' . $documento . ' ' . ($persona['telefono'] ?? '') . ' ' . $rolesTexto . ' ' . ($persona['nombre_curso'] ?? ''), 'UTF-8');
                            ?>
                            <tr data-fila-dato
                                data-roles="<?= esc($rolesAttr) ?>"
                                data-busqueda="<?= esc($busquedaTxt) ?>">
                                <td>
                                    <strong><?= esc($nombreMostrado !== '' ? $nombreMostrado : 'Sin nombre') ?></strong>
                                    <?php if ($esJuridica): ?>
                                        <span class="estado-badge estado-neutro">Jurídica</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($documento !== ''): ?>
                                        <span class="texto-mono"><?= esc($esJuridica ? 'RUC: ' . $documento : 'CI: ' . $documento) ?></span>
                                    <?php else: ?>
                                        <span class="texto-suave">—</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= !empty($persona['telefono']) ? esc($persona['telefono']) : '<span class="texto-suave">—</span>' ?></td>
                                <td>
                                    <?php if ($rolesTexto !== ''): ?>
                                        <?php foreach (explode(', ', $rolesTexto) as $r): ?>
                                            <span class="estado-badge estado-rosa"><?= esc($r) ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="texto-suave">Sin rol</span>
                                    <?php endif; ?>
                                </td>
                                <?php if ($esAdmin || $esEncargadaAlumnas): ?>
                                    <td>
                                        <?= !empty($persona['nombre_curso'])
                                            ? esc($persona['nombre_curso'])
                                            : '<span class="texto-suave">—</span>' ?>
                                    </td>
                                <?php endif; ?>
                                <td>
                                    <div class="acciones-fila centro">
                                        <?php if ($puedeEditar): ?>
                                            <a href="<?= base_url('personas/editar/' . $persona['id_persona']) ?>"
                                               class="btn-taller btn-taller-suave btn-taller-sm"
                                               title="Editar datos">
                                                <i class="bi bi-pencil"></i> Editar
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($esAdmin): ?>
                                            <form action="<?= base_url('personas/eliminar/' . $persona['id_persona']) ?>"
                                                  method="post"
                                                  class="form-inline-accion"
                                                  data-confirmar="¿Querés eliminar a <?= esc($nombreMostrado) ?>? Si tiene inscripciones, compras o ventas asociadas no podrá eliminarse.">
                                                <?= csrf_field() ?>
                                                <button type="submit"
                                                        class="btn-taller btn-taller-peligro btn-taller-sm"
                                                        title="Eliminar persona">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="estado-vacio fila-oculta" data-vacio-para="#tablaPersonas">
                <i class="bi bi-search"></i>
                <p>No se encontraron personas con los filtros seleccionados.</p>
            </div>
        <?php else: ?>
            <div class="estado-vacio">
                <i class="bi bi-people"></i>
                <p>Todavía no hay personas registradas.</p>
                <a href="<?= base_url('personas/nueva') ?>" class="btn-taller btn-taller-primario">
                    <i class="bi bi-person-plus"></i> Registrar primera persona
                </a>
            </div>
        <?php endif; ?>
    </section>

<?= view('layouts/_pie', ['extraJs' => ['assets/js/modulos.js']]) ?>
