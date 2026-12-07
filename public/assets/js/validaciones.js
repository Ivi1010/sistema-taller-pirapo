/* Validaciones y accesibilidad globales del Taller Municipal */
(() => {
  'use strict';
  const requiredNames = new Set([
    'nombre','apellido','nombre_usuario','contrasena','confirmar_contrasena','cedula','ruc','telefono','direccion',
    'nombre_curso','nombre_producto','nombre_categoria','nombre_presentacion[]','id_curso','id_inscripcion','id_persona','id_rol_acceso','id_categoria','id_unidad_base',
    'id_producto','id_producto[]','id_presentacion','id_presentacion[]','nombre_producto','nombre_presentacion[]',
    'contenido_presentacion[]','precio_venta[]','cantidad','cantidad[]','cantidad','cantidad[]','precio','precio[]',
    'monto','monto_pagado','mes','anio','tipo','tipo_persona','estado_pago','id_aporte','descripcion'
  ]);
  const optionalNames = new Set(['razon_social','fecha_pago','fecha_compra','fecha_venta','fecha_aporte','fecha_gasto','desde','hasta','buscar','direccion','telefono','cedula','ruc','descripcion','monto_pagado','precio','precio[]']);
  const forms = document.querySelectorAll('form');
  forms.forEach(form => {
    form.classList.add('formulario-validado');
    const fields = [...form.querySelectorAll('input:not([type="hidden"]):not([type="submit"]):not([type="button"]):not([type="checkbox"]):not([type="radio"]), select, textarea')];
    fields.forEach(field => {
      const name = field.getAttribute('name') || '';
      const isOptional = field.hasAttribute('data-optional') || optionalNames.has(name);
      if (!isOptional && requiredNames.has(name)) field.required = true;
      if (field.required) field.setAttribute('aria-required','true');
      field.setAttribute('autocomplete', field.getAttribute('autocomplete') || 'off');
      field.classList.add('campo-validacion');
      let feedback = field.parentElement.querySelector(':scope > .mensaje-validacion');
      if (!feedback) {
        feedback = document.createElement('small');
        feedback.className = 'mensaje-validacion';
        feedback.setAttribute('aria-live','polite');
        field.insertAdjacentElement('afterend', feedback);
      }
      const label = form.querySelector(`label[for="${CSS.escape(field.id)}"]`);
      const fieldLabel = (label?.textContent || field.getAttribute('placeholder') || name.replace(/\[\]/g,'').replaceAll('_',' ')).replace(/\*/g,'').trim();
      const validate = (show = true) => {
        let message = '';
        const val = field.value.trim();
        if (field.required && !val) message = `El campo ${fieldLabel} es obligatorio.`;
        else if (val && field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) message = 'Ingrese un correo electrónico válido.';
        else if (val && /nombre|apellido|curso|producto|categoria/i.test(name) && val.length < 2) message = 'Ingrese al menos 2 caracteres.';
        else if (val && name === 'nombre_usuario' && val.length < 4) message = 'El usuario debe tener al menos 4 caracteres.';
        else if (val && name === 'contrasena' && val.length < 6) message = 'La contraseña debe tener al menos 6 caracteres.';
        else if (val && /telefono/i.test(name) && !/^[0-9+()\s.-]{6,20}$/.test(val)) message = 'Ingrese un teléfono válido.';
        else if (val && name === 'ruc' && !/^[0-9-]{4,20}$/.test(val)) message = 'Verifique el formato del RUC.';
        else if (val && field.type === 'number' && (field.validity.badInput || !Number.isFinite(Number(val)))) message = 'Ingrese un número válido.';
        else if (val && field.type === 'number' && field.min !== '' && Number(val) < Number(field.min)) message = `El valor mínimo permitido es ${field.min}.`;
        else if (val && field.type === 'number' && field.max !== '' && Number(val) > Number(field.max)) message = `El valor máximo permitido es ${field.max}.`;
        else if (val && /monto|precio|cantidad|contenido/i.test(name) && Number(val) < 0) message = 'No se permiten valores negativos.';
        else if (val && /fecha|desde|hasta/i.test(name) && field.type === 'date' && field.validity.badInput) message = 'Seleccione una fecha válida.';
        else if (val && name === 'confirmar_contrasena') {
          const password = form.querySelector('[name="contrasena"]');
          if (password && password.value !== val) message = 'Las contraseñas no coinciden.';
        }
        field.classList.toggle('campo-invalido', !!message);
        field.classList.toggle('campo-valido', !message && !!val);
        field.setAttribute('aria-invalid', message ? 'true' : 'false');
        feedback.textContent = show ? message : '';
        feedback.classList.toggle('visible', show && !!message);
        return !message;
      };
      field.addEventListener('blur', () => validate(true));
      field.addEventListener('input', () => { if (field.classList.contains('campo-invalido') || field.value) validate(true); });
      field.addEventListener('change', () => validate(true));
    });
    form.addEventListener('submit', event => {
      let firstInvalid = null;
      const roles = form.querySelectorAll('input[name="roles[]"]');
      if (roles.length && ![...roles].some(r => r.checked)) {
        event.preventDefault();
        const hint = roles[0].closest('.form-check, .grupo-roles, fieldset') || roles[0].parentElement;
        let msg = hint.querySelector('.mensaje-validacion-roles');
        if (!msg) { msg=document.createElement('small'); msg.className='mensaje-validacion mensaje-validacion-roles visible'; hint.appendChild(msg); }
        msg.textContent='Seleccione al menos un rol.'; roles[0].focus();
      }
      fields.forEach(field => {
        const feedback = field.parentElement.querySelector(':scope > .mensaje-validacion');
        let msg = '';
        if (field.required && !field.value.trim()) msg = 'Este campo es obligatorio.';
        else if (field.type === 'number' && field.value !== '' && !field.checkValidity()) msg = 'Verifique el número ingresado.';
        else if (field.type === 'email' && field.value && !field.checkValidity()) msg = 'Ingrese un correo válido.';
        else if (/monto|precio|cantidad|contenido/i.test(field.name) && field.value !== '' && Number(field.value) < 0) msg = 'No se permiten valores negativos.';
        else if (field.name === 'confirmar_contrasena') { const p=form.querySelector('[name="contrasena"]'); if(p && p.value!==field.value) msg='Las contraseñas no coinciden.'; }
        field.classList.toggle('campo-invalido',!!msg); field.classList.toggle('campo-valido',!msg && !!field.value); field.setAttribute('aria-invalid',msg?'true':'false');
        if(feedback){feedback.textContent=msg;feedback.classList.toggle('visible',!!msg);}
        if(msg && !firstInvalid) firstInvalid=field;
      });
      if(firstInvalid){event.preventDefault();firstInvalid.focus();firstInvalid.scrollIntoView({behavior:'smooth',block:'center'});}
    });
  });
  document.querySelectorAll('table').forEach(table => table.classList.add('tabla-profesional'));
})();

/* =====================================================================
   Utilidades compartidas de los formularios de producto (crear / editar)
   Copiar en: public/assets/js/producto-form.js
   ===================================================================== */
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

    // Presentaciones sugeridas según la unidad de control.
    // El segundo valor es el factor (null = lo completa la persona).
    var PRESETS = {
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

    // -----------------------------------------------------------------
    // Campo de una característica (según su tipo de dato)
    // -----------------------------------------------------------------
    function campoAtributo(atributo, nombreCampo, valor) {
        var nombre = esc(atributo.nombre_atributo);
        var tipo = String(atributo.tipo_dato || 'Texto').toLowerCase();
        var v = valor == null ? '' : String(valor);
        var n = esc(nombreCampo);
        var campo;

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

    // -----------------------------------------------------------------
    // Fila de presentación
    // -----------------------------------------------------------------
    function htmlFila(cfg) {
        var existente = !!cfg.existente;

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
                    '<input type="number" name="precio_venta[]" min="0" step="any" ' +
                        'value="' + esc(cfg.precio) + '" required>' +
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

    // -----------------------------------------------------------------
    // Gestor de presentaciones dentro de las tarjetas de variante
    // opciones: { conId: bool, obtenerAbrev: function }
    // -----------------------------------------------------------------
    function crearGestor(opciones) {
        var conId = !!opciones.conId;

        function abrev() {
            return String(opciones.obtenerAbrev() || '');
        }

        function tarjetaDe(elemento) {
            return elemento.closest('.inv-variante');
        }

        function claveFila(fila) {
            var nombre = (fila.querySelector('[name="nombre_presentacion[]"]').value || '').trim().toLowerCase();
            var contenido = Number(fila.querySelector('[name="contenido_presentacion[]"]').value);
            return nombre + '|' + (isNaN(contenido) ? '' : contenido);
        }

        function actualizarChips(tarjeta) {
            var contenedor = tarjeta.querySelector('.inv-pres-chips');

            if (!contenedor) {
                return;
            }

            var unidad = abrev();
            var existentes = Array.prototype.map.call(
                tarjeta.querySelectorAll('.inv-pres-fila'),
                claveFila
            );

            var html = '';

            if (unidad === '') {
                html += '<span class="inv-ayuda">Elegí la unidad de control para ver presentaciones sugeridas.</span>';
            }

            presetsDe(unidad).forEach(function (preset) {
                var nombre = preset[0];
                var factor = preset[1];

                if (factor !== null && existentes.indexOf(nombre.toLowerCase() + '|' + factor) !== -1) {
                    return;
                }

                var detalle = (factor !== null && factor !== 1)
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
            var lista = tarjeta.querySelector('.inv-pres-lista');

            var cfg = {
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
            actualizarChips(tarjeta);

            return lista.lastElementChild;
        }

        function actualizarTodo() {
            document.querySelectorAll('.inv-variante').forEach(function (tarjeta) {
                tarjeta.querySelectorAll('.inv-unidad-base').forEach(function (span) {
                    span.textContent = abrev();
                });

                actualizarChips(tarjeta);
            });
        }

        // Devuelve un texto de error o null si todo está bien.
        function validar(exigirPorVariante) {
            var tarjetas = Array.prototype.slice.call(document.querySelectorAll('.inv-variante'));

            if (!document.querySelector('.inv-pres-fila')) {
                return 'Agregá al menos una presentación (por ejemplo, la forma en que vendés el producto).';
            }

            if (exigirPorVariante) {
                for (var i = 0; i < tarjetas.length; i++) {
                    if (!tarjetas[i].querySelector('.inv-pres-fila')) {
                        var titulo = tarjetas[i].querySelector('.inv-variante-titulo');

                        return 'Agregá al menos una presentación en "' +
                            (titulo ? titulo.textContent : 'cada variante') + '".';
                    }
                }
            }

            return null;
        }

        document.addEventListener('click', function (evento) {
            var chip = evento.target.closest('.inv-chip-accion');

            if (chip) {
                var tarjeta = tarjetaDe(chip);
                var fila = agregarFila(tarjeta, {
                    nombre: chip.dataset.nombre,
                    contenido: chip.dataset.factor
                });

                var foco = chip.dataset.nombre === ''
                    ? 'nombre_presentacion[]'
                    : (chip.dataset.factor === '' ? 'contenido_presentacion[]' : 'precio_venta[]');

                fila.querySelector('[name="' + foco + '"]').focus();
                return;
            }

            var quitar = evento.target.closest('.inv-quitar-pres');

            if (quitar) {
                var tarjetaQuitar = tarjetaDe(quitar);
                quitar.closest('.inv-pres-fila').remove();
                actualizarChips(tarjetaQuitar);
                return;
            }

            var desbloquear = evento.target.closest('.inv-desbloquear');

            if (desbloquear) {
                var mensaje = 'Cambiar el contenido modifica cómo se calculan las compras y ventas futuras. ¿Querés continuar?';

                if (confirm(mensaje)) {
                    var entrada = desbloquear.closest('.inv-campo').querySelector('input');
                    entrada.readOnly = false;
                    entrada.focus();
                    desbloquear.remove();
                }
            }
        });

        document.addEventListener('change', function (evento) {
            if (evento.target.closest('.inv-pres-fila')) {
                var tarjeta = tarjetaDe(evento.target);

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
})(window);
/* =====================================================================
   VALIDACIONES.JS
   Lógica de compras, ventas, pagos y filtros de listados.
   Copiar en: public/assets/js/validaciones.js

   Cada vista le pasa sus datos con:
   <script type="application/json" id="datos-formulario">{...}</script>
   y este archivo detecta qué formulario hay en la página:
     #formCompra  -> registrar compra
     #formVenta   -> registrar venta
     #formPago    -> registrar pago a proveedor
     [data-lista] -> listados con búsqueda y filtros en píldoras
   ===================================================================== */
(function () {
    'use strict';

    // -----------------------------------------------------------------
    // Utilidades
    // -----------------------------------------------------------------

    function numero(valor) {
        var n = parseFloat(valor);
        return isNaN(n) ? 0 : n;
    }

    function formatoNumero(valor, decimales) {
        return Number(valor).toLocaleString('es-PY', {
            maximumFractionDigits: decimales == null ? 2 : decimales
        });
    }

    function gs(valor) {
        return 'Gs. ' + formatoNumero(Math.round(valor), 0);
    }

    // Cantidad con su unidad; en centímetros agrega la equivalencia en metros.
    function cantidadConUnidad(valor, abreviatura) {
        var texto = formatoNumero(valor, 2) + (abreviatura ? ' ' + abreviatura : '');

        if (String(abreviatura).toLowerCase() === 'cm' && Math.abs(valor) >= 100) {
            texto += ' (' + formatoNumero(valor / 100, 2) + ' m)';
        }

        return texto;
    }

    function leerDatos() {
        var elemento = document.getElementById('datos-formulario');

        if (!elemento) {
            return {};
        }

        try {
            return JSON.parse(elemento.textContent);
        } catch (error) {
            return {};
        }
    }

    function crearOpcion(valor, texto, atributos) {
        var opcion = document.createElement('option');

        opcion.value = valor;
        opcion.textContent = texto;

        Object.keys(atributos || {}).forEach(function (clave) {
            opcion.dataset[clave] = atributos[clave];
        });

        return opcion;
    }

    function textoVariante(presentacion) {
        return presentacion.variante ? presentacion.variante + ' · ' : '';
    }

    // -----------------------------------------------------------------
    // Líneas de compra y de venta
    // -----------------------------------------------------------------

    function iniciarLineas(tipo, datos, formulario) {
        var contenedor = document.getElementById('lineas');
        var plantilla = document.getElementById('plantilla-linea');
        var textoTotal = document.getElementById('total-texto');
        var botonAgregar = document.getElementById('btnAgregarLinea');

        if (!contenedor || !plantilla) {
            return null;
        }

        var esCompra = tipo === 'compra';

        // ---------- Cálculos ----------

        function datosLinea(linea) {
            var presentacion = linea.querySelector('.js-presentacion');
            var opcion = presentacion.selectedOptions[0];
            var producto = linea.querySelector('.js-producto');

            return {
                idProducto: producto.value,
                idPresentacion: presentacion.value,
                unidad: linea.dataset.unidad || '',
                factor: opcion ? numero(opcion.dataset.factor) : 0,
                precioVenta: opcion ? numero(opcion.dataset.precio) : 0,
                idVariante: opcion ? (opcion.dataset.variante || '') : '',
                stock: opcion && opcion.dataset.stock !== undefined && opcion.dataset.stock !== ''
                    ? numero(opcion.dataset.stock)
                    : null,
                cantidad: numero(linea.querySelector('.js-cantidad').value),
                precio: esCompra ? numero(linea.querySelector('.js-precio').value) : 0
            };
        }

        function precioDeLinea(info) {
            return esCompra ? info.precio : info.precioVenta;
        }

        function calcularTotal() {
            var total = 0;

            contenedor.querySelectorAll('.js-linea').forEach(function (linea) {
                var info = datosLinea(linea);
                total += info.cantidad * precioDeLinea(info);
            });

            if (textoTotal) {
                textoTotal.textContent = gs(total);
            }

            if (esCompra) {
                actualizarResumenPago(total);
            }

            return total;
        }

        // ---------- Stock (ventas) ----------

        function revisarStock() {
            if (esCompra) {
                return null;
            }

            var usado = {};
            var primerError = null;

            contenedor.querySelectorAll('.js-linea').forEach(function (linea) {
                var info = datosLinea(linea);

                if (info.idVariante !== '' && info.factor > 0) {
                    usado[info.idVariante] = (usado[info.idVariante] || 0) + info.cantidad * info.factor;
                }
            });

            contenedor.querySelectorAll('.js-linea').forEach(function (linea) {
                var info = datosLinea(linea);
                var aviso = linea.querySelector('.js-aviso');
                var excede = info.stock !== null
                    && info.idVariante !== ''
                    && usado[info.idVariante] > info.stock + 0.0001;

                if (aviso) {
                    aviso.classList.toggle('visible', excede);
                    aviso.textContent = excede
                        ? 'Stock insuficiente. Disponible: ' + cantidadConUnidad(info.stock, info.unidad)
                        : '';
                }

                if (excede && !primerError) {
                    primerError = 'No hay stock suficiente para uno de los productos. Revisá las cantidades.';
                }
            });

            return primerError;
        }

        // ---------- Actualización de una línea ----------

        function actualizarLinea(linea) {
            var info = datosLinea(linea);
            var precio = precioDeLinea(info);

            linea.querySelector('.js-subtotal').textContent = gs(info.cantidad * precio);

            var conversion = linea.querySelector('.js-info-conversion');

            if (conversion) {
                if (info.idPresentacion && info.cantidad > 0 && info.factor > 0) {
                    var base = info.cantidad * info.factor;

                    conversion.innerHTML = (esCompra ? 'Entra al inventario: ' : 'Descuenta del stock: ') +
                        '<strong>' + cantidadConUnidad(base, info.unidad) + '</strong>';
                } else {
                    conversion.textContent = '';
                }
            }

            if (!esCompra) {
                var campoPrecio = linea.querySelector('.js-precio-texto');

                if (campoPrecio) {
                    campoPrecio.value = info.idPresentacion ? gs(info.precioVenta) : '';
                }
            }

            calcularTotal();
            revisarStock();
        }

        // ---------- Cambio de producto ----------

        function cargarPresentaciones(linea) {
            var selectProducto = linea.querySelector('.js-producto');
            var selectPresentacion = linea.querySelector('.js-presentacion');
            var opcionProducto = selectProducto.selectedOptions[0];
            var unidad = opcionProducto ? (opcionProducto.dataset.unidad || '') : '';
            var ayudaUnidad = linea.querySelector('.js-info-unidad');
            var lista = [];

            linea.dataset.unidad = unidad;
            selectPresentacion.innerHTML = '';
            linea.querySelector('.js-variante').value = '';

            if (!selectProducto.value) {
                selectPresentacion.appendChild(crearOpcion('', 'Primero elegí el producto'));

                if (ayudaUnidad) {
                    ayudaUnidad.textContent = esCompra
                        ? 'Elegí el material que compraste.'
                        : '';
                }

                actualizarLinea(linea);
                return;
            }

            if (esCompra) {
                lista = (datos.presentaciones || {})[selectProducto.value] || [];
            } else {
                lista = (datos.presentaciones || []).filter(function (p) {
                    return String(p.id_producto) === String(selectProducto.value);
                });
            }

            if (ayudaUnidad) {
                ayudaUnidad.textContent = unidad ? 'Unidad de control: ' + unidad : '';
            }

            if (!lista.length) {
                selectPresentacion.appendChild(crearOpcion('', 'Este producto no tiene presentaciones'));
                actualizarLinea(linea);
                return;
            }

            selectPresentacion.appendChild(crearOpcion('', 'Seleccionar presentación'));

            lista.forEach(function (p) {
                var texto = textoVariante(p) + p.nombre_presentacion;

                if (esCompra) {
                    texto += ' (= ' + formatoNumero(p.factor_conversion, 4) + ' ' + unidad + ')';
                } else {
                    texto += ' — ' + gs(numero(p.precio_venta));
                }

                selectPresentacion.appendChild(crearOpcion(p.id_presentacion, texto, {
                    factor: p.factor_conversion,
                    precio: p.precio_venta !== undefined ? p.precio_venta : '',
                    variante: p.id_variante !== undefined && p.id_variante !== null ? p.id_variante : '',
                    stock: p.stock !== undefined && p.stock !== null ? p.stock : ''
                }));
            });

            actualizarLinea(linea);
        }

        // ---------- Cambio de presentación ----------

        function alElegirPresentacion(linea) {
            var presentacion = linea.querySelector('.js-presentacion');
            var opcion = presentacion.selectedOptions[0];
            var infoStock = linea.querySelector('.js-info-stock');

            linea.querySelector('.js-variante').value = opcion ? (opcion.dataset.variante || '') : '';

            if (infoStock) {
                var stock = opcion && opcion.dataset.stock !== undefined && opcion.dataset.stock !== ''
                    ? numero(opcion.dataset.stock)
                    : null;

                infoStock.innerHTML = presentacion.value && stock !== null
                    ? 'Stock disponible: <strong>' + cantidadConUnidad(stock, linea.dataset.unidad || '') + '</strong>'
                    : '';
            }

            if (presentacion.value) {
                linea.querySelector('.js-cantidad').focus();
            }

            actualizarLinea(linea);
        }

        // ---------- Alta y baja de líneas ----------

        function agregarLinea() {
            var linea = plantilla.content.firstElementChild.cloneNode(true);

            contenedor.appendChild(linea);
            actualizarLinea(linea);

            return linea;
        }

        contenedor.addEventListener('change', function (evento) {
            var linea = evento.target.closest('.js-linea');

            if (!linea) {
                return;
            }

            if (evento.target.classList.contains('js-producto')) {
                cargarPresentaciones(linea);
            } else if (evento.target.classList.contains('js-presentacion')) {
                alElegirPresentacion(linea);
            }
        });

        contenedor.addEventListener('input', function (evento) {
            var linea = evento.target.closest('.js-linea');

            if (linea && (evento.target.classList.contains('js-cantidad') ||
                evento.target.classList.contains('js-precio'))) {
                actualizarLinea(linea);
            }
        });

        contenedor.addEventListener('click', function (evento) {
            var boton = evento.target.closest('.js-quitar');

            if (!boton) {
                return;
            }

            if (contenedor.querySelectorAll('.js-linea').length <= 1) {
                alert('Debe existir al menos un producto en el formulario.');
                return;
            }

            boton.closest('.js-linea').remove();
            calcularTotal();
            revisarStock();
        });

        if (botonAgregar) {
            botonAgregar.addEventListener('click', agregarLinea);
        }

        // ---------- Pago inicial (compras) ----------

        function actualizarResumenPago(total) {
            var inputPago = document.getElementById('monto_pagado');

            if (!inputPago) {
                return;
            }

            var pagado = numero(inputPago.value);
            var resumenPagado = document.getElementById('resumen-pagado');
            var resumenSaldo = document.getElementById('resumen-saldo');

            if (resumenPagado) {
                resumenPagado.textContent = gs(pagado);
            }

            if (resumenSaldo) {
                resumenSaldo.textContent = gs(Math.max(0, total - pagado));
            }

            inputPago.max = total;
            inputPago.setCustomValidity(
                pagado > total ? 'El monto pagado no puede superar el total de la compra.' : ''
            );
        }

        var inputPagoInicial = document.getElementById('monto_pagado');

        if (inputPagoInicial) {
            inputPagoInicial.addEventListener('input', calcularTotal);
        }

        // ---------- Validación al enviar ----------

        function validar() {
            var lineas = contenedor.querySelectorAll('.js-linea');

            if (!lineas.length) {
                return 'Agregá al menos un producto.';
            }

            for (var i = 0; i < lineas.length; i++) {
                var info = datosLinea(lineas[i]);
                var numeroLinea = i + 1;

                if (!info.idProducto) {
                    return 'Elegí el producto en la línea ' + numeroLinea + '.';
                }

                if (!info.idPresentacion) {
                    return 'Elegí la presentación en la línea ' + numeroLinea + '.';
                }

                if (info.cantidad <= 0) {
                    return 'Ingresá una cantidad mayor que cero en la línea ' + numeroLinea + '.';
                }

                if (esCompra) {
                    var campoPrecio = lineas[i].querySelector('.js-precio');

                    if (campoPrecio.value === '' || info.precio < 0) {
                        return 'Ingresá el precio de compra en la línea ' + numeroLinea + '.';
                    }
                }
            }

            var total = calcularTotal();

            if (esCompra && total <= 0) {
                return 'El total de la compra debe ser mayor que cero.';
            }

            if (esCompra) {
                var inputPago = document.getElementById('monto_pagado');

                if (inputPago && numero(inputPago.value) > total) {
                    return 'El monto pagado no puede superar el total de la compra.';
                }
            }

            return revisarStock();
        }

        formulario.addEventListener('submit', function (evento) {
            var error = validar();

            if (error) {
                evento.preventDefault();
                alert(error);
                return;
            }

            var boton = formulario.querySelector('[type="submit"]');

            if (boton) {
                boton.disabled = true;
            }
        });

        agregarLinea();
        calcularTotal();

        return { agregarLinea: agregarLinea };
    }

    // -----------------------------------------------------------------
    // Pago a proveedor
    // -----------------------------------------------------------------

    function iniciarPago(formulario) {
        var monto = formulario.querySelector('[name="monto_pagado"]');
        var saldoDespues = document.getElementById('saldo-despues');

        if (!monto) {
            return;
        }

        var maximo = numero(monto.getAttribute('max'));

        function actualizar() {
            var valor = numero(monto.value);

            if (saldoDespues) {
                saldoDespues.textContent = gs(Math.max(0, maximo - valor));
            }

            if (valor > maximo) {
                monto.setCustomValidity('El monto no puede superar el saldo pendiente.');
            } else {
                monto.setCustomValidity('');
            }
        }

        monto.addEventListener('input', actualizar);

        formulario.addEventListener('submit', function (evento) {
            var valor = numero(monto.value);

            if (valor <= 0 || valor > maximo) {
                evento.preventDefault();
                alert('Ingresá un monto mayor que cero y que no supere el saldo pendiente (' + gs(maximo) + ').');
                return;
            }

            var boton = formulario.querySelector('[type="submit"]');

            if (boton) {
                boton.disabled = true;
            }
        });

        actualizar();
    }

    // -----------------------------------------------------------------
    // Listados con búsqueda y filtros en píldoras
    // -----------------------------------------------------------------

    function iniciarListado(contenedor) {
        var filas = Array.prototype.slice.call(contenedor.querySelectorAll('tbody tr[data-estado]'));
        var buscador = document.querySelector('[data-buscar]');
        var pildoras = Array.prototype.slice.call(document.querySelectorAll('[data-filtro]'));
        var vacio = document.querySelector('[data-sin-coincidencias]');
        var contador = document.querySelector('[data-contador]');
        var filtro = '';

        function aplicar() {
            var texto = buscador ? buscador.value.trim().toLowerCase() : '';
            var visibles = 0;

            filas.forEach(function (fila) {
                var okEstado = filtro === '' || fila.dataset.estado === filtro;
                var okTexto = texto === '' || (fila.dataset.texto || '').indexOf(texto) !== -1;
                var mostrar = okEstado && okTexto;

                fila.classList.toggle('tx-fila-oculta', !mostrar);

                if (mostrar) {
                    visibles++;
                }
            });

            if (vacio) {
                vacio.hidden = visibles !== 0;
            }

            if (contador) {
                contador.textContent = visibles + (visibles === 1 ? ' registro' : ' registros');
            }
        }

        pildoras.forEach(function (pildora) {
            pildora.addEventListener('click', function () {
                filtro = pildora.dataset.filtro || '';

                pildoras.forEach(function (otra) {
                    otra.classList.toggle('activa', otra === pildora);
                });

                aplicar();
            });
        });

        if (buscador) {
            buscador.addEventListener('input', aplicar);
        }

        aplicar();
    }

    // -----------------------------------------------------------------
    // Inicio
    // -----------------------------------------------------------------

    document.addEventListener('DOMContentLoaded', function () {
        var datos = leerDatos();

        var formCompra = document.getElementById('formCompra');
        var formVenta = document.getElementById('formVenta');
        var formPago = document.getElementById('formPago');
        var lista = document.querySelector('[data-lista]');

        if (formCompra) {
            iniciarLineas('compra', datos, formCompra);
        }

        if (formVenta) {
            iniciarLineas('venta', datos, formVenta);
        }

        if (formPago) {
            iniciarPago(formPago);
        }

        if (lista) {
            iniciarListado(lista);
        }
    });
})();
