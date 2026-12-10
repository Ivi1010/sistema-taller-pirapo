/**
 * taller-pirapo :: app.js
 * Nucleo JavaScript global del Sistema de Gestion — Taller de Confeccion Pirapo.
 *
 * Responsabilidades:
 *  1. Utilidades de moneda Guaranies (window.TallerMoneda): parseo y formateo con puntos de miles.
 *  2. Selectores escribibles (window.TallerSelects) con Tom Select y sincronizacion dinamica.
 *  3. Control del menu lateral adaptable (sidebar + overlay + Escape).
 *  4. Confirmaciones declarativas ([data-confirmar]), impresion ([data-imprimir]), auto-envio ([data-auto-submit]).
 *  5. Visibilidad de contrasenas (.js-toggle-password).
 *  6. Busqueda y filtrado generico de tablas ([data-tabla-buscar], [data-filtro-tabla]).
 *  7. Validacion accesible en cliente para formularios del sistema.
 */
(function () {
    'use strict';

    /* =========================================================================
       1. UTILIDADES DE MONEDA GUARANIES (Gs.)
       ========================================================================= */
    function parsearGs(valor) {
        if (typeof valor === 'number') {
            return Number.isFinite(valor) ? valor : NaN;
        }
        if (valor === null || valor === undefined) {
            return NaN;
        }

        let texto = String(valor).trim();
        if (texto === '') {
            return NaN;
        }

        texto = texto.replace(/^(gs\.?|₲)\s*/i, '').replace(/\s+/g, '');

        if (/^-?\d{1,3}(\.\d{3})+$/.test(texto)) {
            return parseFloat(texto.replace(/\./g, ''));
        }
        if (/^-?\d{1,3}(\.\d{3})*,\d+$/.test(texto)) {
            return parseFloat(texto.replace(/\./g, '').replace(',', '.'));
        }
        if (/^-?\d+,\d+$/.test(texto)) {
            return parseFloat(texto.replace(',', '.'));
        }
        if (/^-?\d+(\.\d{1,2})?$/.test(texto)) {
            return parseFloat(texto);
        }

        const limpio = texto.replace(/\./g, '').replace(',', '.');
        const numero = Number(limpio);
        return Number.isFinite(numero) ? numero : NaN;
    }

    function formatearGs(numero, conPrefijo) {
        const valor = typeof numero === 'number' ? numero : parsearGs(numero);
        if (!Number.isFinite(valor)) {
            return conPrefijo ? 'Gs. 0' : '0';
        }
        const redondeado = Math.round(valor);
        const signo = redondeado < 0 ? '-' : '';
        const texto = Math.abs(redondeado)
            .toString()
            .replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        return (conPrefijo ? 'Gs. ' : '') + signo + texto;
    }

    function aplicarFormatoInputGs(input) {
        if (!input) {
            return;
        }
        const raw = String(input.value || '');
        const digitosAntes = raw.slice(0, input.selectionStart || 0).replace(/\D/g, '').length;
        const soloDigitos = raw.replace(/\D/g, '');

        if (soloDigitos === '') {
            input.value = '';
            return;
        }

        const normalizado = soloDigitos.replace(/^0+(?=\d)/, '');
        const formateado = normalizado.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

        if (input.value === formateado) {
            return;
        }

        input.value = formateado;

        if (document.activeElement === input && typeof input.setSelectionRange === 'function') {
            let digitosVistos = 0;
            let nuevaPos = formateado.length;
            for (let i = 0; i < formateado.length; i++) {
                if (/\d/.test(formateado[i])) {
                    digitosVistos++;
                }
                if (digitosVistos >= digitosAntes) {
                    nuevaPos = digitosAntes === 0 ? 0 : i + 1;
                    break;
                }
            }
            try {
                input.setSelectionRange(nuevaPos, nuevaPos);
            } catch (e) {
                // Algunos navegadores ignoran setSelectionRange
            }
        }
    }

    function inicializarInputsMoneda(raiz) {
        const contenedor = raiz || document;
        contenedor.querySelectorAll('[data-moneda-gs]').forEach(function (input) {
            if (input.dataset.gsInicializado === '1') {
                return;
            }
            input.dataset.gsInicializado = '1';

            if (input.value && input.value.trim() !== '') {
                const parsed = parsearGs(input.value);
                if (Number.isFinite(parsed)) {
                    input.value = formatearGs(parsed, false);
                }
            }

            input.addEventListener('input', function () {
                aplicarFormatoInputGs(input);
            });

            input.addEventListener('blur', function () {
                if (input.value.trim() === '') {
                    return;
                }
                const parsed = parsearGs(input.value);
                if (Number.isFinite(parsed)) {
                    input.value = formatearGs(parsed, false);
                }
            });
        });
    }

    window.TallerMoneda = {
        parsearGs: parsearGs,
        formatearGs: formatearGs,
        aplicarFormatoInputGs: aplicarFormatoInputGs,
        inicializarInputsMoneda: inicializarInputsMoneda
    };

    /* =========================================================================
       2. SELECTORES ESCRIBIBLES (TOM SELECT)
       ========================================================================= */
    function crearInstanciaSelect(select) {
        if (!select || typeof window.TomSelect === 'undefined') {
            return null;
        }
        if (select.closest('template') || select.hasAttribute('data-no-search')) {
            return null;
        }
        if (select.tomselect) {
            return select.tomselect;
        }

        // Conservar catalogo original de opciones para filtros dinamicos (ej. entrada manual)
        if (!select._opcionesOriginales) {
            select._opcionesOriginales = Array.from(select.options).map(function (op) {
                return {
                    value: op.value,
                    text: op.textContent,
                    dataset: Object.assign({}, op.dataset),
                    disabled: op.disabled,
                    hidden: op.hidden,
                    selected: op.selected
                };
            });
        }

        const enModal = !!select.closest('.modal');
        const ts = new window.TomSelect(select, {
            create: false,
            allowEmptyOption: true,
            maxOptions: 500,
            sortField: null,
            dropdownParent: enModal ? undefined : 'body',
            placeholder: select.options[0] && select.options[0].value === ''
                ? select.options[0].textContent
                : 'Escribí para buscar...',
            render: {
                no_results: function () {
                    return '<div class="no-results">Sin coincidencias</div>';
                }
            }
        });

        return ts;
    }

    function inicializarSelects(raiz) {
        if (typeof window.TomSelect === 'undefined') {
            return;
        }
        const contenedor = raiz || document;
        contenedor.querySelectorAll('select').forEach(function (select) {
            crearInstanciaSelect(select);
        });
    }

    function sincronizarSelect(select, opcionesCustom) {
        if (!select) {
            return;
        }
        const ts = select.tomselect;
        if (!ts) {
            return;
        }

        const lista = opcionesCustom || Array.from(select.options).filter(function (op) {
            return !op.hidden && !op.disabled;
        }).map(function (op) {
            return { value: op.value, text: op.textContent };
        });

        const valorActual = select.value;
        ts.clear(true);
        ts.clearOptions();

        lista.forEach(function (item) {
            ts.addOption({ value: String(item.value), text: item.text });
        });

        ts.refreshOptions(false);
        if (valorActual !== '' && lista.some(function (it) { return String(it.value) === String(valorActual); })) {
            ts.setValue(String(valorActual), true);
        }
    }

    window.TallerSelects = {
        inicializar: inicializarSelects,
        sincronizar: sincronizarSelect
    };

    /* =========================================================================
       3. SIDEBAR RESPONSIVO (MOVIL / TABLET)
       ========================================================================= */
    function inicializarSidebar() {
        const btnMenu = document.getElementById('botonMenu');
        const sidebar = document.getElementById('tallerSidebar');
        const overlay = document.getElementById('tallerSidebarOverlay');

        if (!sidebar) {
            return;
        }

        function abrirSidebar() {
            sidebar.classList.add('abierto');
            if (overlay) {
                overlay.classList.add('activo');
            }
            if (btnMenu) {
                btnMenu.setAttribute('aria-expanded', 'true');
            }
        }

        function cerrarSidebar() {
            sidebar.classList.remove('abierto');
            if (overlay) {
                overlay.classList.remove('activo');
            }
            if (btnMenu) {
                btnMenu.setAttribute('aria-expanded', 'false');
            }
        }

        if (btnMenu) {
            btnMenu.addEventListener('click', function () {
                if (sidebar.classList.contains('abierto')) {
                    cerrarSidebar();
                } else {
                    abrirSidebar();
                }
            });
        }

        if (overlay) {
            overlay.addEventListener('click', cerrarSidebar);
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && sidebar.classList.contains('abierto')) {
                cerrarSidebar();
            }
        });
    }

    /* =========================================================================
       4. ACCIONES DECLARATIVAS (CONFIRMAR, IMPRIMIR, AUTO-ENVIO, OJITO)
       ========================================================================= */
    function inicializarAccionesGlobales() {
        document.addEventListener('click', function (e) {
            const disparo = e.target.closest('[data-confirmar]');
            if (!disparo || disparo.tagName === 'FORM') {
                return;
            }
            const mensaje = disparo.getAttribute('data-confirmar') || '¿Confirmar esta acción?';
            if (!window.confirm(mensaje)) {
                e.preventDefault();
                e.stopPropagation();
            }
        });

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (form && form.hasAttribute('data-confirmar')) {
                const mensaje = form.getAttribute('data-confirmar') || '¿Confirmar esta acción?';
                if (!window.confirm(mensaje)) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            }
        });

        document.addEventListener('click', function (e) {
            if (e.target.closest('[data-imprimir]')) {
                window.print();
            }
        });

        document.addEventListener('change', function (e) {
            const el = e.target.closest('[data-auto-submit]');
            if (el && el.form) {
                el.form.submit();
            }
        });

        document.addEventListener('click', function (e) {
            const boton = e.target.closest('.js-toggle-password');
            if (!boton) {
                return;
            }
            const selector = boton.getAttribute('data-target');
            const input = selector
                ? document.querySelector(selector)
                : (boton.parentElement ? boton.parentElement.querySelector('input') : null);
            if (!input) {
                return;
            }

            const esPassword = input.type === 'password';
            input.type = esPassword ? 'text' : 'password';

            const icono = boton.querySelector('i');
            if (icono) {
                icono.classList.toggle('bi-eye', !esPassword);
                icono.classList.toggle('bi-eye-slash', esPassword);
            }
        });
    }

    function inicializarSinAutocompletar() {
        const campos = document.querySelectorAll('.js-no-autofill');
        if (!campos.length) {
            return;
        }

        const limpiarSiCorresponde = function (campo) {
            if (campo.dataset.conservar === '1' || campo.dataset.editadoUsuario === '1') {
                return;
            }
            if (campo.value !== '') {
                campo.value = '';
            }
        };

        campos.forEach(function (campo) {
            limpiarSiCorresponde(campo);

            const habilitarEdicion = function () {
                if (campo.hasAttribute('readonly')) {
                    campo.removeAttribute('readonly');
                }
            };

            campo.addEventListener('pointerdown', habilitarEdicion);
            campo.addEventListener('focus', habilitarEdicion);
            campo.addEventListener('keydown', habilitarEdicion);
            campo.addEventListener('input', function () {
                campo.dataset.editadoUsuario = '1';
            });
        });

        window.setTimeout(function () {
            campos.forEach(function (campo) {
                if (document.activeElement !== campo) {
                    limpiarSiCorresponde(campo);
                }
            });
        }, 120);
    }

    /* =========================================================================
       5. BUSQUEDA Y FILTRADO GENERICO DE TABLAS
       ========================================================================= */
    function inicializarFiltrosTabla() {
        const inputsBusqueda = document.querySelectorAll('[data-tabla-buscar]');
        const pildoras = document.querySelectorAll('[data-filtro-tabla]');

        function aplicarFiltros(selectorTabla) {
            const tabla = document.querySelector(selectorTabla);
            if (!tabla) {
                return;
            }

            const input = document.querySelector('[data-tabla-buscar="' + selectorTabla + '"]');
            const texto = input ? input.value.trim().toLowerCase() : '';
            const pildoraActiva = document.querySelector('[data-filtro-tabla="' + selectorTabla + '"].activa');
            const estadoFiltro = pildoraActiva ? (pildoraActiva.getAttribute('data-estado') || 'todos').toLowerCase() : 'todos';

            const filas = tabla.querySelectorAll('tbody tr[data-fila-dato]');
            let visibles = 0;

            filas.forEach(function (fila) {
                const contenido = (fila.getAttribute('data-busqueda') || fila.textContent || '').toLowerCase();
                const estadoFila = (fila.getAttribute('data-estado') || '').toLowerCase();
                const rolesFila = (fila.getAttribute('data-roles') || '').toLowerCase();

                const coincideTexto = texto === '' || contenido.indexOf(texto) !== -1;
                const coincideEstado =
                    estadoFiltro === 'todos' ||
                    estadoFila === estadoFiltro ||
                    (rolesFila !== '' && rolesFila.split('|').indexOf(estadoFiltro) !== -1);

                const mostrar = coincideTexto && coincideEstado;
                fila.classList.toggle('fila-oculta', !mostrar);
                if (mostrar) {
                    visibles++;
                }
            });

            const vacio = document.querySelector('[data-vacio-para="' + selectorTabla + '"]');
            if (vacio) {
                vacio.classList.toggle('fila-oculta', visibles > 0);
            }
        }

        inputsBusqueda.forEach(function (input) {
            const selector = input.getAttribute('data-tabla-buscar');
            input.addEventListener('input', function () {
                aplicarFiltros(selector);
            });
        });

        pildoras.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const selector = btn.getAttribute('data-filtro-tabla');
                document.querySelectorAll('[data-filtro-tabla="' + selector + '"]').forEach(function (otro) {
                    otro.classList.remove('activa');
                });
                btn.classList.add('activa');
                aplicarFiltros(selector);
            });
        });
    }

    /* =========================================================================
       6. VALIDACION ACCESIBLE DE FORMULARIOS (COMPATIBLE CON TOM SELECT)
       ========================================================================= */
    function obtenerMensajeErrorCampo(campo) {
        const valor = (campo.value || '').trim();
        const esObligatorio = campo.hasAttribute('required');

        if (esObligatorio && valor === '') {
            return 'Este campo es obligatorio.';
        }

        if (valor === '') {
            return '';
        }

        if (campo.hasAttribute('data-moneda-gs')) {
            const numero = parsearGs(valor);
            if (!Number.isFinite(numero)) {
                return 'Ingresá un monto válido en Guaraníes (ej: 50.000).';
            }
            const minAttr = campo.getAttribute('data-min') || campo.getAttribute('min');
            const maxAttr = campo.getAttribute('data-max') || campo.getAttribute('max');
            if (minAttr !== null && numero < parseFloat(minAttr)) {
                return 'El monto mínimo permitido es ' + formatearGs(parseFloat(minAttr), true) + '.';
            }
            if (maxAttr !== null && numero > parseFloat(maxAttr)) {
                return 'El monto no puede superar ' + formatearGs(parseFloat(maxAttr), true) + '.';
            }
            return '';
        }

        if (campo.name === 'confirmar_contrasena') {
            const form = campo.form;
            const principal = form ? form.querySelector('input[name="contrasena"]') : null;
            if (principal && principal.value !== campo.value) {
                return 'Las contraseñas no coinciden.';
            }
        }

        if (!campo.checkValidity()) {
            if (campo.validity.typeMismatch && campo.type === 'email') {
                return 'Ingresá un correo electrónico válido.';
            }
            if (campo.validity.tooShort) {
                return 'Debe tener al menos ' + campo.minLength + ' caracteres.';
            }
            if (campo.validity.rangeUnderflow) {
                return 'El valor mínimo permitido es ' + campo.min + '.';
            }
            if (campo.validity.rangeOverflow) {
                return 'El valor máximo permitido es ' + campo.max + '.';
            }
            if (campo.validity.patternMismatch) {
                return campo.getAttribute('title') || 'El formato ingresado no es válido.';
            }
            return campo.validationMessage || 'Revisá este campo.';
        }

        return '';
    }

    function validarCampo(campo, mostrarExito) {
        if (!campo || campo.disabled || campo.type === 'hidden' || campo.type === 'submit' || campo.type === 'button') {
            return true;
        }

        const grupo = campo.closest('.campo-grupo') || campo.closest('.inv-campo') || campo.parentElement;
        let msgEl = grupo ? grupo.querySelector('.mensaje-validacion') : null;
        const controlVisual = (campo.tomselect && campo.tomselect.control) ? campo.tomselect.control : campo;
        const error = obtenerMensajeErrorCampo(campo);

        if (error !== '') {
            controlVisual.classList.add('campo-invalido');
            controlVisual.classList.remove('campo-valido');
            if (!msgEl && grupo) {
                msgEl = document.createElement('small');
                msgEl.className = 'mensaje-validacion';
                grupo.appendChild(msgEl);
            }
            if (msgEl) {
                msgEl.textContent = error;
            }
            return false;
        }

        controlVisual.classList.remove('campo-invalido');
        if (mostrarExito && (campo.value || '').trim() !== '') {
            controlVisual.classList.add('campo-valido');
        } else {
            controlVisual.classList.remove('campo-valido');
        }
        if (msgEl) {
            msgEl.textContent = '';
        }
        return true;
    }

    function esVisibleEnFormulario(campo) {
        if (campo.type === 'hidden') {
            return false;
        }
        if (campo.tomselect && campo.tomselect.wrapper) {
            return campo.tomselect.wrapper.offsetParent !== null;
        }
        return campo.offsetParent !== null;
    }

    function inicializarValidacionFormularios() {
        const formularios = document.querySelectorAll('form:not([data-sin-validacion])');
        formularios.forEach(function (form) {
            if (form.dataset.validacionLista === '1') {
                return;
            }
            form.dataset.validacionLista = '1';

            const campos = form.querySelectorAll('input, select, textarea');
            campos.forEach(function (campo) {
                campo.addEventListener('blur', function () {
                    validarCampo(campo, true);
                });
                campo.addEventListener('input', function () {
                    if (campo.classList.contains('campo-invalido')) {
                        validarCampo(campo, false);
                    }
                });
                if (campo.tagName === 'SELECT') {
                    campo.addEventListener('change', function () {
                        validarCampo(campo, true);
                    });
                }
            });

            form.addEventListener('submit', function (e) {
                if (e.defaultPrevented) {
                    return;
                }

                let primerInvalido = null;
                form.querySelectorAll('input, select, textarea').forEach(function (campo) {
                    if (!esVisibleEnFormulario(campo)) {
                        return;
                    }
                    const ok = validarCampo(campo, true);
                    if (!ok && !primerInvalido) {
                        primerInvalido = campo;
                    }
                });

                if (primerInvalido) {
                    e.preventDefault();
                    if (primerInvalido.tomselect) {
                        primerInvalido.tomselect.focus();
                    } else {
                        primerInvalido.focus();
                    }
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        inicializarSinAutocompletar();
        inicializarSelects(document);
        inicializarSidebar();
        inicializarAccionesGlobales();
        inicializarInputsMoneda(document);
        inicializarFiltrosTabla();
        inicializarValidacionFormularios();
    });
})();
