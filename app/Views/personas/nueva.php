<?php
$roles              = $roles ?? [];
$cursos             = $cursos ?? [];
$rolUsuario         = (string) (session()->get('rol') ?? '');
$esAdmin            = ($rolUsuario === 'Administrador');
$esEncargadaAlumnas = ($rolUsuario === 'Encargada de Alumnas');
$esEncargadaVentas  = ($rolUsuario === 'Encargada de Ventas');
$puedeElegirTipo    = ($esAdmin || $esEncargadaVentas);
$rolAlumnaId        = '';
foreach ($roles as $r) {
    if (strtolower((string) $r['nombre_rol']) === 'alumna') {
        $rolAlumnaId = (string) $r['id_rol'];
        break;
    }
}
$rolesDefault = !$esAdmin && count($roles) === 1 ? [(string) $roles[0]['id_rol']] : [];
$rolesOld     = (array) (old('roles') ?? $rolesDefault);
$tipoOld      = old('tipo_persona', 'Fisica');

$tituloPag    = $esAdmin ? 'Nueva persona' : ($esEncargadaVentas ? 'Registrar cliente' : 'Registrar alumna');
$subtituloPag = $esAdmin
    ? 'Completá los datos personales, asigná el rol correspondiente y, si es alumna, seleccioná su nivel de curso.'
    : ($esEncargadaVentas
        ? 'Completá los datos del cliente (persona física o empresa) para habilitar sus compras.'
        : 'Completá los datos de la alumna y seleccioná el nivel de curso al que ingresa.');
?>
<?= view('layouts/_head', ['titulo' => $tituloPag]) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo"><?= $esEncargadaVentas ? 'Comercio y Ventas' : 'Taller y Formación' ?></span>
            <h1><?= esc($tituloPag === 'Nueva persona' ? 'Registrar nueva persona' : ($esEncargadaVentas ? 'Registrar nuevo cliente' : 'Registrar nueva alumna')) ?></h1>
            <p><?= esc($subtituloPag) ?></p>
        </div>

        <div class="acciones-encabezado">
            <a href="<?= base_url('personas') ?>" class="btn-taller btn-taller-suave">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <section class="tarjeta-sistema">
        <form action="<?= base_url('personas/guardar') ?>"
              method="post"
              id="formPersona"
              data-rol-alumna-id="<?= esc($rolAlumnaId) ?>">
            <?= csrf_field() ?>

            <div class="tarjeta-cabecera">
                <div class="tarjeta-icono"><i class="bi bi-person-vcard"></i></div>
                <div>
                    <h2>Identificación</h2>
                    <p>Podés registrar personas físicas o empresas proveedoras/clientes.</p>
                </div>
            </div>

            <div class="grid-formulario mb-4">
                <div class="campo-grupo campo-grupo-completo">
                    <label for="tipo_persona">Tipo de persona <span class="requerido">*</span></label>
                    <?php if ($puedeElegirTipo): ?>
                        <select id="tipo_persona" name="tipo_persona" required>
                            <option value="Fisica" <?= $tipoOld === 'Fisica' ? 'selected' : '' ?>>Persona Física</option>
                            <option value="Juridica" <?= $tipoOld === 'Juridica' ? 'selected' : '' ?>>Persona Jurídica (Empresa)</option>
                        </select>
                    <?php else: ?>
                        <input type="hidden" id="tipo_persona" name="tipo_persona" value="Fisica">
                        <input type="text" value="Persona Física" readonly>
                    <?php endif; ?>
                </div>
            </div>

            <div id="bloquePersonaFisica" class="grid-formulario mb-4">
                <div class="campo-grupo">
                    <label for="nombre">Nombre <span class="requerido">*</span></label>
                    <input type="text" id="nombre" name="nombre" value="<?= esc(old('nombre')) ?>" maxlength="100" required>
                </div>

                <div class="campo-grupo">
                    <label for="apellido">Apellido <span class="requerido">*</span></label>
                    <input type="text" id="apellido" name="apellido" value="<?= esc(old('apellido')) ?>" maxlength="100" required>
                </div>

                <div class="campo-grupo">
                    <label for="cedula">Cédula de identidad <span class="requerido">*</span></label>
                    <input type="text" id="cedula" name="cedula" value="<?= esc(old('cedula')) ?>" maxlength="30" placeholder="Ej.: 4.567.890" required>
                </div>
            </div>

            <div id="bloquePersonaJuridica" class="grid-formulario mb-4" hidden>
                <div class="campo-grupo">
                    <label for="razon_social">Razón social <span class="requerido">*</span></label>
                    <input type="text" id="razon_social" name="razon_social" value="<?= esc(old('razon_social')) ?>" maxlength="150">
                </div>

                <div class="campo-grupo">
                    <label for="ruc">RUC <span class="requerido">*</span></label>
                    <input type="text" id="ruc" name="ruc" value="<?= esc(old('ruc')) ?>" maxlength="30" placeholder="Ej.: 80012345-6">
                </div>
            </div>

            <div class="grid-formulario mb-4">
                <div class="campo-grupo">
                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" value="<?= esc(old('telefono')) ?>" maxlength="30" placeholder="Ej.: 0981 000 000">
                </div>

                <div class="campo-grupo">
                    <label for="direccion">Dirección</label>
                    <input type="text" id="direccion" name="direccion" value="<?= esc(old('direccion')) ?>" maxlength="200" placeholder="Barrio, calle o referencia">
                </div>
            </div>

            <div class="mb-4">
                <h3 class="subtitulo-bloque">Roles en el taller <span class="requerido">*</span></h3>
                <div class="opciones-roles">
                    <?php foreach ($roles as $rol): ?>
                        <?php
                        $idRol  = (string) $rol['id_rol'];
                        $checked = in_array($idRol, array_map('strval', $rolesOld), true);
                        ?>
                        <label class="opcion-rol-card <?= $checked ? 'seleccionada' : '' ?>">
                            <input type="checkbox"
                                   class="js-rol-checkbox"
                                   name="roles[]"
                                   value="<?= esc($idRol) ?>"
                                   data-nombre-rol="<?= esc($rol['nombre_rol']) ?>"
                                   <?= $checked ? 'checked' : '' ?>>
                            <span><?= esc($rol['nombre_rol']) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div id="bloqueInscripcionAlumna" class="tarjeta-interna mb-4" hidden>
                <h3 class="subtitulo-bloque"><i class="bi bi-layers"></i> Nivel de curso de la alumna</h3>
                <div class="grid-formulario">
                    <div class="campo-grupo">
                        <label for="id_curso">Nivel de curso <span class="requerido">*</span></label>
                        <select id="id_curso" name="id_curso">
                            <option value="">Seleccionar nivel de curso...</option>
                            <?php foreach ($cursos as $curso): ?>
                                <option value="<?= esc($curso['id_curso']) ?>"
                                    <?= (string) old('id_curso') === (string) $curso['id_curso'] ? 'selected' : '' ?>>
                                    <?= esc($curso['nombre_curso']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="campo-grupo">
                        <label for="fecha_inscripcion">Fecha de inscripción <span class="requerido">*</span></label>
                        <input type="date"
                               id="fecha_inscripcion"
                               name="fecha_inscripcion"
                               value="<?= esc(old('fecha_inscripcion', date('Y-m-d'))) ?>">
                    </div>
                </div>
            </div>

            <div class="barra-acciones-form">
                <a href="<?= base_url('personas') ?>" class="btn-taller btn-taller-suave">Cancelar</a>
                <button type="submit" class="btn-taller btn-taller-primario">
                    <i class="bi bi-check-circle"></i> Guardar registro
                </button>
            </div>
        </form>
    </section>

<?= view('layouts/_pie', ['extraJs' => ['assets/js/modulos.js']]) ?>
