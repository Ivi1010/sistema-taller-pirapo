/**
 * taller-pirapo :: producto-form.js
 * Logica de variantes, atributos por categoria y presentaciones de producto
 * para las vistas inventario/productos/crear.php y editar.php.
 */
(function (global) {
    'use strict';

    function esc(valor) {
        return String(valor == null ? '' : valor).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c];
        });
    }

    function formato(valor) {
        return Number(valor).toLocaleString('es-PY', { maximumFractionDigits: 4 });
    }

    // Presentaciones sugeridas segun la unidad de control
    const PRESETS = {
        cm: [['Centímetro', 1], ['Metro', 100]],
        m: [['Metro', 1], ['Centímetro', 0.01]],
        un: [['Unidad', 1], ['Paquete', null]],
        kg: [['Kilogramo', 1], ['Gramo', 0.001]],
        g: [['Gramo', 1], ['Kilogramo', 1000]],
        l: [['Litro', 1], ['Mililitro', 0.001]],
        ml: [['Mililitro', 1], ['Litro', 1000]]
    };

    function presetsDe(abrev) {
        return PRESETS[String(abrev || '').toLowerCase()] || [];
    }

    function campoAtributo(atributo, nombreCampo, valor) {
        const nombre = esc(atributo.nombre_atributo);
        const tipo = String(atributo.tipo_dato || 'Texto').toLowerCase();
        const v = valor == null ? '' : String(valor);
        const n = esc(nombreCampo);
        let campo;

        if (tipo === 'numero') {
            campo = '<input type="number" step="any" name="' + n + '" value="' + esc(v) + '">';
        } else if (tipo === 'fecha') {
            campo = '<input type="date" name="' + n + '" value="' + esc(v) + '">';
        } else if (tipo === 'booleano') {
            campo = '<select name="' + n + '">' +
                '<option value="">Seleccionar</option>' +
                '<option value="1"' + (v === '1' ? ' selected' : '') + '>Sí</option>' +
                '<option value="0"' + (v === '0' ? ' selected' : '') + '>No</option>' +
                '</select>';
        } else {
            campo = '<input type="text" maxlength="255" name="' + n + '" value="' + esc(v) + '">';
        }

        return '<div class="inv-campo"><label>' + nombre + '</label>' + campo + '</div>';
    }

    function htmlFila(cfg) {
        const existente = !!cfg.existente;

        return '' +
            '<div class="inv-pres-fila" data-existente="' + (existente ? 1 : 0) + '">' +
                (cfg.conId
                    ? '<input type="hidden" name="id_presentacion[]" value="' + esc(cfg.id) + '">'
                    : '') +
                '<input type="hidden" class="inv-ref" name="id_variante_presentacion[]" value="' + esc(cfg.ref) + '">' +

                '<div class="inv-campo">' +
                    '<label>Nombre</label>' +
                    '<input type="text" name="nombre_presentacion[]" maxlength="100" ' +
                        'placeholder="Ej.: Metro, Paquete" value="' + esc(cfg.nombre) + '" required>' +
                '</div>' +

                '<div class="inv-campo">' +
                    '<label>Equivale a</label>' +
                    '<div class="inv-input-sufijo">' +
                        '<input type="number" name="contenido_presentacion[]" min="0.0001" step="any" ' +
                            'value="' + esc(cfg.contenido) + '"' + (existente ? ' readonly' : '') + ' required>' +
                        '<span class="inv-unidad-base">' + esc(cfg.abrev) + '</span>' +
                    '</div>' +
                    (existente
                        ? '<button type="button" class="inv-link inv-desbloquear">Editar contenido</button>'
                        : '') +
                '</div>' +

                '<div class="inv-campo">' +
                    '<label>Precio de venta (Gs.)</label>' +
                    '<input type="text" inputmode="numeric" name="precio_venta[]" data-moneda-gs data-min="0" ' +
                        'placeholder="Ej: 25.000" value="' + esc(cfg.precio) + '" required>' +
                '</div>' +

                '<div class="inv-campo">' +
                    '<label>Contenido variable</label>' +
                    '<select name="permite_contenido_variable[]">' +
                        '<option value="0"' + (String(cfg.variable) !== '1' ? ' selected' : '') + '>No</option>' +
                        '<option value="1"' + (String(cfg.variable) === '1' ? ' selected' : '') + '>Sí</option>' +
                    '</select>' +
                '</div>' +

                '<div class="inv-pres-accion">' +
                    (existente
                        ? '<span class="inv-candado" title="Esta presentación se conserva para proteger el historial."><i class="bi bi-lock"></i></span>'
                        : '<button type="button" class="inv-btn-icono inv-quitar-pres" title="Quitar presentación"><i class="bi bi-trash"></i></button>') +
                '</div>' +
            '</div>';
    }

    function crearGestor(opciones) {
        const conId = !!opciones.conId;

        function abrev() {
            return String(opciones.obtenerAbrev() || '');
        }

        function tarjetaDe(elemento) {
            return elemento.closest('.inv-variante');
        }

        function claveFila(fila) {
            const nombre = (fila.querySelector('[name="nombre_presentacion[]"]').value || '').trim().toLowerCase();
            const contenido = Number(fila.querySelector('[name="contenido_presentacion[]"]').value);
            return nombre + '|' + (isNaN(contenido) ? '' : contenido);
        }

        function actualizarChips(tarjeta) {
            const contenedor = tarjeta.querySelector('.inv-pres-chips');
            if (!contenedor) {
                return;
            }

            const unidad = abrev();
            const existentes = Array.prototype.map.call(
                tarjeta.querySelectorAll('.inv-pres-fila'),
                claveFila
            );

            let html = '';
            if (unidad === '') {
                html += '<span class="inv-ayuda">Elegí la unidad de control para ver presentaciones sugeridas.</span>';
            }

            presetsDe(unidad).forEach(function (preset) {
                const nombre = preset[0];
                const factor = preset[1];

                if (factor !== null && existentes.indexOf(nombre.toLowerCase() + '|' + factor) !== -1) {
                    return;
                }

                const detalle = (factor !== null && factor !== 1)
                    ? ' (= ' + formato(factor) + ' ' + esc(unidad) + ')'
                    : '';

                html += '<button type="button" class="inv-chip-accion" ' +
                    'data-nombre="' + esc(nombre) + '" ' +
                    'data-factor="' + (factor === null ? '' : factor) + '">' +
                    '+ ' + esc(nombre) + detalle + '</button>';
            });

            html += '<button type="button" class="inv-chip-accion inv-chip-otra" data-nombre="" data-factor="">' +
                '+ Otra presentación</button>';

            contenedor.innerHTML = html;
        }

        function agregarFila(tarjeta, datos) {
            const lista = tarjeta.querySelector('.inv-pres-lista');
            const cfg = {
                ref: tarjeta.dataset.ref != null ? tarjeta.dataset.ref : '',
                id: '',
                nombre: '',
                contenido: '',
                precio: '',
                variable: '0',
                existente: false,
                conId: conId,
                abrev: abrev()
            };

            Object.keys(datos || {}).forEach(function (clave) {
                cfg[clave] = datos[clave];
            });

            lista.insertAdjacentHTML('beforeend', htmlFila(cfg));
            const filaNueva = lista.lastElementChild;
            if (global.TallerMoneda && typeof global.TallerMoneda.inicializarInputsMoneda === 'function') {
                global.TallerMoneda.inicializarInputsMoneda(filaNueva);
            }
            if (global.TallerSelects && typeof global.TallerSelects.inicializar === 'function') {
                global.TallerSelects.inicializar(filaNueva);
            }
            actualizarChips(tarjeta);

            return filaNueva;
        }

        function actualizarTodo() {
            document.querySelectorAll('.inv-variante').forEach(function (tarjeta) {
                tarjeta.querySelectorAll('.inv-unidad-base').forEach(function (span) {
                    span.textContent = abrev();
                });
                actualizarChips(tarjeta);
            });
        }

        function validar(exigirPorVariante) {
            const tarjetas = Array.prototype.slice.call(document.querySelectorAll('.inv-variante'));

            if (!document.querySelector('.inv-pres-fila')) {
                return 'Agregá al menos una presentación (por ejemplo, la forma en que vendés el producto).';
            }

            if (exigirPorVariante) {
                for (let i = 0; i < tarjetas.length; i++) {
                    if (!tarjetas[i].querySelector('.inv-pres-fila')) {
                        const titulo = tarjetas[i].querySelector('.inv-variante-titulo');
                        return 'Agregá al menos una presentación en "' +
                            (titulo ? titulo.textContent : 'cada variante') + '".';
                    }
                }
            }

            return null;
        }

        document.addEventListener('click', function (evento) {
            const chip = evento.target.closest('.inv-chip-accion');
            if (chip) {
                const tarjeta = tarjetaDe(chip);
                const fila = agregarFila(tarjeta, {
                    nombre: chip.dataset.nombre,
                    contenido: chip.dataset.factor
                });

                const foco = chip.dataset.nombre === ''
                    ? 'nombre_presentacion[]'
                    : (chip.dataset.factor === '' ? 'contenido_presentacion[]' : 'precio_venta[]');

                const campoFoco = fila.querySelector('[name="' + foco + '"]');
                if (campoFoco) {
                    campoFoco.focus();
                }
                return;
            }

            const quitar = evento.target.closest('.inv-quitar-pres');
            if (quitar) {
                const tarjetaQuitar = tarjetaDe(quitar);
                quitar.closest('.inv-pres-fila').remove();
                actualizarChips(tarjetaQuitar);
                return;
            }

            const desbloquear = evento.target.closest('.inv-desbloquear');
            if (desbloquear) {
                const mensaje = 'Cambiar el contenido modifica cómo se calculan las compras y ventas futuras. ¿Querés continuar?';
                if (global.confirm(mensaje)) {
                    const entrada = desbloquear.closest('.inv-campo').querySelector('input');
                    entrada.readOnly = false;
                    entrada.focus();
                    desbloquear.remove();
                }
            }
        });

        document.addEventListener('change', function (evento) {
            if (evento.target.closest('.inv-pres-fila')) {
                const tarjeta = tarjetaDe(evento.target);
                if (tarjeta) {
                    actualizarChips(tarjeta);
                }
            }
        });

        return {
            agregarFila: agregarFila,
            actualizarChips: actualizarChips,
            actualizarTodo: actualizarTodo,
            validar: validar
        };
    }

    global.InvProducto = {
        esc: esc,
        formato: formato,
        campoAtributo: campoAtributo,
        crearGestor: crearGestor
    };

    /* =========================================================================
       INICIALIZACION DE CREAR Y EDITAR PRODUCTO
       ========================================================================= */
    function inicializarFormularioCrear(CFG) {
        const formulario = document.getElementById('formularioProducto');
        if (!formulario) {
            return;
        }

        const selCategoria = document.getElementById('id_categoria');
        const selUnidad = document.getElementById('id_unidad_base');
        const contVariantes = document.getElementById('contenedorVariantes');
        const btnAgregar = document.getElementById('btnAgregarVariante');

        function abreviatura() {
            const opcion = selUnidad.options[selUnidad.selectedIndex];
            return opcion && opcion.value ? (opcion.dataset.abrev || '') : '';
        }

        const gestor = crearGestor({ conId: false, obtenerAbrev: abreviatura });

        function atributosDe(nivel) {
            const datos = (CFG.atributos || {})[selCategoria.value] || {};
            return datos[nivel] || [];
        }

        function opciones(lista, textoVacio) {
            return '<option value="">' + textoVacio + '</option>' + (lista || []).map(function (x) {
                return '<option value="' + esc(x.id) + '">' + esc(x.nombre) + '</option>';
            }).join('');
        }

        function htmlAtributosVariante(indice) {
            const lista = atributosDe('variante');
            if (!lista.length) {
                return '';
            }
            return '<h4 class="inv-subtitulo">Características de esta variante</h4>' +
                '<div class="inv-grid">' +
                lista.map(function (atributo) {
                    return campoAtributo(
                        atributo,
                        'atributos_variante[' + indice + '][' + atributo.id_atributo + ']'
                    );
                }).join('') +
                '</div>';
        }

        function agregarVariante() {
            const indice = contVariantes.querySelectorAll('.inv-variante').length;
            const tarjeta = document.createElement('article');
            tarjeta.className = 'inv-variante';
            tarjeta.dataset.ref = indice;

            tarjeta.innerHTML =
                '<div class="inv-variante-cab">' +
                    '<strong class="inv-variante-titulo">Variante ' + (indice + 1) + '</strong>' +
                    '<button type="button" class="inv-btn inv-btn-peligro inv-btn-chico inv-quitar-variante">' +
                        '<i class="bi bi-trash"></i> Quitar variante' +
                    '</button>' +
                '</div>' +

                '<div class="inv-grid">' +
                    '<div class="inv-campo">' +
                        '<label>Código (opcional)</label>' +
                        '<input type="text" name="codigo_variante[]" maxlength="50" placeholder="Ej.: B-27">' +
                    '</div>' +
                    '<div class="inv-campo">' +
                        '<label>Marca</label>' +
                        '<select name="id_marca[]">' + opciones(CFG.marcas, 'Sin marca') + '</select>' +
                    '</div>' +
                    '<div class="inv-campo">' +
                        '<label>Color</label>' +
                        '<select name="id_color[]">' + opciones(CFG.colores, 'Sin color') + '</select>' +
                    '</div>' +
                    '<div class="inv-campo">' +
                        '<label>Descripción</label>' +
                        '<input type="text" name="descripcion_variante[]" maxlength="150" placeholder="Opcional">' +
                    '</div>' +
                '</div>' +

                '<div class="inv-atributos-variante">' + htmlAtributosVariante(indice) + '</div>' +

                '<div class="inv-pres-bloque">' +
                    '<h4>Presentaciones y precios</h4>' +
                    '<span class="inv-ayuda">' +
                        'Cada forma de vender esta variante. "Equivale a" indica cuánto stock descuenta ' +
                        'en la unidad de control (ej.: 1 Metro = 100 cm).' +
                    '</span>' +
                    '<div class="inv-pres-lista"></div>' +
                    '<div class="inv-pres-chips"></div>' +
                '</div>';

            contVariantes.appendChild(tarjeta);
            if (global.TallerSelects && typeof global.TallerSelects.inicializar === 'function') {
                global.TallerSelects.inicializar(tarjeta);
            }
            gestor.actualizarTodo();
            return tarjeta;
        }

        function renumerar() {
            contVariantes.querySelectorAll('.inv-variante').forEach(function (tarjeta, i) {
                tarjeta.dataset.ref = i;
                tarjeta.querySelector('.inv-variante-titulo').textContent = 'Variante ' + (i + 1);
                tarjeta.querySelectorAll('[name^="atributos_variante["]').forEach(function (campo) {
                    campo.name = campo.name.replace(/^atributos_variante\[\d+\]/, 'atributos_variante[' + i + ']');
                });
                tarjeta.querySelectorAll('.inv-ref').forEach(function (oculto) {
                    oculto.value = i;
                });
            });
        }

        selCategoria.addEventListener('change', function () {
            contVariantes.querySelectorAll('.inv-variante').forEach(function (tarjeta) {
                const contAttr = tarjeta.querySelector('.inv-atributos-variante');
                contAttr.innerHTML = htmlAtributosVariante(tarjeta.dataset.ref);
                if (global.TallerSelects && typeof global.TallerSelects.inicializar === 'function') {
                    global.TallerSelects.inicializar(contAttr);
                }
            });
        });

        selUnidad.addEventListener('change', function () {
            gestor.actualizarTodo();
        });

        if (btnAgregar) {
            btnAgregar.addEventListener('click', function () {
                agregarVariante();
            });
        }

        contVariantes.addEventListener('click', function (evento) {
            const boton = evento.target.closest('.inv-quitar-variante');
            if (!boton) {
                return;
            }
            if (!global.confirm('¿Quitar esta variante y sus presentaciones?')) {
                return;
            }
            boton.closest('.inv-variante').remove();
            renumerar();
        });

        formulario.addEventListener('submit', function (evento) {
            const error = gestor.validar(true);
            if (error) {
                evento.preventDefault();
                global.alert(error);
            }
        });

        agregarVariante();
    }

    function inicializarFormularioEditar(CFG) {
        const formulario = document.getElementById('formularioEditar');
        if (!formulario) {
            return;
        }

        const abreviatura = CFG.abreviatura || '';
        const gestor = crearGestor({
            conId: true,
            obtenerAbrev: function () { return abreviatura; }
        });

        gestor.actualizarTodo();

        formulario.addEventListener('submit', function (evento) {
            const error = gestor.validar(false);
            if (error) {
                evento.preventDefault();
                global.alert(error);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const nodo = document.getElementById('datos-producto');
        let CFG = {};
        if (nodo) {
            try {
                CFG = JSON.parse(nodo.textContent || '{}');
            } catch (e) {
                CFG = {};
            }
        }
        inicializarFormularioCrear(CFG);
        inicializarFormularioEditar(CFG);
    });
})(window);
