
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Personas - Taller de Confección</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        .filtros-personas {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }

        .filtro-btn {
            border: 1px solid #dee2e6;
            background-color: #fff;
            color: #495057;
            padding: 7px 18px;
            border-radius: 20px;
            cursor: pointer;
            transition: 0.2s;
        }

        .filtro-btn:hover {
            background-color: #f1f3f5;
        }

        .filtro-btn.activo {
            background-color: #0d6efd;
            color: white;
            border-color: #0d6efd;
        }

        .dato-secundario {
            display: block;
            font-size: 0.85rem;
            color: #6c757d;
        }
    </style>

</head>

<body>

<div class="container mt-5">

    <!-- ENCABEZADO -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1>Personas</h1>

            <p class="text-muted">
                Gestión de personas registradas
            </p>
        </div>

        <a
            href="<?= base_url('personas/nueva') ?>"
            class="btn btn-primary"
        >
            + Nueva persona
        </a>

    </div>

    <div class="card">

        <div class="card-body">

            <!-- FILTROS -->

            <div class="filtros-personas">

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
                    Alumnas
                </button>

                <button
                    type="button"
                    class="filtro-btn"
                    data-filtro="cliente"
                >
                    Clientes
                </button>

                <button
                    type="button"
                    class="filtro-btn"
                    data-filtro="proveedor"
                >
                    Proveedores
                </button>

            </div>

            <!-- BUSCADOR -->

            <div class="col-md-6 mb-4">

                <label for="buscador" class="form-label">
                    Buscar persona
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        🔎
                    </span>

                    <input
                        type="text"
                        id="buscador"
                        class="form-control"
                        placeholder="Cédula, nombre, razón social o RUC..."
                    >

                </div>

            </div>

            <!-- TABLA -->

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Tipo de persona</th>
                            <th>Identificación</th>
                            <th>Teléfono</th>
                            <th>Dirección</th>
                            <th>Roles</th>
                            <th>Curso</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (!empty($personas)): ?>

                            <?php foreach ($personas as $persona): ?>

                                <?php

                                $rolesPersona = strtolower(
                                    $persona['roles'] ?? ''
                                );

                                $tipoPersona = $persona['tipo_persona'] ?? 'Fisica';

                                $esJuridica = strtolower($tipoPersona) === 'juridica';

                                ?>

                                <tr
                                    class="persona-fila"
                                    data-roles="<?= esc($rolesPersona) ?>"
                                >

                                    <!-- ID -->

                                    <td>
                                        <?= esc($persona['id_persona']) ?>
                                    </td>

                                    <!-- TIPO DE PERSONA -->

                                    <td>

                                        <?php if ($esJuridica): ?>

                                            <span class="badge bg-info text-dark">
                                                Jurídica
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-primary">
                                                Física
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <!-- IDENTIFICACIÓN -->

                                    <td>

                                        <?php if ($esJuridica): ?>

                                            <strong>
                                                <?= esc($persona['razon_social'] ?? '') ?>
                                            </strong>

                                            <span class="dato-secundario">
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

                                            <span class="dato-secundario">
                                                C.I.:
                                                <?= esc($persona['cedula'] ?? 'No registrada') ?>
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <!-- TELÉFONO -->

                                    <td>
                                        <?= esc($persona['telefono'] ?? '') ?>
                                    </td>

                                    <!-- DIRECCIÓN -->

                                    <td>
                                        <?= esc($persona['direccion'] ?? '') ?>
                                    </td>

                                    <!-- ROLES -->

                                    <td>

                                        <?php if (!empty($persona['roles'])): ?>

                                            <?= esc($persona['roles']) ?>

                                        <?php else: ?>

                                            <span class="text-muted">
                                                Sin rol
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <!-- CURSO -->

                                    <td>

                                        <?php if (!empty($persona['nombre_curso'])): ?>

                                            <?= esc($persona['nombre_curso']) ?>

                                        <?php else: ?>

                                            <span class="text-muted">
                                                No corresponde
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <!-- ESTADO -->

                                    <td>

                                        <?php if (!empty($persona['estado_inscripcion'])): ?>

                                            <?php if ($persona['estado_inscripcion'] === 'Activa'): ?>

                                                <span class="badge bg-success">
                                                    Activa
                                                </span>

                                            <?php else: ?>

                                                <span class="badge bg-secondary">
                                                    Inactiva
                                                </span>

                                            <?php endif; ?>

                                        <?php else: ?>

                                            <span class="text-muted">
                                                No corresponde
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <!-- ACCIONES -->

                                    <td>

                                        <a
                                            href="<?= base_url('personas/editar/' . $persona['id_persona']) ?>"
                                            class="btn btn-sm btn-warning mb-1"
                                        >
                                            Editar
                                        </a>

                                        <a
                                            href="<?= base_url('personas/eliminar/' . $persona['id_persona']) ?>"
                                            class="btn btn-sm btn-danger mb-1"
                                            onclick="return confirm('¿Está segura de que desea eliminar esta persona?')"
                                        >
                                            Eliminar
                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                            <!-- SIN RESULTADOS DE BÚSQUEDA -->

                            <tr id="sinResultados" style="display: none;">

                                <td colspan="9" class="text-center text-muted">
                                    No se encontraron personas con esos criterios.
                                </td>

                            </tr>

                        <?php else: ?>

                            <tr>

                                <td colspan="9" class="text-center text-muted">
                                    No hay personas registradas.
                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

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

buscador.addEventListener('input', function () {

    aplicarFiltros();

});


/*
|--------------------------------------------------------------------------
| FUNCIÓN PRINCIPAL DE FILTRADO
|--------------------------------------------------------------------------
*/

function aplicarFiltros() {

    const texto = buscador.value.toLowerCase().trim();

    let cantidadVisible = 0;

    filas.forEach(function (fila) {

        const contenido = fila.textContent.toLowerCase();

        const roles = fila.dataset.roles || '';

        let coincideCategoria = false;


        // Comprobar categoría

        if (filtroActual === 'todas') {

            coincideCategoria = true;

        } else if (filtroActual === 'alumna') {

            coincideCategoria = roles.includes('alumna');

        } else if (filtroActual === 'cliente') {

            coincideCategoria = roles.includes('cliente');

        } else if (filtroActual === 'proveedor') {

            coincideCategoria = roles.includes('proveedor');

        }


        // Comprobar búsqueda

        const coincideBusqueda = contenido.includes(texto);


        // Mostrar u ocultar fila

        if (coincideCategoria && coincideBusqueda) {

            fila.style.display = '';

            cantidadVisible++;

        } else {

            fila.style.display = 'none';

        }

    });


    // Mostrar mensaje cuando no hay coincidencias

    if (sinResultados) {

        sinResultados.style.display =
            cantidadVisible === 0 ? '' : 'none';

    }

}

</script>

</body>

</html>
