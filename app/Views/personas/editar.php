
<?php
$rolAcceso = session()->get('rol');

$esAdministrador = $rolAcceso === 'Administrador';
$esAyudante = $rolAcceso === 'Ayudante';

$tipoActual = $persona['tipo_persona'] ?? 'Fisica';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar persona - Taller de Confección</title>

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

<body class="pagina-nueva-persona pagina-editar-persona">
        <?= view('layouts/_menu') ?>

<div class="contenedor-editar-persona contenedor-nueva-persona">
    <!-- ENCABEZADO -->

    <div class="encabezado-persona">

        <div class="encabezado-persona-texto">

            <span class="etiqueta-persona">
                <i class="bi bi-pencil-square"></i>
                Gestión de personas
            </span>

            <h1>
                <?= $esAyudante ? 'Editar datos de alumna' : 'Editar persona' ?>
            </h1>

            <p>
                Actualice la información del registro y guarde los cambios realizados.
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
                <span>Puede modificar los datos personales y la inscripción de esta alumna.</span>
            </div>
        </div>
    <?php endif; ?>

    <!-- FORMULARIO -->

    <form
        action="<?= base_url('personas/actualizar/' . $persona['id_persona']) ?>"
        method="post"
class="formulario-editar-persona formulario-nueva-persona"    >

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
                    <p>Clasificación actual del registro.</p>
                </div>
            </div>

            <div class="campo-persona campo-tipo-persona">

                <label for="tipo_persona" class="form-label">
                    Clasificación
                </label>

                <?php if ($esAdministrador): ?>

                    <select
                        name="tipo_persona"
                        id="tipo_persona"
                        class="form-select"
                        required
                    >
                        <option
                            value="Fisica"
                            <?= $tipoActual === 'Fisica' ? 'selected' : '' ?>
                        >
                            Persona física
                        </option>

                        <option
                            value="Juridica"
                            <?= $tipoActual === 'Juridica' ? 'selected' : '' ?>
                        >
                            Persona jurídica (empresa)
                        </option>
                    </select>

                <?php else: ?>

                    <input
                        type="text"
                        class="form-control"
                        value="Persona física"
                        disabled
                    >

                <?php endif; ?>

            </div>

        </section>

        <!-- DATOS PERSONA FÍSICA -->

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
                        value="<?= esc($persona['cedula'] ?? '') ?>"
                        placeholder="Ej.: 4567890"
                    >
                </div>

                <div class="campo-persona">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input
                        type="text"
                        name="nombre"
                        id="nombre"
                        class="form-control"
                        value="<?= esc($persona['nombre'] ?? '') ?>"
                        placeholder="Ingrese el nombre"
                    >
                </div>

                <div class="campo-persona">
                    <label for="apellido" class="form-label">Apellido</label>
                    <input
                        type="text"
                        name="apellido"
                        id="apellido"
                        class="form-control"
                        value="<?= esc($persona['apellido'] ?? '') ?>"
                        placeholder="Ingrese el apellido"
                    >
                </div>

            </div>

        </section>

        <!-- DATOS PERSONA JURÍDICA -->

        <?php if ($esAdministrador): ?>

            <section
                id="datosJuridica"
                class="seccion-formulario-persona"
                style="display: none;"
            >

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
                        <label for="razon_social" class="form-label">
                            Razón social
                        </label>
                        <input
                            type="text"
                            name="razon_social"
                            id="razon_social"
                            class="form-control"
                            value="<?= esc($persona['razon_social'] ?? '') ?>"
                            placeholder="Ingrese la razón social de la empresa"
                        >
                    </div>

                    <div class="campo-persona">
                        <label for="ruc" class="form-label">RUC</label>
                        <input
                            type="text"
                            name="ruc"
                            id="ruc"
                            class="form-control"
                            value="<?= esc($persona['ruc'] ?? '') ?>"
                            placeholder="Ej.: 80012345-6"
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
                    <p>Información para comunicarse con la persona o empresa.</p>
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
                        value="<?= esc($persona['telefono'] ?? '') ?>"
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
                        value="<?= esc($persona['direccion'] ?? '') ?>"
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
                    <p>Funciones asignadas dentro del sistema.</p>
                </div>
            </div>

            <div class="contenedor-roles-persona">

                <?php if ($esAdministrador): ?>

                    <div class="opciones-roles-persona">

                        <?php foreach ($roles as $rol): ?>

                            <?php
                            $rolMarcado = false;

                            foreach ($rolesPersona as $rolPersona) {

                                if (
                                    $rolPersona['id_rol'] == $rol['id_rol']
                                ) {
                                    $rolMarcado = true;
                                    break;
                                }

                            }
                            ?>

                            <label
                                class="opcion-rol-persona"
                                for="rol<?= esc($rol['id_rol']) ?>"
                            >

                                <input
                                    class="form-check-input rol-checkbox"
                                    type="checkbox"
                                    name="roles[]"
                                    value="<?= esc($rol['id_rol']) ?>"
                                    data-rol="<?= esc(strtolower($rol['nombre_rol'])) ?>"
                                    id="rol<?= esc($rol['id_rol']) ?>"
                                    <?= $rolMarcado ? 'checked' : '' ?>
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
                        <input
                            type="checkbox"
                            class="form-check-input"
                            checked
                            disabled
                        >
                        <span>Alumna</span>
                    </div>

                    <small class="ayuda-roles-persona">
                        El rol de alumna no puede modificarse desde este acceso.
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
                    <h2>Datos de inscripción</h2>
                    <p>Información del curso al que está vinculada la alumna.</p>
                </div>
            </div>

            <div class="aviso-inscripcion-persona">
                <i class="bi bi-info-circle"></i>
                Revise el curso, la fecha y el estado de la inscripción.
            </div>

            <div class="grid-campos-persona">

                <div class="campo-persona">
                    <label for="id_curso" class="form-label">Curso</label>

                    <select
                        name="id_curso"
                        id="id_curso"
                        class="form-select"
                    >
                        <option value="">Seleccione un curso</option>

                        <?php if (!empty($cursos)): ?>

                            <?php foreach ($cursos as $curso): ?>

                                <option
                                    value="<?= esc($curso['id_curso']) ?>"
                                    <?= (
                                        !empty($inscripcion) &&
                                        $inscripcion['id_curso'] == $curso['id_curso']
                                    ) ? 'selected' : '' ?>
                                >
                                    <?= esc($curso['nombre_curso']) ?>
                                </option>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </select>
                </div>

                <div class="campo-persona">
                    <label for="fecha_inscripcion" class="form-label">
                        Fecha de inscripción
                    </label>

                    <input
                        type="date"
                        name="fecha_inscripcion"
                        id="fecha_inscripcion"
                        class="form-control"
                        value="<?= !empty($inscripcion)
                            ? esc($inscripcion['fecha_inscripcion'])
                            : date('Y-m-d') ?>"
                    >
                </div>

                <div class="campo-persona">
                    <label for="estado_inscripcion" class="form-label">
                        Estado de inscripción
                    </label>

                    <select
                        name="estado_inscripcion"
                        id="estado_inscripcion"
                        class="form-select"
                    >
                        <option
                            value="Activa"
                            <?= (
                                !empty($inscripcion) &&
                                $inscripcion['estado'] === 'Activa'
                            ) ? 'selected' : '' ?>
                        >
                            Activa
                        </option>

                        <option
                            value="Inactiva"
                            <?= (
                                !empty($inscripcion) &&
                                $inscripcion['estado'] === 'Inactiva'
                            ) ? 'selected' : '' ?>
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
                Guardar cambios
            </button>

        </div>

    </form>

</div>

<!-- JAVASCRIPT -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    const esAdministrador = <?= $esAdministrador ? 'true' : 'false' ?>;

    const tipoPersona = document.getElementById('tipo_persona');

    const datosFisica = document.getElementById('datosFisica');
    const datosJuridica = document.getElementById('datosJuridica');

    const cedula = document.getElementById('cedula');
    const nombre = document.getElementById('nombre');
    const apellido = document.getElementById('apellido');

    const razonSocial = document.getElementById('razon_social');
    const ruc = document.getElementById('ruc');

    const roles = document.querySelectorAll('.rol-checkbox');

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

        [cedula, nombre, apellido].forEach(function (campo) {

            campo.disabled = !esFisica;
            campo.required = esFisica;

        });

        razonSocial.disabled = esFisica;
        razonSocial.required = !esFisica;

        ruc.disabled = esFisica;
        ruc.required = false;

        roles.forEach(function (rol) {

            if (rol.dataset.rol === 'alumna') {

                rol.disabled = !esFisica;

                if (!esFisica) {
                    rol.checked = false;
                }

            }

        });

        actualizarInscripcion();
    }

    function actualizarInscripcion() {

        let esAlumna = !esAdministrador;

        roles.forEach(function (rol) {

            if (
                rol.dataset.rol === 'alumna' &&
                rol.checked
            ) {
                esAlumna = true;
            }

        });

        const esPersonaFisica = !esAdministrador ||
            tipoPersona.value === 'Fisica';

        const mostrarInscripcion = esPersonaFisica && esAlumna;

        seccionInscripcion.style.display =
            mostrarInscripcion ? 'block' : 'none';

        if (curso) {
            curso.required = mostrarInscripcion;
        }

        if (fecha) {
            fecha.required = mostrarInscripcion;
        }

        if (!mostrarInscripcion) {

            if (curso) {
                curso.value = '';
            }

            if (fecha) {
                fecha.value = '';
            }

        }

    }

    if (esAdministrador) {

        tipoPersona.addEventListener('change', verificarTipoPersona);

        roles.forEach(function (rol) {
            rol.addEventListener('change', actualizarInscripcion);
        });

        verificarTipoPersona();

    } else {

        actualizarInscripcion();

    }

});
</script>

</body>
</html>
