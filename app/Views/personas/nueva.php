<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nueva persona</title>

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
                        Registrar nueva persona
                    </h4>
                </div>

                <div class="card-body">

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger">
                            <?= esc(session()->getFlashdata('error')) ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('personas/guardar') ?>" method="post">

                        <!-- TIPO DE PERSONA -->

                        <h5 class="mb-3">Tipo de persona</h5>

                        <div class="mb-4">

                            <select
                                name="tipo_persona"
                                id="tipo_persona"
                                class="form-select"
                                required
                            >
                                <option value="Fisica" selected>
                                    Persona física
                                </option>

                                <option value="Juridica">
                                    Persona jurídica (empresa)
                                </option>
                            </select>

                            <div class="form-text">
                                Seleccione si va a registrar una persona o una empresa.
                            </div>

                        </div>

                        <!-- DATOS DE PERSONA FÍSICA -->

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
                                        required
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
                                        required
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
                                        required
                                    >

                                </div>

                            </div>

                        </div>

                        <!-- DATOS DE PERSONA JURÍDICA -->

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
                                        disabled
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
                                        disabled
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
                                >

                            </div>

                        </div>

                        <!-- ROLES -->

                        <h5 class="mb-3">Roles</h5>

                        <div class="mb-4">

                            <div class="border rounded p-3">

                                <?php foreach ($roles as $rol): ?>

                                    <div class="form-check">

                                        <input
                                            class="form-check-input rol-persona"
                                            type="checkbox"
                                            name="roles[]"
                                            value="<?= $rol['id_rol'] ?>"
                                            id="rol<?= $rol['id_rol'] ?>"
                                            data-rol="<?= esc($rol['nombre_rol']) ?>"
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
                            id="seccionInscripcion"
                            class="card border-primary mb-4"
                            style="display: none;"
                        >

                            <div class="card-header bg-primary text-white">

                                <h5 class="mb-0">
                                    Inscripción de alumna
                                </h5>

                            </div>

                            <div class="card-body">

                                <p class="text-muted">
                                    Como esta persona es alumna,
                                    debe ser vinculada a un curso.
                                </p>

                                <div class="mb-3">

                                    <label
                                        for="id_curso"
                                        class="form-label fw-bold"
                                    >
                                        Curso
                                    </label>

                                    <select
                                        name="id_curso"
                                        id="id_curso"
                                        class="form-select"
                                    >

                                        <option value="">
                                            Seleccione un curso
                                        </option>

                                        <?php if (!empty($cursos)): ?>

                                            <?php foreach ($cursos as $curso): ?>

                                                <option
                                                    value="<?= $curso['id_curso'] ?>"
                                                >
                                                    <?= esc($curso['nombre_curso']) ?>
                                                </option>

                                            <?php endforeach; ?>

                                        <?php endif; ?>

                                    </select>

                                </div>

                                <div class="mb-3">

                                    <label
                                        for="fecha_inscripcion"
                                        class="form-label fw-bold"
                                    >
                                        Fecha de inscripción
                                    </label>

                                    <input
                                        type="date"
                                        name="fecha_inscripcion"
                                        id="fecha_inscripcion"
                                        class="form-control"
                                        value="<?= date('Y-m-d') ?>"
                                    >

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Estado de la inscripción
                                    </label>

                                    <select
                                        name="estado_inscripcion"
                                        id="estado_inscripcion"
                                        class="form-select"
                                    >

                                        <option value="Activa" selected>
                                            Activa
                                        </option>

                                        <option value="Inactiva">
                                            Inactiva
                                        </option>

                                    </select>

                                </div>

                            </div>

                        </div>

                        <!-- BOTONES -->

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Guardar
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

        const esFisica = tipoPersona.value === 'Fisica';

        // Mostrar los campos correspondientes

        datosFisica.style.display = esFisica ? 'block' : 'none';
        datosJuridica.style.display = esFisica ? 'none' : 'block';

        // Habilitar o deshabilitar campos

        camposFisicos.forEach(function (campo) {
            campo.disabled = !esFisica;
            campo.required = esFisica;
        });

        razonSocial.disabled = esFisica;
        razonSocial.required = !esFisica;

        ruc.disabled = esFisica;
        ruc.required = false;

        // Las empresas no pueden tener el rol de alumna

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

        let esAlumna = false;

        roles.forEach(function (rol) {

            if (
                rol.checked &&
                rol.dataset.rol.toLowerCase() === 'alumna'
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
        rol.addEventListener('change', verificarAlumna);
    });

    verificarTipoPersona();

});

</script>

</body>
</html>
