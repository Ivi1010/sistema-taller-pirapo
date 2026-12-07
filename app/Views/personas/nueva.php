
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

    <title>Nueva persona - Taller de Confección</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
</head>

<body class="pagina-nueva-persona">
    <?= view('layouts/_menu') ?>

<div class="contenedor-nueva-persona">

    <!-- ENCABEZADO -->

    <div class="encabezado-persona">

        <div class="encabezado-persona-texto">
            <span class="etiqueta-persona">
                <i class="bi bi-person-plus"></i>
                Gestión de personas
            </span>

            <h1>
                <?= $esAyudante ? 'Registrar nueva alumna' : 'Registrar nueva persona' ?>
            </h1>

            <p>
                Complete los datos solicitados para incorporar un nuevo registro al sistema.
            </p>
        </div>

        <a href="<?= base_url('personas') ?>" class="boton-volver-personas">
            <i class="bi bi-arrow-left"></i>
            Volver a personas
        </a>

    </div>

    <?php if ($esAyudante): ?>
        <div class="aviso-ayudante-persona">
            <i class="bi bi-info-circle-fill"></i>
            <div>
                <strong>Acceso de ayudante</strong>
                <span>Puede registrar únicamente alumnas. El rol se asignará automáticamente.</span>
            </div>
        </div>
    <?php endif; ?>

    <!-- FORMULARIO -->

    <form action="<?= base_url('personas/guardar') ?>" method="post" class="formulario-nueva-persona">

        <?= csrf_field() ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alerta-persona alerta-persona-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span><?= esc(session()->getFlashdata('error')) ?></span>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errores')): ?>
            <div class="alerta-persona alerta-persona-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Revisá los siguientes datos:</strong>
                    <ul>
                        <?php foreach (session()->getFlashdata('errores') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <!-- TIPO DE PERSONA -->

        <section class="seccion-formulario-persona">

            <div class="titulo-seccion-persona">
                <div class="icono-seccion-persona">
                    <i class="bi bi-person-vcard"></i>
                </div>
                <div>
                    <h2>Tipo de persona</h2>
                    <p>Indique qué tipo de registro desea crear.</p>
                </div>
            </div>

            <div class="campo-persona campo-tipo-persona">

                <label for="tipo_persona" class="form-label">Clasificación</label>

                <?php if ($esAdministrador): ?>

                    <select
                        name="tipo_persona"
                        id="tipo_persona"
                        class="form-select"
                        required
                    >
                        <option value="Fisica"
                            <?= old('tipo_persona', 'Fisica') === 'Fisica' ? 'selected' : '' ?>>
                            Persona física
                        </option>

                        <option value="Juridica"
                            <?= old('tipo_persona') === 'Juridica' ? 'selected' : '' ?>>
                            Persona jurídica (empresa)
                        </option>
                    </select>

                    <small>Seleccione si va a registrar una persona o una empresa.</small>

                <?php else: ?>

                    <input type="hidden" name="tipo_persona" value="Fisica">

                    <input
                        type="text"
                        class="form-control"
                        value="Persona física"
                        disabled
                    >

                <?php endif; ?>

            </div>

        </section>

        <!-- DATOS DE PERSONA FÍSICA -->

        <section id="datosFisica" class="seccion-formulario-persona">

            <div class="titulo-seccion-persona">
                <div class="icono-seccion-persona">
                    <i class="bi bi-person"></i>
                </div>
                <div>
                    <h2>Datos personales</h2>
                    <p>Información de identificación de la persona.</p>
                </div>
            </div>

            <div class="grid-campos-persona">

                <div class="campo-persona">
                    <label for="cedula" class="form-label">Cédula</label>
                    <input
                        type="text"
                        name="cedula"
                        id="cedula"
                        class="form-control"
                        value="<?= esc(old('cedula')) ?>"
                        placeholder="Ej.: 4567890"
                        required
                    >
                </div>

                <div class="campo-persona">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input
                        type="text"
                        name="nombre"
                        id="nombre"
                        class="form-control"
                        value="<?= esc(old('nombre')) ?>"
                        placeholder="Ingrese el nombre"
                        required
                    >
                </div>

                <div class="campo-persona">
                    <label for="apellido" class="form-label">Apellido</label>
                    <input
                        type="text"
                        name="apellido"
                        id="apellido"
                        class="form-control"
                        value="<?= esc(old('apellido')) ?>"
                        placeholder="Ingrese el apellido"
                        required
                    >
                </div>

            </div>

        </section>

        <!-- DATOS DE PERSONA JURÍDICA -->

        <?php if ($esAdministrador): ?>

            <section id="datosJuridica" class="seccion-formulario-persona" style="display: none;">

                <div class="titulo-seccion-persona">
                    <div class="icono-seccion-persona">
                        <i class="bi bi-building"></i>
                    </div>
                    <div>
                        <h2>Datos de la empresa</h2>
                        <p>Información legal de la persona jurídica.</p>
                    </div>
                </div>

                <div class="grid-campos-persona grid-empresa-persona">

                    <div class="campo-persona">
                        <label for="razon_social" class="form-label">Razón social</label>
                        <input
                            type="text"
                            name="razon_social"
                            id="razon_social"
                            class="form-control"
                            value="<?= esc(old('razon_social')) ?>"
                            placeholder="Ingrese la razón social de la empresa"
                            disabled
                        >
                    </div>

                    <div class="campo-persona">
                        <label for="ruc" class="form-label">RUC</label>
                        <input
                            type="text"
                            name="ruc"
                            id="ruc"
                            class="form-control"
                            value="<?= esc(old('ruc')) ?>"
                            placeholder="Ej.: 80012345-6"
                            disabled
                        >
                    </div>

                </div>

            </section>

        <?php endif; ?>

        <!-- DATOS DE CONTACTO -->

        <section class="seccion-formulario-persona">

            <div class="titulo-seccion-persona">
                <div class="icono-seccion-persona">
                    <i class="bi bi-telephone"></i>
                </div>
                <div>
                    <h2>Datos de contacto</h2>
                    <p>Medios para comunicarse con la persona o empresa.</p>
                </div>
            </div>

            <div class="grid-campos-persona">

                <div class="campo-persona">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input
                        type="text"
                        name="telefono"
                        id="telefono"
                        class="form-control"
                        value="<?= esc(old('telefono')) ?>"
                        placeholder="Ej.: 0981-123-456"
                    >
                </div>

                <div class="campo-persona campo-direccion-persona">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input
                        type="text"
                        name="direccion"
                        id="direccion"
                        class="form-control"
                        value="<?= esc(old('direccion')) ?>"
                        placeholder="Ingrese la dirección completa"
                    >
                </div>

            </div>

        </section>

        <!-- ROLES -->

        <section class="seccion-formulario-persona">

            <div class="titulo-seccion-persona">
                <div class="icono-seccion-persona">
                    <i class="bi bi-person-gear"></i>
                </div>
                <div>
                    <h2>Rol de la persona</h2>
                    <p>Seleccione la función que tendrá dentro del sistema.</p>
                </div>
            </div>

            <div class="contenedor-roles-persona">

                <?php if ($esAdministrador): ?>

                    <div class="opciones-roles-persona">

                        <?php foreach ($roles as $rol): ?>

                            <label class="opcion-rol-persona" for="rol<?= esc($rol['id_rol']) ?>">

                                <input
                                    class="form-check-input rol-persona"
                                    type="checkbox"
                                    name="roles[]"
                                    value="<?= esc($rol['id_rol']) ?>"
                                    id="rol<?= esc($rol['id_rol']) ?>"
                                    data-rol="<?= esc($rol['nombre_rol']) ?>"
                                    <?= in_array(
                                        (string) $rol['id_rol'],
                                        array_map('strval', old('roles', []))
                                    ) ? 'checked' : '' ?>
                                >

                                <span><?= esc($rol['nombre_rol']) ?></span>

                            </label>

                        <?php endforeach; ?>

                    </div>

                    <small class="ayuda-roles-persona">
                        Puede seleccionar uno o más roles, según corresponda.
                    </small>

                <?php else: ?>

                    <div class="opcion-rol-persona rol-fijo-persona">
                        <input type="checkbox" class="form-check-input" checked disabled>
                        <span>Alumna</span>
                    </div>

                    <small class="ayuda-roles-persona">
                        El rol de alumna se asignará automáticamente.
                    </small>

                <?php endif; ?>

            </div>

        </section>

        <!-- INSCRIPCIÓN -->

        <section
            id="seccionInscripcion"
            class="seccion-inscripcion-persona"
            style="<?= $esAyudante ? '' : 'display: none;' ?>"
        >

            <div class="titulo-seccion-persona titulo-inscripcion-persona">
                <div class="icono-seccion-persona">
                    <i class="bi bi-journal-check"></i>
                </div>
                <div>
                    <h2>Inscripción de alumna</h2>
                    <p>Vincule a la alumna con el curso correspondiente.</p>
                </div>
            </div>

            <div class="aviso-inscripcion-persona">
                <i class="bi bi-info-circle"></i>
                La inscripción requiere seleccionar un curso y establecer su fecha.
            </div>

            <div class="grid-campos-persona">

                <div class="campo-persona campo-curso-persona">
                    <label for="id_curso" class="form-label">Curso</label>

                    <select
                        name="id_curso"
                        id="id_curso"
                        class="form-select"
                        required
                    >
                        <option value="">Seleccione un curso</option>

                        <?php if (!empty($cursos)): ?>

                            <?php foreach ($cursos as $curso): ?>

                                <option
                                    value="<?= esc($curso['id_curso']) ?>"
                                    <?= old('id_curso') == $curso['id_curso'] ? 'selected' : '' ?>
                                >
                                    <?= esc($curso['nombre_curso']) ?>
                                </option>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </select>
                </div>

                <div class="campo-persona">
                    <label for="fecha_inscripcion" class="form-label">Fecha de inscripción</label>
                    <input
                        type="date"
                        name="fecha_inscripcion"
                        id="fecha_inscripcion"
                        class="form-control"
                        value="<?= esc(old('fecha_inscripcion', date('Y-m-d'))) ?>"
                        required
                    >
                </div>

                <div class="campo-persona">
                    <label for="estado_inscripcion" class="form-label">Estado de la inscripción</label>

                    <select
                        name="estado_inscripcion"
                        id="estado_inscripcion"
                        class="form-select"
                    >
                        <option
                            value="Activa"
                            <?= old('estado_inscripcion', 'Activa') === 'Activa' ? 'selected' : '' ?>
                        >
                            Activa
                        </option>

                        <option
                            value="Inactiva"
                            <?= old('estado_inscripcion') === 'Inactiva' ? 'selected' : '' ?>
                        >
                            Inactiva
                        </option>
                    </select>
                </div>

            </div>

        </section>

        <!-- BOTONES -->

        <div class="acciones-formulario-persona">

            <a href="<?= base_url('personas') ?>" class="boton-cancelar-persona">
                <i class="bi bi-arrow-left"></i>
                Cancelar
            </a>

            <button type="submit" class="boton-guardar-persona">
                <i class="bi bi-check2-circle"></i>
                Guardar persona
            </button>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const esAdministrador = <?= $esAdministrador ? 'true' : 'false' ?>;

    const tipoPersona = document.getElementById('tipo_persona');
    const datosFisica = document.getElementById('datosFisica');
    const datosJuridica = document.getElementById('datosJuridica');

    const camposFisicos = [
        document.getElementById('cedula'),
        document.getElementById('nombre'),
        document.getElementById('apellido')
    ];

    const razonSocial = document.getElementById('razon_social');
    const ruc = document.getElementById('ruc');

    const roles = document.querySelectorAll('.rol-persona');

    const seccionInscripcion =
        document.getElementById('seccionInscripcion');

    const curso = document.getElementById('id_curso');
    const fecha = document.getElementById('fecha_inscripcion');

    function verificarTipoPersona() {

        if (!esAdministrador) {
            return;
        }

        const esFisica = tipoPersona.value === 'Fisica';

        datosFisica.style.display = esFisica ? 'block' : 'none';
        datosJuridica.style.display = esFisica ? 'none' : 'block';

        camposFisicos.forEach(function (campo) {
            campo.disabled = !esFisica;
            campo.required = esFisica;
        });

        razonSocial.disabled = esFisica;
        razonSocial.required = !esFisica;

        ruc.disabled = esFisica;
        ruc.required = false;

        roles.forEach(function (rol) {

            if (rol.dataset.rol.toLowerCase() === 'alumna') {

                rol.disabled = !esFisica;

                if (!esFisica) {
                    rol.checked = false;
                }

            }

        });

        verificarAlumna();
    }

    function verificarAlumna() {

        let esAlumna = !esAdministrador;

        roles.forEach(function (rol) {

            if (
                rol.checked &&
                rol.dataset.rol.toLowerCase() === 'alumna'
            ) {
                esAlumna = true;
            }

        });

        const esPersonaFisica = !esAdministrador ||
            tipoPersona.value === 'Fisica';

        const mostrarInscripcion = esPersonaFisica && esAlumna;

        seccionInscripcion.style.display =
            mostrarInscripcion ? 'block' : 'none';

        curso.required = mostrarInscripcion;
        fecha.required = mostrarInscripcion;

        if (!mostrarInscripcion) {
            curso.value = '';
            fecha.value = '';
        }
    }

    if (esAdministrador) {

        tipoPersona.addEventListener('change', verificarTipoPersona);

        roles.forEach(function (rol) {
            rol.addEventListener('change', verificarAlumna);
        });

        verificarTipoPersona();

    } else {
        verificarAlumna();
    }

});
</script>

</body>
</html>
