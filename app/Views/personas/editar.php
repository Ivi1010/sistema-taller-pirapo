
<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar persona</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow">

                <div class="card-header">

                    <h4 class="mb-0">
                        Editar persona
                    </h4>

                </div>

                <div class="card-body">

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger">
                            <?= esc(session()->getFlashdata('error')) ?>
                        </div>
                    <?php endif; ?>

                    <form
                        action="<?= base_url('personas/actualizar/' . $persona['id_persona']) ?>"
                        method="post"
                    >

                        <!-- TIPO DE PERSONA -->

                        <h5 class="mb-3">Tipo de persona</h5>

                        <div class="mb-4">

                            <select
                                name="tipo_persona"
                                id="tipo_persona"
                                class="form-select"
                                required
                            >

                                <option
                                    value="Fisica"
                                    <?= ($persona['tipo_persona'] ?? 'Fisica') === 'Fisica' ? 'selected' : '' ?>
                                >
                                    Persona física
                                </option>

                                <option
                                    value="Juridica"
                                    <?= ($persona['tipo_persona'] ?? '') === 'Juridica' ? 'selected' : '' ?>
                                >
                                    Persona jurídica (empresa)
                                </option>

                            </select>

                        </div>

                        <!-- DATOS PERSONA FÍSICA -->

                        <div id="datosFisica">

                            <h5 class="mb-3">Datos personales</h5>

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Cédula
                                    </label>

                                    <input
                                        type="text"
                                        name="cedula"
                                        id="cedula"
                                        class="form-control"
                                        value="<?= esc($persona['cedula'] ?? '') ?>"
                                    >

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Nombre
                                    </label>

                                    <input
                                        type="text"
                                        name="nombre"
                                        id="nombre"
                                        class="form-control"
                                        value="<?= esc($persona['nombre'] ?? '') ?>"
                                    >

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Apellido
                                    </label>

                                    <input
                                        type="text"
                                        name="apellido"
                                        id="apellido"
                                        class="form-control"
                                        value="<?= esc($persona['apellido'] ?? '') ?>"
                                    >

                                </div>

                            </div>

                        </div>

                        <!-- DATOS PERSONA JURÍDICA -->

                        <div id="datosJuridica" style="display: none;">

                            <h5 class="mb-3">Datos de la empresa</h5>

                            <div class="row">

                                <div class="col-md-8 mb-3">

                                    <label class="form-label">
                                        Razón social
                                    </label>

                                    <input
                                        type="text"
                                        name="razon_social"
                                        id="razon_social"
                                        class="form-control"
                                        value="<?= esc($persona['razon_social'] ?? '') ?>"
                                    >

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        RUC
                                    </label>

                                    <input
                                        type="text"
                                        name="ruc"
                                        id="ruc"
                                        class="form-control"
                                        value="<?= esc($persona['ruc'] ?? '') ?>"
                                    >

                                </div>

                            </div>

                        </div>

                        <!-- DATOS DE CONTACTO -->

                        <h5 class="mb-3 mt-2">Datos de contacto</h5>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Teléfono
                                </label>

                                <input
                                    type="text"
                                    name="telefono"
                                    class="form-control"
                                    value="<?= esc($persona['telefono'] ?? '') ?>"
                                >

                            </div>

                            <div class="col-12 mb-3">

                                <label class="form-label">
                                    Dirección
                                </label>

                                <input
                                    type="text"
                                    name="direccion"
                                    class="form-control"
                                    value="<?= esc($persona['direccion'] ?? '') ?>"
                                >

                            </div>

                        </div>

                        <!-- ROLES -->

                        <h5 class="mb-3">Roles</h5>

                        <div class="mb-4">

                            <div class="border rounded p-3">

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

                                    <div class="form-check">

                                        <input
                                            class="form-check-input rol-checkbox"
                                            type="checkbox"
                                            name="roles[]"
                                            value="<?= $rol['id_rol'] ?>"
                                            data-rol="<?= strtolower(esc($rol['nombre_rol'])) ?>"
                                            id="rol<?= $rol['id_rol'] ?>"
                                            <?= $rolMarcado ? 'checked' : '' ?>
                                        >

                                        <label
                                            class="form-check-label"
                                            for="rol<?= $rol['id_rol'] ?>"
                                        >
                                            <?= esc($rol['nombre_rol']) ?>
                                        </label>

                                    </div>

                                <?php endforeach; ?>

                            </div>

                        </div>

                        <!-- INSCRIPCIÓN -->

                        <div
                            class="col-12 mb-4"
                            id="seccionInscripcion"
                            style="display: none;"
                        >

                            <div class="card border-primary">

                                <div class="card-header bg-primary text-white">

                                    <strong>
                                        Datos de inscripción
                                    </strong>

                                </div>

                                <div class="card-body">

                                    <div class="row">

                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Curso
                                            </label>

                                            <select
                                                name="id_curso"
                                                id="id_curso"
                                                class="form-select"
                                            >

                                                <option value="">
                                                    Seleccionar curso
                                                </option>

                                                <?php foreach ($cursos as $curso): ?>

                                                    <option
                                                        value="<?= $curso['id_curso'] ?>"
                                                        <?= (
                                                            !empty($inscripcion) &&
                                                            $inscripcion['id_curso'] == $curso['id_curso']
                                                        ) ? 'selected' : '' ?>
                                                    >
                                                        <?= esc($curso['nombre_curso']) ?>
                                                    </option>

                                                <?php endforeach; ?>

                                            </select>

                                        </div>

                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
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

                                        <div class="col-md-6 mb-3">

                                            <label class="form-label">
                                                Estado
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

                                </div>

                            </div>

                        </div>

                        <!-- BOTONES -->

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Guardar cambios
                            </button>

                            <a
                                href="<?= base_url('personas') ?>"
                                class="btn btn-secondary"
                            >
                                Cancelar
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- JAVASCRIPT -->

<script>

document.addEventListener('DOMContentLoaded', function () {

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

        const esFisica = tipoPersona.value === 'Fisica';

        datosFisica.style.display = esFisica ? 'block' : 'none';
        datosJuridica.style.display = esFisica ? 'none' : 'block';

        // Campos de persona física

        [cedula, nombre, apellido].forEach(function (campo) {
            campo.disabled = !esFisica;
            campo.required = esFisica;
        });

        // Campos de persona jurídica

        razonSocial.disabled = esFisica;
        razonSocial.required = !esFisica;

        ruc.disabled = esFisica;
        ruc.required = false;

        // Control del rol Alumna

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

        let esAlumna = false;

        roles.forEach(function (rol) {

            if (
                rol.dataset.rol === 'alumna' &&
                rol.checked
            ) {
                esAlumna = true;
            }

        });

        const mostrarInscripcion =
            tipoPersona.value === 'Fisica' && esAlumna;

        seccionInscripcion.style.display =
            mostrarInscripcion ? 'block' : 'none';

        curso.required = mostrarInscripcion;
        fecha.required = mostrarInscripcion;

        if (!mostrarInscripcion) {
            curso.value = '';
            fecha.value = '';
        }

    }

    tipoPersona.addEventListener('change', verificarTipoPersona);

    roles.forEach(function (rol) {

        rol.addEventListener('change', actualizarInscripcion);

    });

    verificarTipoPersona();

});

</script>

</body>
</html>
