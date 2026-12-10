/**
 * taller-pirapo :: transacciones.js
 * Compras, ventas, pagos a proveedor, entradas manuales de stock y listados de movimientos.
 * Integrado con TallerMoneda para parsear y mostrar importes en Guaranies (10.000, 150.000).
 */
(function () {
    'use strict';

    function leerDatos() {
        const nodo = document.getElementById('datos-transaccion');
        if (!nodo) {
            return {};
        }
        try {
            return JSON.parse(nodo.textContent || '{}');
        } catch (e) {
            return {};
        }
    }

    function numero(valor) {
        if (window.TallerMoneda && typeof window.TallerMoneda.parsearGs === 'function') {
            const gsParsed = window.TallerMoneda.parsearGs(valor);
            if (Number.isFinite(gsParsed)) {
                return gsParsed;
            }
        }
        const n = Number(valor);
        return Number.isFinite(n) ? n : 0;
    }

    function numeroDecimal(valor) {
        if (valor === null || valor === undefined || String(valor).trim() === '') {
            return 0;
        }
        const txt = String(valor).trim().replace(/\s+/g, '').replace(',', '.');
        const n = Number(txt);
        return Number.isFinite(n) ? n : 0;
    }

    function gs(valor) {
        if (window.TallerMoneda) {
            return window.TallerMoneda.formatearGs(valor, true);
        }
        return 'Gs. ' + Math.round(Number(valor) || 0).toLocaleString('es-PY');
    }

    function formatoNumero(valor, decimales) {
        return Number(valor).toLocaleString('es-PY', {
            maximumFractionDigits: decimales === undefined ? 2 : decimales
        });
    }

    function cantidadConUnidad(valor, unidad) {
        return formatoNumero(valor, 4) + (unidad ? ' ' + unidad : '');
    }

    function crearOpcion(valor, texto, datos) {
        const opcion = document.createElement('option');
        opcion.value = valor;
        opcion.textContent = texto;

        if (datos) {
            Object.keys(datos).forEach(function (clave) {
                opcion.dataset[clave] = datos[clave];
            });
        }
        return opcion;
    }

    function textoVariante(p) {
        const partes = [];
        if (p.marca) {
            partes.push(p.marca);
        }
        if (p.color) {
            partes.push(p.color);
        }
        if (p.codigo_variante) {
            partes.push('Cod. ' + p.codigo_variante);
        }
        if (p.descripcion_variante) {
            partes.push(p.descripcion_variante);
        }
        return partes.length ? partes.join(' · ') + ' — ' : '';
    }

    /* =========================================================================
       1. FORMULARIOS DE COMPRA Y VENTA CON LINEAS DINAMICAS
       ========================================================================= */
    function iniciarLineas(tipo, datos, formulario) {
        const esCompra = tipo === 'compra';
        const contenedor = document.getElementById('lineas');
        const plantilla = document.getElementById('plantilla-linea');
        const botonAgregar = document.getElementById('btn-agregar-linea');
        const textoTotal = document.getElementById('total-general');

        if (!contenedor || !plantilla) {
            return null;
        }

        const mapaProductosUnidad = {};
        const selectProdPlantilla = plantilla.content.querySelector('.js-producto');
        if (selectProdPlantilla) {
            Array.from(selectProdPlantilla.options).forEach(function (op) {
                if (op.value) {
                    mapaProductosUnidad[String(op.value)] = op.dataset.unidad || '';
                }
            });
        }

        const mapaPresentaciones = {};
        if (esCompra) {
            Object.keys(datos.presentaciones || {}).forEach(function (k) {
                (datos.presentaciones[k] || []).forEach(function (p) {
                    mapaPresentaciones[String(p.id_presentacion)] = p;
                });
            });
        } else {
            (datos.presentaciones || []).forEach(function (p) {
                mapaPresentaciones[String(p.id_presentacion)] = p;
            });
        }

        function datosLinea(linea) {
            const selectProducto = linea.querySelector('.js-producto');
            const selectPresentacion = linea.querySelector('.js-presentacion');
            const opcionPresentacion = selectPresentacion ? selectPresentacion.selectedOptions[0] : null;
            const d = opcionPresentacion ? opcionPresentacion.dataset : {};
            const idPres = selectPresentacion ? selectPresentacion.value : '';
            const presObj = idPres ? (mapaPresentaciones[String(idPres)] || null) : null;
            const inputPrecio = linea.querySelector('.js-precio');

            const factorVal = presObj && presObj.factor_conversion !== undefined
                ? numeroDecimal(presObj.factor_conversion)
                : (d.factor ? numeroDecimal(d.factor) : 0);
            const precioVentaVal = presObj && presObj.precio_venta !== undefined
                ? numero(presObj.precio_venta)
                : (d.precio ? numero(d.precio) : 0);
            const idVarianteVal = presObj && presObj.id_variante !== undefined && presObj.id_variante !== null
                ? String(presObj.id_variante)
                : (d.variante || '');
            const stockVal = presObj && presObj.stock !== undefined && presObj.stock !== null
                ? numeroDecimal(presObj.stock)
                : (d.stock !== undefined && d.stock !== '' ? numeroDecimal(d.stock) : null);

            return {
                idProducto: selectProducto ? selectProducto.value : '',
                unidad: linea.dataset.unidad || mapaProductosUnidad[String(selectProducto ? selectProducto.value : '')] || '',
                idPresentacion: idPres,
                idVariante: idVarianteVal,
                factor: factorVal,
                precioVenta: precioVentaVal,
                stock: stockVal,
                cantidad: numeroDecimal(linea.querySelector('.js-cantidad').value),
                precio: esCompra && inputPrecio ? numero(inputPrecio.value) : 0
            };
        }

        function precioDeLinea(info) {
            return esCompra ? info.precio : info.precioVenta;
        }

        function actualizarResumenPago(total) {
            const inputPago = document.getElementById('monto_pagado');
            if (!inputPago) {
                return;
            }

            const pagado = numero(inputPago.value);
            const resumenPagado = document.getElementById('resumen-pagado');
            const resumenSaldo = document.getElementById('resumen-saldo');

            if (resumenPagado) {
                resumenPagado.textContent = gs(pagado);
            }
            if (resumenSaldo) {
                resumenSaldo.textContent = gs(Math.max(0, total - pagado));
            }

            inputPago.setAttribute('data-max', String(Math.round(total)));
            inputPago.setCustomValidity(
                pagado > total ? 'El monto pagado no puede superar el total de la compra.' : ''
            );
        }

        function calcularTotal() {
            let totalBruto = 0;
            let descuentoTotal = 0;
            const cmPorCategoria = {};
            const infoLineas = [];
            const categoriasMap = datos.categorias || {};
            const reglas = datos.reglasDescuento || [];

            contenedor.querySelectorAll('.js-linea').forEach(function (linea) {
                const info = datosLinea(linea);
                const subtotalBruto = info.cantidad * precioDeLinea(info);
                totalBruto += subtotalBruto;
                infoLineas.push({ linea: linea, info: info, bruto: subtotalBruto });

                if (!esCompra && info.idProducto && info.idPresentacion && info.cantidad > 0 && info.factor > 0) {
                    const idCat = String(categoriasMap[info.idProducto] || '');
                    const unidad = String(info.unidad || '').toLowerCase();
                    const base = info.cantidad * info.factor;
                    const cm = unidad === 'cm' ? base : (unidad === 'm' ? base * 100 : 0);
                    if (idCat !== '' && cm > 0) {
                        cmPorCategoria[idCat] = (cmPorCategoria[idCat] || 0) + cm;
                    }
                }
            });

            if (!esCompra && reglas.length > 0) {
                const descuentoCat = {};
                Object.keys(cmPorCategoria).forEach(function (idCat) {
                    const totalCm = cmPorCategoria[idCat];
                    let mejorPorc = 0;
                    reglas.forEach(function (r) {
                        if (String(r.id_categoria) === idCat && totalCm >= numeroDecimal(r.cantidad_minima_cm)) {
                            const p = numeroDecimal(r.porcentaje);
                            if (p > mejorPorc) {
                                mejorPorc = p;
                            }
                        }
                    });
                    descuentoCat[idCat] = mejorPorc;
                });

                infoLineas.forEach(function (item) {
                    const idCat = String(categoriasMap[item.info.idProducto] || '');
                    const porc = descuentoCat[idCat] || 0;
                    const desc = porc > 0 ? Math.round(item.bruto * (porc / 100)) : 0;
                    descuentoTotal += desc;
                    const subEl = item.linea.querySelector('.js-subtotal');
                    if (subEl) {
                        subEl.textContent = gs(item.bruto - desc);
                    }
                });
            }

            const totalNeto = Math.max(0, totalBruto - descuentoTotal);
            const avisoDesc = document.getElementById('aviso-descuento');
            if (avisoDesc) {
                if (descuentoTotal > 0) {
                    avisoDesc.hidden = false;
                    avisoDesc.innerHTML = '<i class="bi bi-tags-fill"></i><span>Descuento automático aplicado por volumen: <strong>-' + gs(descuentoTotal) + '</strong></span>';
                } else {
                    avisoDesc.hidden = true;
                    avisoDesc.textContent = '';
                }
            }

            if (textoTotal) {
                textoTotal.textContent = gs(totalNeto);
            }

            if (esCompra) {
                actualizarResumenPago(totalNeto);
            }

            return totalNeto;
        }

        function revisarStock() {
            if (esCompra) {
                return null;
            }

            const usado = {};
            let primerError = null;

            contenedor.querySelectorAll('.js-linea').forEach(function (linea) {
                const info = datosLinea(linea);
                if (info.idVariante !== '' && info.factor > 0) {
                    usado[info.idVariante] = (usado[info.idVariante] || 0) + info.cantidad * info.factor;
                }
            });

            contenedor.querySelectorAll('.js-linea').forEach(function (linea) {
                const info = datosLinea(linea);
                const aviso = linea.querySelector('.js-aviso');
                const excede = info.stock !== null &&
                    info.idVariante !== '' &&
                    usado[info.idVariante] > info.stock + 0.0001;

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

        function actualizarLinea(linea) {
            const info = datosLinea(linea);
            const precio = precioDeLinea(info);
            const subEl = linea.querySelector('.js-subtotal');

            if (subEl) {
                subEl.textContent = gs(info.cantidad * precio);
            }

            const conversion = linea.querySelector('.js-info-conversion');
            if (conversion) {
                if (info.idPresentacion && info.cantidad > 0 && info.factor > 0) {
                    const base = info.cantidad * info.factor;
                    conversion.innerHTML = (esCompra ? 'Entra al inventario: ' : 'Descuenta del stock: ') +
                        '<strong>' + cantidadConUnidad(base, info.unidad) + '</strong>';
                } else {
                    conversion.textContent = '';
                }
            }

            if (!esCompra) {
                const campoPrecio = linea.querySelector('.js-precio-texto');
                if (campoPrecio) {
                    campoPrecio.value = info.idPresentacion ? gs(info.precioVenta) : '';
                }
            }

            calcularTotal();
            revisarStock();
        }

        function cargarPresentaciones(linea) {
            const selectProducto = linea.querySelector('.js-producto');
            const selectPresentacion = linea.querySelector('.js-presentacion');
            const opcionProducto = selectProducto.selectedOptions[0];
            const unidad = mapaProductosUnidad[String(selectProducto.value)] || (opcionProducto ? (opcionProducto.dataset.unidad || '') : '');
            const ayudaUnidad = linea.querySelector('.js-info-unidad');
            let lista = [];

            linea.dataset.unidad = unidad;
            selectPresentacion.innerHTML = '';
            linea.querySelector('.js-variante').value = '';

            if (!selectProducto.value) {
                selectPresentacion.appendChild(crearOpcion('', 'Primero elegí el producto'));
                if (ayudaUnidad) {
                    ayudaUnidad.textContent = esCompra ? 'Elegí el material que compraste.' : '';
                }
                if (window.TallerSelects && typeof window.TallerSelects.sincronizar === 'function') {
                    window.TallerSelects.sincronizar(selectPresentacion);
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
                let texto = textoVariante(p) + p.nombre_presentacion;
                if (esCompra) {
                    texto += ' (= ' + formatoNumero(p.factor_conversion, 4) + ' ' + unidad + ')';
                } else {
                    texto += ' — ' + gs(numeroDecimal(p.precio_venta));
                }

                selectPresentacion.appendChild(crearOpcion(p.id_presentacion, texto, {
                    factor: p.factor_conversion,
                    precio: p.precio_venta !== undefined ? p.precio_venta : '',
                    variante: p.id_variante !== undefined && p.id_variante !== null ? p.id_variante : '',
                    stock: p.stock !== undefined && p.stock !== null ? p.stock : ''
                }));
            });

            if (window.TallerSelects && typeof window.TallerSelects.sincronizar === 'function') {
                window.TallerSelects.sincronizar(selectPresentacion);
            }

            actualizarLinea(linea);
        }

        function alElegirPresentacion(linea) {
            const presentacion = linea.querySelector('.js-presentacion');
            const opcion = presentacion.selectedOptions[0];
            const presObj = presentacion.value ? (mapaPresentaciones[String(presentacion.value)] || null) : null;
            const infoStock = linea.querySelector('.js-info-stock');

            const idVar = presObj && presObj.id_variante != null
                ? String(presObj.id_variante)
                : (opcion ? (opcion.dataset.variante || '') : '');
            linea.querySelector('.js-variante').value = idVar;

            if (infoStock) {
                const stock = presObj && presObj.stock !== undefined && presObj.stock !== null
                    ? numeroDecimal(presObj.stock)
                    : (opcion && opcion.dataset.stock !== undefined && opcion.dataset.stock !== ''
                        ? numeroDecimal(opcion.dataset.stock)
                        : null);

                infoStock.innerHTML = presentacion.value && stock !== null
                    ? 'Stock disponible: <strong>' + cantidadConUnidad(stock, linea.dataset.unidad || '') + '</strong>'
                    : '';
            }

            if (presentacion.value) {
                linea.querySelector('.js-cantidad').focus();
            }

            actualizarLinea(linea);
        }

        function agregarLinea() {
            const linea = plantilla.content.firstElementChild.cloneNode(true);
            contenedor.appendChild(linea);
            if (window.TallerMoneda && typeof window.TallerMoneda.inicializarInputsMoneda === 'function') {
                window.TallerMoneda.inicializarInputsMoneda(linea);
            }
            if (window.TallerSelects && typeof window.TallerSelects.inicializar === 'function') {
                window.TallerSelects.inicializar(linea);
            }
            actualizarLinea(linea);
            return linea;
        }

        contenedor.addEventListener('change', function (evento) {
            const linea = evento.target.closest('.js-linea');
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
            const linea = evento.target.closest('.js-linea');
            if (linea && (evento.target.classList.contains('js-cantidad') ||
                evento.target.classList.contains('js-precio'))) {
                actualizarLinea(linea);
            }
        });

        contenedor.addEventListener('click', function (evento) {
            const boton = evento.target.closest('.js-quitar');
            if (!boton) {
                return;
            }
            if (contenedor.querySelectorAll('.js-linea').length <= 1) {
                window.alert('Debe existir al menos un producto en el formulario.');
                return;
            }
            boton.closest('.js-linea').remove();
            calcularTotal();
            revisarStock();
        });

        if (botonAgregar) {
            botonAgregar.addEventListener('click', agregarLinea);
        }

        const inputPagoInicial = document.getElementById('monto_pagado');
        if (inputPagoInicial) {
            inputPagoInicial.addEventListener('input', calcularTotal);
        }

        function validar() {
            const lineas = contenedor.querySelectorAll('.js-linea');
            if (!lineas.length) {
                return 'Agregá al menos un producto.';
            }

            for (let i = 0; i < lineas.length; i++) {
                const info = datosLinea(lineas[i]);
                const numeroLinea = i + 1;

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
                    const campoPrecio = lineas[i].querySelector('.js-precio');
                    if (!campoPrecio || campoPrecio.value.trim() === '' || info.precio < 0) {
                        return 'Ingresá el precio de compra en la línea ' + numeroLinea + '.';
                    }
                }
            }

            const total = calcularTotal();
            if (esCompra && total <= 0) {
                return 'El total de la compra debe ser mayor que cero.';
            }
            if (esCompra) {
                const inputPago = document.getElementById('monto_pagado');
                if (inputPago && numero(inputPago.value) > total) {
                    return 'El monto pagado no puede superar el total de la compra.';
                }
            }

            return revisarStock();
        }

        formulario.addEventListener('submit', function (evento) {
            const error = validar();
            if (error) {
                evento.preventDefault();
                window.alert(error);
                return;
            }
            const boton = formulario.querySelector('[type="submit"]');
            if (boton) {
                boton.disabled = true;
            }
        });

        agregarLinea();
        calcularTotal();
    }

    /* =========================================================================
       2. PAGO A PROVEEDOR
       ========================================================================= */
    function iniciarPago(formulario) {
        const monto = formulario.querySelector('[name="monto_pagado"]');
        const saldoDespues = document.getElementById('saldo-despues');
        if (!monto) {
            return;
        }

        const maximo = numero(monto.getAttribute('data-max') || monto.getAttribute('max'));

        function actualizar() {
            const valor = numero(monto.value);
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
            const valor = numero(monto.value);
            if (valor <= 0 || valor > maximo) {
                evento.preventDefault();
                window.alert('Ingresá un monto mayor que cero y que no supere el saldo pendiente (' + gs(maximo) + ').');
                return;
            }
            const boton = formulario.querySelector('[type="submit"]');
            if (boton) {
                boton.disabled = true;
            }
        });

        actualizar();
    }

    /* =========================================================================
       3. ENTRADA MANUAL DE INVENTARIO (FILTRO DE VARIANTES POR PRODUCTO)
       ========================================================================= */
    function iniciarEntradaManual(formulario) {
        const selProducto = document.getElementById('selectProductoEntrada');
        const selVariante = document.getElementById('selectVarianteEntrada');
        const unidadSpan = document.getElementById('unidadEntrada');

        if (!selProducto || !selVariante) {
            return;
        }

        const catalogoOriginal = (selVariante._opcionesOriginales && selVariante._opcionesOriginales.length)
            ? selVariante._opcionesOriginales.filter(function (o) { return o.value !== ''; })
            : Array.from(selVariante.querySelectorAll('option[data-producto]')).map(function (op) {
                return { value: op.value, text: op.textContent, dataset: Object.assign({}, op.dataset) };
            });

        const unidadesProdEntrada = {};
        Array.from(selProducto.options).forEach(function (op) {
            if (op.value) {
                unidadesProdEntrada[String(op.value)] = op.dataset.unidad || 'un.';
            }
        });

        function actualizarVariantes() {
            const idProd = selProducto.value;
            const opProd = selProducto.selectedOptions[0];
            const unidad = unidadesProdEntrada[String(idProd)] || (opProd ? (opProd.dataset.unidad || 'un.') : 'un.');

            if (unidadSpan) {
                unidadSpan.textContent = unidad;
            }

            const opcionesFiltradas = [{ value: '', text: 'Seleccionar variante...' }];
            let ultimaValida = '';

            catalogoOriginal.forEach(function (op) {
                const coincide = idProd !== '' && String((op.dataset && op.dataset.producto) || '') === String(idProd);
                if (coincide) {
                    opcionesFiltradas.push({ value: op.value, text: op.text });
                    ultimaValida = op.value;
                }
            });

            if (window.TallerSelects && selVariante.tomselect) {
                window.TallerSelects.sincronizar(selVariante, opcionesFiltradas);
                if (opcionesFiltradas.length === 2) {
                    selVariante.tomselect.setValue(String(ultimaValida), false);
                }
            } else {
                selVariante.value = '';
                Array.from(selVariante.querySelectorAll('option[data-producto]')).forEach(function (op) {
                    const coincide = idProd !== '' && String(op.dataset.producto) === String(idProd);
                    op.hidden = !coincide;
                    op.disabled = !coincide;
                });
                if (opcionesFiltradas.length === 2) {
                    selVariante.value = String(ultimaValida);
                }
            }
        }

        selProducto.addEventListener('change', actualizarVariantes);
        actualizarVariantes();
    }

    /* =========================================================================
       4. LISTADOS CON BUSQUEDA Y FILTROS EN PILDORAS ([data-lista])
       ========================================================================= */
    function iniciarListado(contenedor) {
        const filas = Array.prototype.slice.call(contenedor.querySelectorAll('tbody tr[data-estado]'));
        const buscador = document.querySelector('[data-buscar]');
        const pildoras = Array.prototype.slice.call(document.querySelectorAll('[data-filtro]'));
        const vacio = document.querySelector('[data-sin-coincidencias]');
        const contador = document.querySelector('[data-contador]');
        let filtro = '';

        function aplicar() {
            const texto = buscador ? buscador.value.trim().toLowerCase() : '';
            let visibles = 0;

            filas.forEach(function (fila) {
                const okEstado = filtro === '' || fila.dataset.estado === filtro;
                const okTexto = texto === '' || (fila.dataset.texto || '').toLowerCase().indexOf(texto) !== -1;
                const mostrar = okEstado && okTexto;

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

    document.addEventListener('DOMContentLoaded', function () {
        const datos = leerDatos();
        const formCompra = document.getElementById('formCompra');
        const formVenta = document.getElementById('formVenta');
        const formPago = document.getElementById('formPago');
        const formEntrada = document.getElementById('formEntrada');
        const lista = document.querySelector('[data-lista]');

        if (formCompra) {
            iniciarLineas('compra', datos, formCompra);
        }
        if (formVenta) {
            iniciarLineas('venta', datos, formVenta);
        }
        if (formPago) {
            iniciarPago(formPago);
        }
        if (formEntrada) {
            iniciarEntradaManual(formEntrada);
        }
        if (lista) {
            iniciarListado(lista);
        }
    });
})();
