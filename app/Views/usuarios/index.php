<?php
$usuarios    = $usuarios ?? [];
$idActual    = (int) (session()->get('id_usuario') ?? 0);
$activos     = 0;
$admins      = 0;

foreach ($usuarios as $u) {
    if (($u['estado'] ?? '') === 'Activo') {
        $activos++;
    }
    if (($u['nombre_rol'] ?? '') === 'Administrador') {
        $admins++;
    }
}
?>
<?= view('layouts/_head', ['titulo' => 'Usuarios del sistema']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Administración</span>
            <h1>Usuarios del sistema</h1>
            <p>Gestión de cuentas de acceso, roles y estado de habilitación.</p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('usuarios/nuevo') ?>" class="btn-taller btn-taller-primario">
                <i class="bi bi-person-plus"></i> Nuevo usuario
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <div class="grid-kpi">
        <article class="tarjeta-kpi kpi-bordo">
            <span class="kpi-etiqueta">Total de cuentas</span>
            <strong class="kpi-valor"><?= count($usuarios) ?></strong>
        </article>
        <article class="tarjeta-kpi kpi-exito">
            <span class="kpi-etiqueta">Cuentas activas</span>
            <strong class="kpi-valor"><?= $activos ?></strong>
        </article>
        <article class="tarjeta-kpi">
            <span class="kpi-etiqueta">Administradores</span>
            <strong class="kpi-valor"><?= $admins ?></strong>
        </article>
    </div>

    <section class="tarjeta-sistema">
        <div class="barra-filtros">
            <div class="buscador-caja">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search"
                       data-tabla-buscar="#tablaUsuarios"
                       placeholder="Buscar por nombre de usuario o rol..."
                       aria-label="Buscar usuario">
            </div>

            <div class="grupo-pildoras" role="group" aria-label="Filtrar por estado">
                <button type="button" class="pildora-filtro activa" data-filtro-tabla="#tablaUsuarios" data-estado="todos">Todos</button>
                <button type="button" class="pildora-filtro" data-filtro-tabla="#tablaUsuarios" data-estado="activo">Activos</button>
                <button type="button" class="pildora-filtro" data-filtro-tabla="#tablaUsuarios" data-estado="inactivo">Inactivos</button>
            </div>
        </div>

        <?php if (!empty($usuarios)): ?>
            <div class="tabla-contenedor">
                <table class="tabla-sistema" id="tablaUsuarios">
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Rol de acceso</th>
                            <th>Estado</th>
                            <th class="centro">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                            <?php
                            $idUsr     = (int) $usuario['id_usuario'];
                            $esActivo  = (($usuario['estado'] ?? '') === 'Activo');
                            $esMisma   = ($idUsr === $idActual);
                            $nombreRol = (string) ($usuario['nombre_rol'] ?? 'Sin rol');
                            ?>
                            <tr data-fila-dato
                                data-estado="<?= esc(strtolower((string) ($usuario['estado'] ?? ''))) ?>"
                                data-busqueda="<?= esc(mb_strtolower(($usuario['nombre_usuario'] ?? '') . ' ' . $nombreRol, 'UTF-8')) ?>">
                                <td>
                                    <strong><?= esc($usuario['nombre_usuario']) ?></strong>
                                    <?php if ($esMisma): ?>
                                        <span class="estado-badge estado-rosa">Sesión actual</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="estado-badge <?= $nombreRol === 'Administrador' ? 'estado-bordo' : 'estado-neutro' ?>">
                                        <?= esc($nombreRol) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="estado-badge <?= $esActivo ? 'estado-ok' : 'estado-error' ?>">
                                        <?= esc($usuario['estado']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="acciones-fila centro">
                                        <a href="<?= base_url('usuarios/editar/' . $idUsr) ?>"
                                           class="btn-taller btn-taller-suave btn-taller-sm"
                                           title="Editar usuario y rol">
                                            <i class="bi bi-pencil"></i> Editar
                                        </a>

                                        <a href="<?= base_url('usuarios/restablecer/' . $idUsr) ?>"
                                           class="btn-taller btn-taller-suave btn-taller-sm"
                                           title="Cambiar contraseña">
                                            <i class="bi bi-key"></i> Contraseña
                                        </a>

                                        <?php if (!$esMisma): ?>
                                            <form action="<?= base_url('usuarios/cambiar-estado/' . $idUsr) ?>"
                                                  method="post"
                                                  class="form-inline-accion"
                                                  data-confirmar="<?= $esActivo ? '¿Desactivar este usuario? Ya no podrá iniciar sesión.' : '¿Activar nuevamente este usuario?' ?>">
                                                <?= csrf_field() ?>
                                                <button type="submit"
                                                        class="btn-taller btn-taller-sm <?= $esActivo ? 'btn-taller-peligro' : 'btn-taller-exito' ?>">
                                                    <i class="bi <?= $esActivo ? 'bi-person-slash' : 'bi-person-check' ?>"></i>
                                                    <?= $esActivo ? 'Desactivar' : 'Activar' ?>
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

            <div class="estado-vacio fila-oculta" data-vacio-para="#tablaUsuarios">
                <i class="bi bi-search"></i>
                <p>No hay usuarios que coincidan con los filtros aplicados.</p>
            </div>
        <?php else: ?>
            <div class="estado-vacio">
                <i class="bi bi-people"></i>
                <p>No se encontraron cuentas de usuario registradas.</p>
            </div>
        <?php endif; ?>
    </section>

<?= view('layouts/_pie') ?>
