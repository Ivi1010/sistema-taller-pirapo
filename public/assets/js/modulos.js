/**
 * taller-pirapo :: modulos.js
 * Interacciones de los modulos de Personas, Mensualidades, Finanzas (Gastos / Cobros) y Catalogos.
 * Lee configuracion segura desde nodos <script type="application/json"> cuando corresponde.
 */
(function () {
    'use strict';

    function parsearGs(valor) {
        if (window.TallerMoneda) {
            return window.TallerMoneda.parsearGs(valor);
        }
        return parseFloat(String(valor || '').replace(/\./g, '').replace(',', '.'));
    }

    function formatearGs(numero, conPrefijo) {
        if (window.TallerMoneda) {
            return window.TallerMoneda.formatearGs(numero, conPrefijo);
        }
        return (conPrefijo ? 'Gs. ' : '') + Math.round(Number(numero) || 0);
    }

    function leerJson(id) {
        const el = document.getElementById(id);
        if (!el) {
            return null;
        }
        try {
            return JSON.parse(el.textContent || '{}');
        } catch (e) {
            return null;
        }
    }

    /* =========================================================================
       1. PERSONAS (FORMULARIO NUEVA / EDITAR)
       ========================================================================= */
    function inicializarFormularioPersona() {
        const form = document.getElementById('formPersona');
        if (!form) {
            return;
        }

        const selTipo = document.getElementById('tipo_persona');
        const bloqueFisica = document.getElementById('bloquePersonaFisica');
        const bloqueJuridica = document.getElementById('bloquePersonaJuridica');
        const checkboxesRol = Array.from(form.querySelectorAll('.js-rol-checkbox'));
        const hiddenRoles = Array.from(form.querySelectorAll('input[type="hidden"][name="roles[]"]'));
        const bloqueInscripcion = document.getElementById('bloqueInscripcionAlumna');
        const selCurso = document.getElementById('id_curso');
        const inputFecha = document.getElementById('fecha_inscripcion');
        const inputNombre = document.getElementById('nombre');
        const inputApellido = document.getElementById('apellido');
        const inputCedula = document.getElementById('cedula');
        const inputRazon = document.getElementById('razon_social');
        const inputRuc = document.getElementById('ruc');
        const rolAlumnaId = form.getAttribute('data-rol-alumna-id') || '';

        function actualizarTipoPersona() {
            if (!selTipo) {
                return;
            }
            const esJuridica = selTipo.value === 'Juridica';
            if (bloqueFisica) {
                bloqueFisica.hidden = esJuridica;
            }
            if (bloqueJuridica) {
                bloqueJuridica.hidden = !esJuridica;
            }
            if (inputNombre) {
                inputNombre.required = !esJuridica;
            }
            if (inputApellido) {
                inputApellido.required = !esJuridica;
            }
            if (inputCedula) {
                inputCedula.required = !esJuridica;
            }
            if (inputRazon) {
                inputRazon.required = esJuridica;
            }
            if (inputRuc) {
                inputRuc.required = esJuridica;
            }
        }

        function actualizarRoles() {
            let tieneAlumna = false;

            checkboxesRol.forEach(function (chk) {
                const tarjeta = chk.closest('.opcion-rol-card');
                if (tarjeta) {
                    tarjeta.classList.toggle('seleccionada', chk.checked);
                }
                const esAlumna = (chk.dataset.nombreRol || '').toLowerCase() === 'alumna' ||
                    (rolAlumnaId !== '' && String(chk.value) === String(rolAlumnaId));
                if (chk.checked && esAlumna) {
                    tieneAlumna = true;
                }
            });

            if (checkboxesRol.length === 0) {
                hiddenRoles.forEach(function (hid) {
                    if (rolAlumnaId !== '' && String(hid.value) === String(rolAlumnaId)) {
                        tieneAlumna = true;
                    }
                });
            }

            if (bloqueInscripcion) {
                bloqueInscripcion.hidden = !tieneAlumna;
                if (selCurso) {
                    selCurso.required = tieneAlumna;
                }
                if (inputFecha) {
                    inputFecha.required = tieneAlumna;
                }
            }
        }

        if (selTipo) {
            selTipo.addEventListener('change', actualizarTipoPersona);
        }

        checkboxesRol.forEach(function (chk) {
            chk.addEventListener('change', actualizarRoles);
        });

        actualizarTipoPersona();
        actualizarRoles();
    }

    /* =========================================================================
       2. MENSUALIDADES: MODAL DE ANULACION
       ========================================================================= */
    function inicializarModalAnularPago() {
        const modalEl = document.getElementById('modalAnularPago');
        const form = document.getElementById('formAnularPago');
        const spanDetalle = document.getElementById('detalleAnularPago');
        const textareaMotivo = document.getElementById('motivo_anulacion');

        if (!modalEl || !form) {
            return;
        }

        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.js-abrir-anular');
            if (!btn) {
                return;
            }
            const action = btn.getAttribute('data-action') || '';
            const detalle = btn.getAttribute('data-detalle') || '';

            form.setAttribute('action', action);
            if (spanDetalle) {
                spanDetalle.textContent = detalle;
            }
            if (textareaMotivo) {
                textareaMotivo.value = '';
            }
        });
    }

    /* =========================================================================
       3. MENSUALIDADES: REGISTRAR MULTIPLES CUOTAS (TOTAL Y MESES CUBIERTOS)
       ========================================================================= */
    function inicializarRegistroMensualidades() {
        const form = document.getElementById('formRegistrarMensualidades');
        if (!form) {
            return;
        }

        const mesesNombres = {
            2: 'Febrero', 3: 'Marzo', 4: 'Abril', 5: 'Mayo', 6: 'Junio',
            7: 'Julio', 8: 'Agosto', 9: 'Septiembre', 10: 'Octubre', 11: 'Noviembre'
        };
        const MONTO_CUOTA = 10000;

        const selAnio = document.getElementById('anio');
        const selMes = document.getElementById('mes');
        const inputCantidad = document.getElementById('cantidad');
        const textoTotal = document.getElementById('resumenTotalCobro');
        const listaPreview = document.getElementById('listaMesesSeleccionados');
        const badgeCantidad = document.getElementById('cantidadMesesSeleccionados');

        function actualizarResumen() {
            const anioIni = selAnio ? (parseInt(selAnio.value, 10) || new Date().getFullYear()) : new Date().getFullYear();
            const mesIni = selMes ? (parseInt(selMes.value, 10) || 2) : 2;
            const cant = inputCantidad ? Math.max(0, Math.min(30, parseInt(inputCantidad.value, 10) || 0)) : 0;

            const cubiertos = [];
            let mes = mesIni;
            let anio = anioIni;

            for (let i = 0; i < cant; i++) {
                if (mes > 11) {
                    mes = 2;
                    anio++;
                }
                if (mes < 2) {
                    mes = 2;
                }
                cubiertos.push({
                    etiqueta: (mesesNombres[mes] || ('Mes ' + mes)) + ' ' + anio,
                    monto: MONTO_CUOTA
                });
                mes++;
            }

            const total = cubiertos.length * MONTO_CUOTA;
            if (textoTotal) {
                textoTotal.textContent = formatearGs(total, true);
            }
            if (badgeCantidad) {
                badgeCantidad.textContent = String(cubiertos.length);
            }
            if (listaPreview) {
                if (cubiertos.length === 0) {
                    listaPreview.innerHTML = '<li class="texto-suave">Indicá cuántas mensualidades vas a registrar.</li>';
                } else {
                    listaPreview.innerHTML = cubiertos.map(function (item) {
                        return '<li><span>' + item.etiqueta + '</span><strong>' +
                            formatearGs(item.monto, true) + '</strong></li>';
                    }).join('');
                }
            }
        }

        [selAnio, selMes, inputCantidad].forEach(function (ctrl) {
            if (ctrl) {
                ctrl.addEventListener('input', actualizarResumen);
                ctrl.addEventListener('change', actualizarResumen);
            }
        });

        actualizarResumen();
    }

    /* =========================================================================
       4. GASTOS: SALDO DISPONIBLE DEL APORTE MUNICIPAL SELECCIONADO
       ========================================================================= */
    function inicializarFormularioGasto() {
        const form = document.getElementById('formGasto');
        if (!form) {
            return;
        }

        const selAporte = document.getElementById('id_aporte');
        const inputMonto = document.getElementById('monto');
        const textoSaldo = document.getElementById('saldoAporteDisponible');
        const textoRestante = document.getElementById('saldoAporteRestante');

        function actualizarSaldo() {
            if (!selAporte) {
                return;
            }
            const opcion = selAporte.selectedOptions[0];
            const saldo = opcion && opcion.dataset.saldo ? parseFloat(opcion.dataset.saldo) : NaN;
            const monto = inputMonto ? parsearGs(inputMonto.value) : NaN;

            if (textoSaldo) {
                textoSaldo.textContent = Number.isFinite(saldo) ? formatearGs(saldo, true) : '—';
            }

            if (textoRestante) {
                if (Number.isFinite(saldo) && Number.isFinite(monto)) {
                    const restante = saldo - monto;
                    textoRestante.textContent = formatearGs(restante, true);
                    textoRestante.classList.toggle('texto-error', restante < 0);
                } else {
                    textoRestante.textContent = Number.isFinite(saldo) ? formatearGs(saldo, true) : '—';
                    textoRestante.classList.remove('texto-error');
                }
            }

            if (inputMonto) {
                if (Number.isFinite(saldo)) {
                    inputMonto.setAttribute('data-max', String(saldo));
                } else {
                    inputMonto.removeAttribute('data-max');
                }
            }
        }

        if (selAporte) {
            selAporte.addEventListener('change', actualizarSaldo);
        }
        if (inputMonto) {
            inputMonto.addEventListener('input', actualizarSaldo);
        }
        actualizarSaldo();
    }

    /* =========================================================================
       5. CUENTAS POR COBRAR: PROYECCION DE SALDO AL REGISTRAR COBRO
       ========================================================================= */
    function inicializarPagoCuenta() {
        const form = document.getElementById('formPagoCuenta');
        if (!form) {
            return;
        }

        const inputMonto = document.getElementById('monto_pagado');
        const saldoRestante = document.getElementById('saldoCuentaRestante');
        if (!inputMonto) {
            return;
        }

        const saldoActual = parseFloat(inputMonto.getAttribute('data-max') || '0') || 0;

        function actualizar() {
            const pagado = parsearGs(inputMonto.value);
            if (saldoRestante) {
                const queda = Number.isFinite(pagado) ? Math.max(0, saldoActual - pagado) : saldoActual;
                saldoRestante.textContent = formatearGs(queda, true);
            }
        }

        inputMonto.addEventListener('input', actualizar);
        actualizar();
    }

    /* =========================================================================
       6. CATALOGOS DE INVENTARIO (PESTANAS SIN RECARGAR Y ESTADO ACTIVO)
       ========================================================================= */
    function inicializarPestanasCatalogos() {
        const contenedor = document.getElementById('catalogosTabs');
        if (!contenedor) {
            return;
        }

        const botones = Array.from(contenedor.querySelectorAll('.catalogos-pestana[data-tab]'));
        const paneles = Array.from(document.querySelectorAll('.catalogos-panel[data-tab-panel]'));

        function activar(tab) {
            botones.forEach(function (btn) {
                const activo = btn.dataset.tab === tab;
                btn.classList.toggle('activa', activo);
                btn.setAttribute('aria-selected', activo ? 'true' : 'false');
            });
            paneles.forEach(function (panel) {
                panel.classList.toggle('activo', panel.dataset.tabPanel === tab);
            });
        }

        botones.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const tab = btn.dataset.tab;
                activar(tab);
                if (window.history && window.history.replaceState) {
                    const url = new URL(window.location.href);
                    url.searchParams.set('tab', tab);
                    window.history.replaceState(null, '', url.toString());
                }
            });
        });

        const datos = leerJson('datos-catalogos');
        const tabInicial = (datos && datos.tabInicial) || (botones[0] ? botones[0].dataset.tab : '');
        if (tabInicial) {
            activar(tabInicial);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        inicializarFormularioPersona();
        inicializarModalAnularPago();
        inicializarRegistroMensualidades();
        inicializarFormularioGasto();
        inicializarPagoCuenta();
        inicializarPestanasCatalogos();
    });
})();
