<?php
$tiposReportes = $tiposReportes ?? [];
$tipoReporte   = (string) ($tipoReporte ?? '');
$tituloReporte = (string) ($tituloReporte ?? 'Seleccione un reporte');
$datosReporte  = $datosReporte ?? [];

// Preparar datos opcionales para graficos en Reportes
$configGraficos = [];
if ($tipoReporte === 'personas' && !empty($datosReporte['alumnasPorCurso'])) {
    $configGraficos['reporteBarra'] = [
        'etiquetas' => array_column($datosReporte['alumnasPorCurso'], 'nombre_curso'),
        'esMoneda'  => false,
        'datasets'  => [[
            'label'           => 'Alumnas activas',
            'data'            => array_map(static fn ($r) => (int) ($r['alumnas_activas'] ?? $r['total_alumnas'] ?? 0), $datosReporte['alumnasPorCurso']),
            'backgroundColor' => 'rgba(255, 92, 147, 0.88)',
            'borderRadius'    => 6,
        ]],
    ];
} elseif ($tipoReporte === 'mensualidades' && !empty($datosReporte['recaudacion'])) {
    $configGraficos['reporteBarra'] = [
        'etiquetas' => array_column($datosReporte['recaudacion'], 'mes'),
        'esMoneda'  => true,
        'datasets'  => [[
            'label'           => 'Recaudado (Gs.)',
            'data'            => array_map(static fn ($r) => (float) ($r['total_recaudado'] ?? 0), $datosReporte['recaudacion']),
            'backgroundColor' => 'rgba(94, 234, 212, 0.80)',
            'borderRadius'    => 6,
        ]],
    ];
} elseif ($tipoReporte === 'inventario' && !empty($datosReporte['valorPorCategoria'])) {
    $configGraficos['reporteTorta'] = [
        'etiquetas' => array_column($datosReporte['valorPorCategoria'], 'nombre_categoria'),
        'valores'   => array_map(static fn ($r) => (float) ($r['valor_inventario'] ?? 0), $datosReporte['valorPorCategoria']),
    ];
}
?>
<?= view('layouts/_head', ['titulo' => 'Reportes']) ?>

<body class="con-layout">
<div class="taller-layout">
    <?= view('layouts/_menu') ?>
    <?= view('layouts/_barra_superior') ?>

    <div class="encabezado-pagina">
        <div>
            <span class="etiqueta-modulo">Finanzas y Reportes</span>
            <h1>Centro de reportes</h1>
            <p>Consultá informes consolidados del taller listos para analizar o imprimir.</p>
        </div>

        <div class="acciones-encabezado">
            <?php if ($tipoReporte !== ''): ?>
                <button type="button" class="btn-taller btn-taller-primario" data-imprimir>
                    <i class="bi bi-printer"></i> Imprimir reporte
                </button>
            <?php endif; ?>
        </div>
    </div>

    <?= view('layouts/_alertas') ?>

    <section class="tarjeta-sistema mb-4 barra-no-imprimir">
        <div class="grupo-pildoras" role="navigation" aria-label="Seleccionar tipo de reporte">
            <?php foreach ($tiposReportes as $clave => $nombre): ?>
                <a href="<?= base_url('reportes?tipo=' . urlencode($clave)) ?>"
                   class="pildora-filtro <?= $tipoReporte === $clave ? 'activa' : '' ?>">
                    <?= esc($nombre) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if ($tipoReporte === ''): ?>
        <section class="tarjeta-sistema">
            <div class="reporte-vacio">
                <i class="bi bi-file-earmark-bar-graph"></i>
                <h2><?= esc($tituloReporte) ?></h2>
                <p>Elegí una de las categorías superiores para generar el informe correspondiente con sus filtros y totales.</p>
            </div>
        </section>

    <?php elseif ($tipoReporte === 'personas'): ?>
        <?php
        $personas     = $datosReporte['personas'] ?? [];
        $roles        = $datosReporte['roles'] ?? [];
        $cursos       = $datosReporte['cursos'] ?? [];
        $estados      = $datosReporte['estados'] ?? [];
        $totalPer     = (int) ($datosReporte['totalPersonas'] ?? 0);
        $totalAlu     = (int) ($datosReporte['totalAlumnas'] ?? 0);
        $totalCli     = (int) ($datosReporte['totalClientes'] ?? 0);
        $totalProv    = (int) ($datosReporte['totalProveedores'] ?? 0);
        ?>
        <div class="grid-kpi">
            <article class="tarjeta-kpi kpi-bordo"><span class="kpi-etiqueta">Personas filtradas</span><strong class="kpi-valor"><?= $totalPer ?></strong></article>
            <article class="tarjeta-kpi kpi-exito"><span class="kpi-etiqueta">Alumnas</span><strong class="kpi-valor"><?= $totalAlu ?></strong></article>
            <article class="tarjeta-kpi"><span class="kpi-etiqueta">Clientes</span><strong class="kpi-valor"><?= $totalCli ?></strong></article>
            <article class="tarjeta-kpi"><span class="kpi-etiqueta">Proveedores</span><strong class="kpi-valor"><?= $totalProv ?></strong></article>
        </div>

        <section class="tarjeta-sistema mb-4 barra-no-imprimir">
            <form action="<?= base_url('reportes') ?>" method="get" class="grid-formulario" data-sin-validacion>
                <input type="hidden" name="tipo" value="personas">
                <div class="campo-grupo">
                    <label for="buscar_per">Buscar</label>
                    <input type="search" id="buscar_per" name="buscar" value="<?= esc($datosReporte['buscar'] ?? '') ?>" placeholder="Nombre, CI, RUC o teléfono...">
                </div>
                <div class="campo-grupo">
                    <label for="rol_per">Rol</label>
                    <select id="rol_per" name="rol">
                        <option value="">Todos</option>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= esc($r['id_rol']) ?>" <?= (string) ($datosReporte['rolSeleccionado'] ?? '') === (string) $r['id_rol'] ? 'selected' : '' ?>>
                                <?= esc($r['nombre_rol']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="campo-grupo">
                    <label for="curso_per">Curso</label>
                    <select id="curso_per" name="curso">
                        <option value="">Todos</option>
                        <?php foreach ($cursos as $c): ?>
                            <option value="<?= esc($c['id_curso']) ?>" <?= (string) ($datosReporte['cursoSeleccionado'] ?? '') === (string) $c['id_curso'] ? 'selected' : '' ?>>
                                <?= esc($c['nombre_curso']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="campo-grupo">
                    <label for="est_per">Estado inscripción</label>
                    <select id="est_per" name="estado">
                        <option value="">Todos</option>
                        <?php foreach ($estados as $e): ?>
                            <option value="<?= esc($e['estado']) ?>" <?= ($datosReporte['estadoSeleccionado'] ?? '') === $e['estado'] ? 'selected' : '' ?>>
                                <?= esc($e['estado']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="campo-grupo campo-grupo-completo barra-acciones-form">
                    <a href="<?= base_url('reportes?tipo=personas') ?>" class="btn-taller btn-taller-suave btn-taller-sm">Limpiar</a>
                    <button type="submit" class="btn-taller btn-taller-primario btn-taller-sm"><i class="bi bi-funnel"></i> Filtrar</button>
                </div>
            </form>
        </section>

        <?php if (!empty($configGraficos['reporteBarra'])): ?>
            <section class="tarjeta-sistema tarjeta-grafico mb-4">
                <div class="tarjeta-cabecera">
                    <div class="tarjeta-icono"><i class="bi bi-bar-chart"></i></div>
                    <div><h2>Alumnas activas por curso</h2></div>
                </div>
                <div class="area-grafico"><canvas id="graficoReporteBarra"></canvas></div>
            </section>
        <?php endif; ?>

        <section class="tarjeta-sistema">
            <div class="tarjeta-cabecera">
                <div class="tarjeta-icono"><i class="bi bi-people"></i></div>
                <div><h2>Listado de personas (<?= count($personas) ?>)</h2></div>
            </div>
            <?php if (!empty($personas)): ?>
                <div class="tabla-contenedor">
                    <table class="tabla-sistema">
                        <thead>
                            <tr>
                                <th>Persona / Empresa</th>
                                <th>Documento</th>
                                <th>Teléfono</th>
                                <th>Roles</th>
                                <th>Cursos</th>
                                <th>Estado insc.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($personas as $p): ?>
                                <?php
                                $esJur = (($p['tipo_persona'] ?? 'Fisica') === 'Juridica');
                                $nom   = $esJur ? ($p['razon_social'] ?? '') : trim(($p['nombre'] ?? '') . ' ' . ($p['apellido'] ?? ''));
                                $doc   = $esJur ? ($p['ruc'] ?? '') : ($p['cedula'] ?? '');
                                ?>
                                <tr>
                                    <td><strong><?= esc($nom !== '' ? $nom : 'Sin nombre') ?></strong></td>
                                    <td class="texto-mono"><?= esc($doc !== '' ? $doc : '—') ?></td>
                                    <td><?= esc($p['telefono'] ?: '—') ?></td>
                                    <td><?= esc($p['roles'] ?: '—') ?></td>
                                    <td><?= esc($p['cursos'] ?: '—') ?></td>
                                    <td><?= esc($p['estados_inscripcion'] ?: '—') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="estado-vacio"><p>No hay resultados para los filtros aplicados.</p></div>
            <?php endif; ?>
        </section>

    <?php elseif ($tipoReporte === 'mensualidades'): ?>
        <?php
        $resumen       = $datosReporte['resumen'] ?? [];
        $mensualidades = $datosReporte['mensualidades'] ?? [];
        $anios         = $datosReporte['anios'] ?? [];
        $meses         = $datosReporte['meses'] ?? [];
        ?>
        <div class="grid-kpi">
            <article class="tarjeta-kpi kpi-bordo"><span class="kpi-etiqueta">Cuotas filtradas</span><strong class="kpi-valor"><?= (int) ($resumen['total_cuotas'] ?? 0) ?></strong></article>
            <article class="tarjeta-kpi kpi-exito"><span class="kpi-etiqueta">Total recaudado</span><strong class="kpi-valor"><?= esc(formatear_gs($resumen['total_recaudado'] ?? 0)) ?></strong></article>
            <article class="tarjeta-kpi kpi-error"><span class="kpi-etiqueta">Saldo pendiente</span><strong class="kpi-valor"><?= esc(formatear_gs($resumen['saldo_pendiente'] ?? 0)) ?></strong></article>
            <article class="tarjeta-kpi kpi-advertencia"><span class="kpi-etiqueta">Cuotas vencidas</span><strong class="kpi-valor"><?= (int) ($resumen['cuotas_vencidas'] ?? 0) ?></strong></article>
        </div>

        <section class="tarjeta-sistema mb-4 barra-no-imprimir">
            <form action="<?= base_url('reportes') ?>" method="get" class="grid-formulario" data-sin-validacion>
                <input type="hidden" name="tipo" value="mensualidades">
                <div class="campo-grupo">
                    <label for="buscar_men">Alumna</label>
                    <input type="search" id="buscar_men" name="buscar" value="<?= esc($datosReporte['buscar'] ?? '') ?>" placeholder="Nombre o apellido...">
                </div>
                <div class="campo-grupo">
                    <label for="anio_men">Año</label>
                    <select id="anio_men" name="anio">
                        <option value="">Todos</option>
                        <?php foreach ($anios as $a): ?>
                            <option value="<?= esc($a) ?>" <?= (string) ($datosReporte['anioSeleccionado'] ?? '') === (string) $a ? 'selected' : '' ?>><?= esc($a) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="campo-grupo">
                    <label for="mes_men">Mes</label>
                    <select id="mes_men" name="mes">
                        <option value="">Todos</option>
                        <?php foreach ($meses as $num => $nomMes): ?>
                            <option value="<?= esc($num) ?>" <?= (string) ($datosReporte['mesSeleccionado'] ?? '') === (string) $num ? 'selected' : '' ?>><?= esc($nomMes) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="campo-grupo">
                    <label for="est_men">Estado</label>
                    <select id="est_men" name="estado">
                        <option value="">Todos</option>
                        <?php foreach (['Pagada', 'Pendiente', 'Vencida', 'Anulada'] as $estOp): ?>
                            <option value="<?= esc($estOp) ?>" <?= ($datosReporte['estadoSeleccionado'] ?? '') === $estOp ? 'selected' : '' ?>><?= esc($estOp) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="campo-grupo campo-grupo-completo barra-acciones-form">
                    <a href="<?= base_url('reportes?tipo=mensualidades') ?>" class="btn-taller btn-taller-suave btn-taller-sm">Limpiar</a>
                    <button type="submit" class="btn-taller btn-taller-primario btn-taller-sm"><i class="bi bi-funnel"></i> Filtrar</button>
                </div>
            </form>
        </section>

        <?php if (!empty($configGraficos['reporteBarra'])): ?>
            <section class="tarjeta-sistema tarjeta-grafico mb-4">
                <div class="tarjeta-cabecera">
                    <div class="tarjeta-icono"><i class="bi bi-bar-chart"></i></div>
                    <div><h2>Recaudación por mes</h2></div>
                </div>
                <div class="area-grafico"><canvas id="graficoReporteBarra"></canvas></div>
            </section>
        <?php endif; ?>

        <section class="tarjeta-sistema">
            <div class="tarjeta-cabecera">
                <div class="tarjeta-icono"><i class="bi bi-calendar2-check"></i></div>
                <div><h2>Detalle de mensualidades (<?= count($mensualidades) ?>)</h2></div>
            </div>
            <?php if (!empty($mensualidades)): ?>
                <div class="tabla-contenedor">
                    <table class="tabla-sistema">
                        <thead>
                            <tr>
                                <th>Alumna</th>
                                <th>Curso</th>
                                <th>Período</th>
                                <th>Estado</th>
                                <th class="num">Cuota</th>
                                <th class="num">Pagado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mensualidades as $m): ?>
                                <?php
                                $est = (string) ($m['estado'] ?? '');
                                $cls = $est === 'Pagada' ? 'estado-ok' : ($est === 'Pendiente' ? 'estado-alerta' : 'estado-error');
                                ?>
                                <tr>
                                    <td><strong><?= esc(($m['nombre'] ?? '') . ' ' . ($m['apellido'] ?? '')) ?></strong></td>
                                    <td><?= esc($m['nombre_curso'] ?? '—') ?></td>
                                    <td><?= esc(($m['mes'] ?? '') . ' ' . ($m['anio'] ?? '')) ?></td>
                                    <td><span class="estado-badge <?= $cls ?>"><?= esc($est) ?></span></td>
                                    <td class="num"><?= esc(formatear_gs($m['monto'] ?? 0)) ?></td>
                                    <td class="num"><strong><?= esc(formatear_gs($m['total_pagado'] ?? 0)) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="estado-vacio"><p>No se encontraron mensualidades con los filtros actuales.</p></div>
            <?php endif; ?>
        </section>

    <?php elseif ($tipoReporte === 'inventario'): ?>
        <?php
        $resumen    = $datosReporte['resumen'] ?? [];
        $productos  = $datosReporte['productos'] ?? [];
        $categorias = $datosReporte['categorias'] ?? [];
        ?>
        <div class="grid-kpi">
            <article class="tarjeta-kpi kpi-bordo"><span class="kpi-etiqueta">Total productos</span><strong class="kpi-valor"><?= (int) ($resumen['total_productos'] ?? 0) ?></strong></article>
            <article class="tarjeta-kpi kpi-exito"><span class="kpi-etiqueta">Disponibles</span><strong class="kpi-valor"><?= (int) ($resumen['productos_disponibles'] ?? 0) ?></strong></article>
            <article class="tarjeta-kpi kpi-advertencia"><span class="kpi-etiqueta">Stock bajo / Sin stock</span><strong class="kpi-valor"><?= (int) ($resumen['productos_stock_bajo'] ?? 0) ?> / <?= (int) ($resumen['productos_sin_stock'] ?? 0) ?></strong></article>
            <article class="tarjeta-kpi kpi-exito"><span class="kpi-etiqueta">Valorización estimada</span><strong class="kpi-valor"><?= esc(formatear_gs($resumen['valor_total_inventario'] ?? 0)) ?></strong></article>
        </div>

        <section class="tarjeta-sistema mb-4 barra-no-imprimir">
            <form action="<?= base_url('reportes') ?>" method="get" class="grid-formulario" data-sin-validacion>
                <input type="hidden" name="tipo" value="inventario">
                <div class="campo-grupo">
                    <label for="buscar_inv">Producto</label>
                    <input type="search" id="buscar_inv" name="buscar" value="<?= esc($datosReporte['buscar'] ?? '') ?>" placeholder="Nombre o categoría...">
                </div>
                <div class="campo-grupo">
                    <label for="cat_inv">Categoría</label>
                    <select id="cat_inv" name="categoria">
                        <option value="">Todas</option>
                        <?php foreach ($categorias as $c): ?>
                            <option value="<?= esc($c['id_categoria']) ?>" <?= (string) ($datosReporte['categoriaSeleccionada'] ?? '') === (string) $c['id_categoria'] ? 'selected' : '' ?>>
                                <?= esc($c['nombre_categoria']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="campo-grupo">
                    <label for="est_inv">Estado stock</label>
                    <select id="est_inv" name="estado">
                        <option value="">Todos</option>
                        <?php foreach (['Disponible', 'Stock bajo', 'Sin stock'] as $estOp): ?>
                            <option value="<?= esc($estOp) ?>" <?= ($datosReporte['estadoSeleccionado'] ?? '') === $estOp ? 'selected' : '' ?>><?= esc($estOp) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="campo-grupo campo-grupo-completo barra-acciones-form">
                    <a href="<?= base_url('reportes?tipo=inventario') ?>" class="btn-taller btn-taller-suave btn-taller-sm">Limpiar</a>
                    <button type="submit" class="btn-taller btn-taller-primario btn-taller-sm"><i class="bi bi-funnel"></i> Filtrar</button>
                </div>
            </form>
        </section>

        <?php if (!empty($configGraficos['reporteTorta'])): ?>
            <section class="tarjeta-sistema tarjeta-grafico mb-4">
                <div class="tarjeta-cabecera">
                    <div class="tarjeta-icono"><i class="bi bi-pie-chart"></i></div>
                    <div><h2>Valorización por categoría</h2></div>
                </div>
                <div class="area-grafico"><canvas id="graficoReporteTorta"></canvas></div>
            </section>
        <?php endif; ?>

        <section class="tarjeta-sistema">
            <div class="tarjeta-cabecera">
                <div class="tarjeta-icono"><i class="bi bi-box-seam"></i></div>
                <div><h2>Inventario valorizado (<?= count($productos) ?>)</h2></div>
            </div>
            <?php if (!empty($productos)): ?>
                <div class="tabla-contenedor">
                    <table class="tabla-sistema">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th class="num">Stock</th>
                                <th>Estado</th>
                                <th class="num">Costo prom.</th>
                                <th class="num">Valor total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productos as $pr): ?>
                                <?php
                                $estPr = (string) ($pr['estado_stock'] ?? 'Sin stock');
                                $clsPr = $estPr === 'Disponible' ? 'estado-ok' : ($estPr === 'Stock bajo' ? 'estado-alerta' : 'estado-error');
                                $stk   = rtrim(rtrim(number_format((float) ($pr['stock_actual'] ?? 0), 2, ',', '.'), '0'), ',');
                                $abrev = $pr['abreviatura'] ?? ($pr['nombre_unidad'] ?? '');
                                ?>
                                <tr>
                                    <td><strong><?= esc($pr['nombre_producto']) ?></strong></td>
                                    <td><?= esc($pr['nombre_categoria']) ?></td>
                                    <td class="num"><?= esc($stk) ?> <?= esc($abrev) ?></td>
                                    <td><span class="estado-badge <?= $clsPr ?>"><?= esc($estPr) ?></span></td>
                                    <td class="num"><?= $pr['costo_promedio'] !== null ? esc(formatear_gs($pr['costo_promedio'])) : '<span class="texto-suave">Sin compras</span>' ?></td>
                                    <td class="num"><strong><?= esc(formatear_gs($pr['valor_inventario'] ?? 0)) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="estado-vacio"><p>No se encontraron productos.</p></div>
            <?php endif; ?>
        </section>

    <?php elseif ($tipoReporte === 'compras'): ?>
        <?php
        $resumen = $datosReporte['resumen'] ?? [];
        $compras = $datosReporte['compras'] ?? [];
        ?>
        <div class="grid-kpi">
            <article class="tarjeta-kpi kpi-bordo"><span class="kpi-etiqueta">Compras</span><strong class="kpi-valor"><?= (int) ($resumen['total_compras'] ?? 0) ?></strong></article>
            <article class="tarjeta-kpi"><span class="kpi-etiqueta">Monto total</span><strong class="kpi-valor"><?= esc(formatear_gs($resumen['monto_total'] ?? 0)) ?></strong></article>
            <article class="tarjeta-kpi kpi-exito"><span class="kpi-etiqueta">Total pagado</span><strong class="kpi-valor"><?= esc(formatear_gs($resumen['total_pagado'] ?? 0)) ?></strong></article>
            <article class="tarjeta-kpi kpi-error"><span class="kpi-etiqueta">Saldo pendiente</span><strong class="kpi-valor"><?= esc(formatear_gs($resumen['saldo_pendiente'] ?? 0)) ?></strong></article>
        </div>

        <section class="tarjeta-sistema mb-4 barra-no-imprimir">
            <form action="<?= base_url('reportes') ?>" method="get" class="grid-formulario" data-sin-validacion>
                <input type="hidden" name="tipo" value="compras">
                <div class="campo-grupo">
                    <label for="buscar_com">Proveedor o producto</label>
                    <input type="search" id="buscar_com" name="buscar" value="<?= esc($datosReporte['buscar'] ?? '') ?>" placeholder="Buscar...">
                </div>
                <div class="campo-grupo">
                    <label for="desde_com">Desde</label>
                    <input type="date" id="desde_com" name="desde" value="<?= esc($datosReporte['desde'] ?? '') ?>">
                </div>
                <div class="campo-grupo">
                    <label for="hasta_com">Hasta</label>
                    <input type="date" id="hasta_com" name="hasta" value="<?= esc($datosReporte['hasta'] ?? '') ?>">
                </div>
                <div class="campo-grupo">
                    <label for="est_com">Estado</label>
                    <select id="est_com" name="estado">
                        <option value="">Todos</option>
                        <?php foreach (['Pagada', 'Parcial', 'Pendiente'] as $estOp): ?>
                            <option value="<?= esc($estOp) ?>" <?= ($datosReporte['estadoSeleccionado'] ?? '') === $estOp ? 'selected' : '' ?>><?= esc($estOp) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="campo-grupo campo-grupo-completo barra-acciones-form">
                    <a href="<?= base_url('reportes?tipo=compras') ?>" class="btn-taller btn-taller-suave btn-taller-sm">Limpiar</a>
                    <button type="submit" class="btn-taller btn-taller-primario btn-taller-sm"><i class="bi bi-funnel"></i> Filtrar</button>
                </div>
            </form>
        </section>

        <section class="tarjeta-sistema">
            <div class="tarjeta-cabecera">
                <div class="tarjeta-icono"><i class="bi bi-bag-check"></i></div>
                <div><h2>Detalle de compras (<?= count($compras) ?>)</h2></div>
            </div>
            <?php if (!empty($compras)): ?>
                <div class="tabla-contenedor">
                    <table class="tabla-sistema">
                        <thead>
                            <tr>
                                <th>Compra</th>
                                <th>Fecha</th>
                                <th>Proveedor</th>
                                <th>Productos</th>
                                <th class="num">Total</th>
                                <th class="num">Pagado</th>
                                <th class="num">Saldo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($compras as $c): ?>
                                <tr>
                                    <td class="id-registro">#<?= esc($c['id_compra']) ?></td>
                                    <td><?= !empty($c['fecha_compra']) ? esc(date('d/m/Y', strtotime($c['fecha_compra']))) : '—' ?></td>
                                    <td><strong><?= esc($c['proveedor'] ?? 'Sin proveedor') ?></strong></td>
                                    <td><?= esc($c['productos_comprados'] ?? '—') ?></td>
                                    <td class="num"><?= esc(formatear_gs($c['total'] ?? 0)) ?></td>
                                    <td class="num"><?= esc(formatear_gs($c['total_pagado'] ?? 0)) ?></td>
                                    <td class="num"><strong><?= esc(formatear_gs($c['saldo_pendiente'] ?? 0)) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="estado-vacio"><p>No hay compras registradas para esos filtros.</p></div>
            <?php endif; ?>
        </section>

    <?php elseif ($tipoReporte === 'ventas'): ?>
        <?php
        $resumen = $datosReporte['resumen'] ?? [];
        $ventas  = $datosReporte['ventas'] ?? [];
        ?>
        <div class="grid-kpi">
            <article class="tarjeta-kpi kpi-bordo"><span class="kpi-etiqueta">Ventas</span><strong class="kpi-valor"><?= (int) ($resumen['total_ventas'] ?? 0) ?></strong></article>
            <article class="tarjeta-kpi"><span class="kpi-etiqueta">Total vendido</span><strong class="kpi-valor"><?= esc(formatear_gs($resumen['monto_total'] ?? 0)) ?></strong></article>
            <article class="tarjeta-kpi kpi-exito"><span class="kpi-etiqueta">Total cobrado</span><strong class="kpi-valor"><?= esc(formatear_gs($resumen['total_cobrado'] ?? 0)) ?></strong></article>
            <article class="tarjeta-kpi kpi-advertencia"><span class="kpi-etiqueta">Saldo por cobrar</span><strong class="kpi-valor"><?= esc(formatear_gs($resumen['saldo_pendiente'] ?? 0)) ?></strong></article>
        </div>

        <section class="tarjeta-sistema mb-4 barra-no-imprimir">
            <form action="<?= base_url('reportes') ?>" method="get" class="grid-formulario" data-sin-validacion>
                <input type="hidden" name="tipo" value="ventas">
                <div class="campo-grupo">
                    <label for="buscar_ven">Cliente o cédula</label>
                    <input type="search" id="buscar_ven" name="buscar" value="<?= esc($datosReporte['buscar'] ?? '') ?>" placeholder="Buscar...">
                </div>
                <div class="campo-grupo">
                    <label for="desde_ven">Desde</label>
                    <input type="date" id="desde_ven" name="desde" value="<?= esc($datosReporte['desde'] ?? '') ?>">
                </div>
                <div class="campo-grupo">
                    <label for="hasta_ven">Hasta</label>
                    <input type="date" id="hasta_ven" name="hasta" value="<?= esc($datosReporte['hasta'] ?? '') ?>">
                </div>
                <div class="campo-grupo">
                    <label for="est_ven">Estado</label>
                    <select id="est_ven" name="estado">
                        <option value="">Todos</option>
                        <?php foreach (['Pagada', 'Parcial', 'Pendiente'] as $estOp): ?>
                            <option value="<?= esc($estOp) ?>" <?= ($datosReporte['estadoSeleccionado'] ?? '') === $estOp ? 'selected' : '' ?>><?= esc($estOp) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="campo-grupo campo-grupo-completo barra-acciones-form">
                    <a href="<?= base_url('reportes?tipo=ventas') ?>" class="btn-taller btn-taller-suave btn-taller-sm">Limpiar</a>
                    <button type="submit" class="btn-taller btn-taller-primario btn-taller-sm"><i class="bi bi-funnel"></i> Filtrar</button>
                </div>
            </form>
        </section>

        <section class="tarjeta-sistema">
            <div class="tarjeta-cabecera">
                <div class="tarjeta-icono"><i class="bi bi-receipt"></i></div>
                <div><h2>Detalle de ventas (<?= count($ventas) ?>)</h2></div>
            </div>
            <?php if (!empty($ventas)): ?>
                <div class="tabla-contenedor">
                    <table class="tabla-sistema">
                        <thead>
                            <tr>
                                <th>Venta</th>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Estado</th>
                                <th class="num">Total</th>
                                <th class="num">Cobrado</th>
                                <th class="num">Saldo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ventas as $v): ?>
                                <?php
                                $estV = (string) ($v['estado_reporte'] ?? 'Pendiente');
                                $clsV = $estV === 'Pagada' ? 'estado-ok' : ($estV === 'Parcial' ? 'estado-alerta' : 'estado-error');
                                ?>
                                <tr>
                                    <td class="id-registro">#<?= esc($v['id_venta']) ?></td>
                                    <td><?= !empty($v['fecha_venta']) ? esc(date('d/m/Y', strtotime($v['fecha_venta']))) : '—' ?></td>
                                    <td><strong><?= esc(trim(($v['nombre'] ?? '') . ' ' . ($v['apellido'] ?? ''))) ?></strong></td>
                                    <td><span class="estado-badge <?= $clsV ?>"><?= esc($estV) ?></span></td>
                                    <td class="num"><?= esc(formatear_gs($v['total'] ?? 0)) ?></td>
                                    <td class="num"><?= esc(formatear_gs($v['total_cobrado'] ?? 0)) ?></td>
                                    <td class="num"><strong><?= esc(formatear_gs($v['saldo_pendiente'] ?? 0)) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="estado-vacio"><p>No hay ventas registradas para esos filtros.</p></div>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <?php if (!empty($configGraficos)): ?>
        <script type="application/json" id="datos-graficos"><?= json_encode($configGraficos, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?></script>
    <?php endif; ?>

<?= view('layouts/_pie', ['conGraficos' => !empty($configGraficos), 'extraJs' => !empty($configGraficos) ? ['assets/js/graficos.js'] : []]) ?>
