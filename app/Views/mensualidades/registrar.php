
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrar pago de mensualidades</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/estilos.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <?= view('layouts/_barra_superior') ?>
    <?= view('layouts/_menu') ?>

<div class="pagina-registro-varios">

    <!-- ENCABEZADO -->
    <div class="encabezado-registro-varios">

        <div class="icono-encabezado-varios">
            <i class="bi bi-calendar2-check"></i>
        </div>

        <div>
            <span class="etiqueta-registro-varios">GESTIÓN ACADÉMICA</span>
            <h1>Registrar pago de mensualidades</h1>
            <p>Registrá uno o varios meses en un solo pago</p>
        </div>

    </div>


    <!-- ERROR -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alerta-error-varios">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span><?= esc(session()->getFlashdata('error')) ?></span>
        </div>
    <?php endif; ?>


    <!-- TARJETA PRINCIPAL -->
    <div class="tarjeta-registro-varios">

        <div class="cabecera-registro-varios">

            <div>
                <h2>Información del pago</h2>
                <p>Completá los datos para registrar las mensualidades</p>
            </div>

            <div class="icono-tarjeta-varios">
                <i class="bi bi-receipt"></i>
            </div>

        </div>


        <!-- DATOS DE LA ALUMNA -->
        <div class="datos-alumna-varios">

            <div class="avatar-alumna-varios">
                <i class="bi bi-person-fill"></i>
            </div>

            <div class="informacion-alumna-varios">

                <span>ALUMNA</span>

                <h3>
                    <?= esc(
                        $alumna['nombre'] . ' ' .
                        $alumna['apellido']
                    ) ?>
                </h3>

                <p>
                    <i class="bi bi-mortarboard"></i>
                    <?= esc($alumna['nombre_curso']) ?>
                </p>

            </div>

            <div class="estado-inscripcion-varios">
                <i class="bi bi-check-circle-fill"></i>
                Inscripción seleccionada
            </div>

        </div>


        <!-- FORMULARIO -->
        <form
            action="<?= base_url('mensualidades/guardar-varios') ?>"
            method="post"
            id="formPago"
        >

            <?= csrf_field() ?>

            <input
                type="hidden"
                name="id_inscripcion"
                value="<?= esc($alumna['id_inscripcion']) ?>"
            >


            <div class="contenido-registro-varios">

                <div class="titulo-seccion-varios">
                    <i class="bi bi-calendar-range"></i>

                    <div>
                        <h3>Período de las mensualidades</h3>
                        <p>Seleccioná desde qué período comenzará el registro</p>
                    </div>
                </div>


                <div class="campos-registro-varios">

                    <!-- AÑO -->
                    <div class="campo-registro-varios">

                        <label for="anio">
                            <i class="bi bi-calendar3"></i>
                            Año inicial
                            <span>*</span>
                        </label>

                        <?php $anioActual = date('Y'); ?>

                        <select name="anio" id="anio" required>

                            <option value="">Seleccionar año</option>

                            <?php for (
                                $anio = $anioActual;
                                $anio <= $anioActual + 3;
                                $anio++
                            ): ?>

                                <option
                                    value="<?= $anio ?>"
                                    <?= $anio == $anioActual ? 'selected' : '' ?>
                                >
                                    <?= $anio ?>
                                </option>

                            <?php endfor; ?>

                        </select>

                        <small>Año desde el cual comenzará el pago.</small>

                    </div>


                    <!-- MES -->
                    <div class="campo-registro-varios">

                        <label for="mes">
                            <i class="bi bi-calendar-month"></i>
                            Mes inicial
                            <span>*</span>
                        </label>

                        <select name="mes" id="mes" required>

                            <option value="">Seleccionar mes</option>

                            <option value="2">Febrero</option>
                            <option value="3">Marzo</option>
                            <option value="4">Abril</option>
                            <option value="5">Mayo</option>
                            <option value="6">Junio</option>
                            <option value="7">Julio</option>
                            <option value="8">Agosto</option>
                            <option value="9">Septiembre</option>
                            <option value="10">Octubre</option>
                            <option value="11">Noviembre</option>

                        </select>

                        <small>El período académico comprende de febrero a noviembre.</small>

                    </div>


                    <!-- CANTIDAD -->
                    <div class="campo-registro-varios campo-cantidad-varios">

                        <label for="cantidad">
                            <i class="bi bi-collection"></i>
                            Cantidad de meses
                            <span>*</span>
                        </label>

                        <input
                            type="number"
                            name="cantidad"
                            id="cantidad"
                            min="1"
                            max="30"
                            value="1"
                            required
                        >

                        <small>
                            Podés registrar desde 1 hasta 30 mensualidades.
                        </small>

                    </div>

                </div>


                <!-- RESUMEN -->
                <div class="resumen-pago-varios">

                    <div class="encabezado-resumen-varios">
                        <div class="icono-resumen-varios">
                            <i class="bi bi-calculator"></i>
                        </div>

                        <div>
                            <h3>Resumen del pago</h3>
                            <p>Importe calculado según la cantidad de meses</p>
                        </div>
                    </div>


                    <div class="datos-resumen-varios">

                        <div class="dato-resumen-varios">
                            <span>Meses a pagar</span>
                            <strong id="cantidadResumen">1</strong>
                        </div>

                        <div class="dato-resumen-varios">
                            <span>Precio por mes</span>
                            <strong>Gs. 10.000</strong>
                        </div>

                    </div>


                    <div class="total-resumen-varios">

                        <span>Total a pagar</span>

                        <strong id="total">
                            Gs. 10.000
                        </strong>

                    </div>

                </div>


                <!-- VISTA PREVIA -->
                <div class="vista-previa-varios">

                    <div class="encabezado-vista-previa">
                        <div class="icono-vista-previa">
                            <i class="bi bi-list-check"></i>
                        </div>

                        <div>
                            <h3>Meses que se registrarán</h3>
                            <p>Vista previa de los períodos incluidos en el pago</p>
                        </div>
                    </div>


                    <ul id="listaMeses" class="lista-meses-varios">
                        <li>Seleccione el año y mes inicial.</li>
                    </ul>

                </div>


                <!-- FECHA DE PAGO -->
                <div class="campo-registro-varios campo-fecha-varios">

                    <label for="fecha_pago">
                        <i class="bi bi-calendar-event"></i>
                        Fecha de pago
                        <span>*</span>
                    </label>

                    <input
                        type="date"
                        name="fecha_pago"
                        id="fecha_pago"
                        value="<?= date('Y-m-d') ?>"
                        required
                    >

                    <small>
                        Indicá la fecha en que la alumna realizó el pago.
                        La fecha de vencimiento se calcula automáticamente.
                    </small>

                </div>

            </div>


            <!-- AVISO -->
            <div class="aviso-registro-varios">
                <i class="bi bi-info-circle"></i>
                <p>
                    Verificá los períodos seleccionados y el total antes de confirmar
                    el registro del pago.
                </p>
            </div>


            <!-- BOTONES -->
            <div class="acciones-registro-varios">

                <a
                    href="<?= base_url(
                        'mensualidades/alumna/' .
                        $alumna['id_inscripcion']
                    ) ?>"
                    class="boton-cancelar-varios"
                >
                    <i class="bi bi-arrow-left"></i>
                    Cancelar
                </a>

                <button type="submit" class="boton-guardar-varios">
                    <i class="bi bi-check-circle"></i>
                    Registrar pago
                </button>

            </div>

        </form>

    </div>


    <div class="pie-registro-varios">
        <i class="bi bi-shield-check"></i>
        Revisá la información antes de guardar el registro.
    </div>

</div>


<!-- JAVASCRIPT -->
<script>

const precioMensualidad = 10000;

const anio = document.getElementById('anio');
const mes = document.getElementById('mes');
const cantidad = document.getElementById('cantidad');

const cantidadResumen = document.getElementById('cantidadResumen');
const total = document.getElementById('total');
const listaMeses = document.getElementById('listaMeses');


const nombresMeses = {
    2: 'Febrero',
    3: 'Marzo',
    4: 'Abril',
    5: 'Mayo',
    6: 'Junio',
    7: 'Julio',
    8: 'Agosto',
    9: 'Septiembre',
    10: 'Octubre',
    11: 'Noviembre'
};


const mesesAcademicos = [
    2, 3, 4, 5, 6, 7, 8, 9, 10, 11
];


function actualizarResumen()
{
    let cantidadMeses = parseInt(cantidad.value) || 0;

    // CALCULAR TOTAL
    let totalPagar = cantidadMeses * precioMensualidad;

    cantidadResumen.textContent = cantidadMeses;

    total.textContent =
        'Gs. ' + totalPagar.toLocaleString('es-PY');


    // OBTENER AÑO Y MES
    let anioSeleccionado = parseInt(anio.value);
    let mesSeleccionado = parseInt(mes.value);

    listaMeses.innerHTML = '';


    if (
        !anioSeleccionado ||
        !mesSeleccionado ||
        cantidadMeses < 1 ||
        cantidadMeses > 30
    ) {

        const li = document.createElement('li');

        li.textContent = 'Seleccione el año, mes y una cantidad válida.';

        listaMeses.appendChild(li);

        return;
    }


    // BUSCAR POSICIÓN DEL MES
    let posicion = mesesAcademicos.indexOf(mesSeleccionado);

    if (posicion === -1) {

        const li = document.createElement('li');

        li.textContent = 'Seleccione un mes académico válido.';

        listaMeses.appendChild(li);

        return;
    }


    let anioActual = anioSeleccionado;


    // GENERAR LISTA DE MESES
    for (let i = 0; i < cantidadMeses; i++) {

        let mesActual = mesesAcademicos[posicion];

        const li = document.createElement('li');

        li.innerHTML =
            '<i class="bi bi-check-circle-fill"></i>' +
            '<span>' + nombresMeses[mesActual] + ' ' + anioActual + '</span>';

        listaMeses.appendChild(li);

        posicion++;


        // DESPUÉS DE NOVIEMBRE PASA A FEBRERO DEL SIGUIENTE AÑO
        if (posicion >= mesesAcademicos.length) {

            posicion = 0;

            anioActual++;

        }

    }

}


// ACTUALIZAR AL CAMBIAR LOS DATOS
anio.addEventListener('change', actualizarResumen);
mes.addEventListener('change', actualizarResumen);
cantidad.addEventListener('input', actualizarResumen);


// VALIDAR CANTIDAD ANTES DE ENVIAR
document.getElementById('formPago').addEventListener('submit', function(event) {

    const cantidadIngresada = parseInt(cantidad.value);

    if (
        !Number.isInteger(cantidadIngresada) ||
        cantidadIngresada < 1 ||
        cantidadIngresada > 30
    ) {

        event.preventDefault();

        alert('La cantidad de meses debe estar entre 1 y 30.');

        cantidad.focus();

    }

});


// MOSTRAR RESUMEN AL CARGAR
actualizarResumen();

</script>

</body>
</html>
