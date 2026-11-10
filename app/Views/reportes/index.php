<?php

$datosReporte = $datosReporte ?? [];
$tiposReportes = $tiposReportes ?? [];
$tipoReporte = $tipoReporte ?? '';
$tituloReporte = $tituloReporte ?? 'Reporte';

$normalizarFila = static function ($fila) {
    if (is_object($fila)) {
        return get_object_vars($fila);
    }

    if (is_array($fila)) {
        return $fila;
    }

    return ['valor' => $fila];
};

$etiquetaCampo = static function ($campo) {
    $etiquetas = [
        'alumnasPorCurso' => 'Alumnas por curso',
        'valorPorCategoria' => 'Valor del inventario por categoría',
        'total_personas' => 'Total de personas',
        'total_alumnas' => 'Total de alumnas',
        'total_compras' => 'Total de compras',
        'total_ventas' => 'Total de ventas',
        'total_recaudado' => 'Total recaudado',
        'total_cobrado' => 'Total cobrado',
        'saldo_pendiente' => 'Saldo pendiente',
        'valor_inventario' => 'Valor del inventario',
        'productos_sin_costo' => 'Productos sin costo registrado',
        'costo_total_compras' => 'Costo total de compras',
        'mensualidades_pagadas' => 'Mensualidades pagadas',
        'mensualidades_pendientes' => 'Mensualidades pendientes',
        'mensualidades_vencidas' => 'Mensualidades vencidas',
        'productos_comprados' => 'Productos comprados',
        'ventas_pagadas' => 'Ventas pagadas',
        'ventas_parciales' => 'Ventas parciales',
        'ventas_pendientes' => 'Ventas pendientes',
        'compras_pagadas' => 'Compras pagadas',
        'compras_parciales' => 'Compras parciales',
        'compras_pendientes' => 'Compras pendientes',
    ];

    return $etiquetas[$campo] ?? ucfirst(str_replace('_', ' ', $campo));
};

$mostrarValor = static function ($valor, $campo = '') {

    if ($valor === null || $valor === '') {
        return '—';
    }

    if (is_bool($valor)) {
        return $valor ? 'Sí' : 'No';
    }

    if (is_array($valor) || is_object($valor)) {
        return json_encode($valor, JSON_UNESCAPED_UNICODE);
    }

    $camposMonetarios = [
        'monto',
        'monto_total',
        'total',
        'total_pagado',
        'total_recaudado',
        'saldo_pendiente',
        'total_abonado',
        'total_cobrado',
        'costo_total_compras',
        'valor_inventario',
        'valor_total_inventario',
        'precio',
        'precio_compra',
        'precio_venta',
        'subtotal',
    ];

    if (in_array($campo, $camposMonetarios, true) && is_numeric($valor)) {
        return 'Gs. ' . number_format((float) $valor, 0, ',', '.');
    }

    $camposCantidad = [
        'stock_actual',
        'cantidad',
        'cantidad_comprada',
        'cantidad_ingresada',
        'cantidad_vendida',
        'cantidad_disponible',
        'factor_conversion',
    ];

    if (in_array($campo, $camposCantidad, true) && is_numeric($valor)) {
        return rtrim(
            rtrim(number_format((float) $valor, 2, ',', '.'), '0'),
            ','
        );
    }

    $camposDecimales = [
        'costo_promedio',
        'costo_unitario',
        'precio_promedio',
    ];

    if (in_array($campo, $camposDecimales, true) && is_numeric($valor)) {
        return 'Gs. ' . number_format((float) $valor, 2, ',', '.');
    }

    $camposContadores = [
        'cantidad_personas',
        'cantidad_alumnas',
        'total_registros',
        'cantidad_productos',
    ];

    if (in_array($campo, $camposContadores, true) && is_numeric($valor)) {
        return number_format((float) $valor, 0, ',', '.');
    }

    return (string) $valor;
};

// --------------------------------------------------
// PREPARACIÓN DE DATOS PARA LOS GRÁFICOS
// --------------------------------------------------

$normalizarColeccion = static function ($coleccion) use ($normalizarFila) {
    if (!is_array($coleccion)) {
        return [];
    }

    return array_map($normalizarFila, $coleccion);
};

$obtenerNumero = static function ($datos, $claves) {
    foreach ($claves as $clave) {
        if (isset($datos[$clave]) && is_numeric($datos[$clave])) {
            return (float) $datos[$clave];
        }
    }

    return 0;
};

$resumenGrafico = $datosReporte['resumen'] ?? [];

if (is_object($resumenGrafico)) {
    $resumenGrafico = get_object_vars($resumenGrafico);
}

if (!is_array($resumenGrafico)) {
    $resumenGrafico = [];
}

// Personas: alumnas por curso.
$filasCursos = $normalizarColeccion(
    $datosReporte['alumnasPorCurso'] ?? []
);

$graficoPersonas = [
    'labels' => [],
    'valores' => []
];

foreach ($filasCursos as $fila) {
    $graficoPersonas['labels'][] =
        $fila['nombre_curso'] ?? 'Curso sin nombre';

    $graficoPersonas['valores'][] =
        (int) ($fila['total_alumnas'] ?? 0);
}

// Mensualidades: distribución por estado.
$graficoMensualidades = [
    'labels' => ['Pagadas', 'Pendientes', 'Vencidas'],
    'valores' => [
        $obtenerNumero($resumenGrafico, ['cuotas_pagadas', 'mensualidades_pagadas']),
        $obtenerNumero($resumenGrafico, ['cuotas_pendientes', 'mensualidades_pendientes']),
        $obtenerNumero($resumenGrafico, ['cuotas_vencidas', 'mensualidades_vencidas'])
    ]
];

// Mensualidades: recaudación por mes.
$filasRecaudacion = $normalizarColeccion(
    $datosReporte['recaudacion'] ?? []
);

$graficoRecaudacion = [
    'labels' => [],
    'valores' => []
];

foreach ($filasRecaudacion as $fila) {
    $graficoRecaudacion['labels'][] =
        $fila['mes'] ?? 'Sin mes';

    $graficoRecaudacion['valores'][] =
        (float) ($fila['total_recaudado'] ?? 0);
}

// Inventario: valor por categoría.
$filasCategorias = $normalizarColeccion(
    $datosReporte['valorPorCategoria'] ?? []
);

$graficoInventario = [
    'labels' => [],
    'valores' => []
];

foreach ($filasCategorias as $fila) {
    $graficoInventario['labels'][] =
        $fila['nombre_categoria'] ?? 'Sin categoría';

    $graficoInventario['valores'][] =
        (float) ($fila['valor_inventario'] ?? 0);
}

// Compras: distribución por estado.
$graficoCompras = [
    'labels' => ['Pagadas', 'Parciales', 'Pendientes'],
    'valores' => [
        $obtenerNumero($resumenGrafico, ['compras_pagadas']),
        $obtenerNumero($resumenGrafico, ['compras_parciales']),
        $obtenerNumero($resumenGrafico, ['compras_pendientes'])
    ]
];

// Ventas: distribución por estado.
$graficoVentas = [
    'labels' => ['Pagadas', 'Parciales', 'Pendientes'],
    'valores' => [
        $obtenerNumero($resumenGrafico, ['ventas_pagadas']),
        $obtenerNumero($resumenGrafico, ['ventas_parciales']),
        $obtenerNumero($resumenGrafico, ['ventas_pendientes'])
    ]
];

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reportes | Taller de Confección Municipal de Pirapó</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        
/* GRÁFICOS DEL CENTRO DE REPORTES */

.contenedor-graficos {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
    margin-top: 22px;
}

.tarjeta-grafico {
    background: #ffffff;
    border: 1px solid #e9ebf1;
    border-radius: 12px;
    padding: 22px;
    min-width: 0;
    box-shadow: 0 3px 12px rgba(30, 40, 70, 0.04);
}

.tarjeta-grafico h3 {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 5px;
}

.tarjeta-grafico p {
    font-size: 12px;
    color: #929bad;
    margin-bottom: 18px;
}

.grafico-ancho {
    grid-column: span 2;
}

.area-grafico {
    position: relative;
    width: 100%;
    height: 290px;
}

@media (max-width: 850px) {
    .contenedor-graficos {
        grid-template-columns: 1fr;
    }

    .grafico-ancho {
        grid-column: span 1;
    }
}

        :root {
            --bordo: #54283f;
            --bordo-oscuro: #351b2b;
            --bordo-claro: #79435e;
            --rosa: #c96c8b;
            --rosa-suave: #f8edf1;
            --crema: #fcfaf8;
            --texto: #382b33;
            --texto-secundario: #81747c;
            --borde: #eee5e9;
            --blanco: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--crema);
            color: var(--texto);
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            padding: 25px 18px;
            background: linear-gradient(180deg, var(--bordo), var(--bordo-oscuro));
            color: white;
            transition: transform .3s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 8px 28px;
            border-bottom: 1px solid rgba(255,255,255,.14);
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 13px;
            background: rgba(255,255,255,.13);
            font-size: 22px;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 17px;
            line-height: 1.2;
        }

        .brand-subtitle {
            display: block;
            margin-top: 4px;
            color: rgba(255,255,255,.65);
            font-size: 10px;
            letter-spacing: .5px;
        }

        .menu-label {
            margin: 28px 10px 12px;
            color: rgba(255,255,255,.48);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 5px;
            padding: 12px 13px;
            border-radius: 10px;
            color: rgba(255,255,255,.76);
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .sidebar .nav-link i {
            width: 20px;
            font-size: 17px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,.13);
            color: white;
        }

        .sidebar .nav-link.active {
            box-shadow: inset 3px 0 var(--rosa);
        }

        .sidebar-bottom {
            position: absolute;
            right: 18px;
            bottom: 22px;
            left: 18px;
            padding: 15px 12px;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 12px;
            color: rgba(255,255,255,.72);
            font-size: 11px;
            line-height: 1.6;
        }

        .main-content {
            min-height: 100vh;
            margin-left: 255px;
        }

        .topbar {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 14px 35px;
            background: var(--blanco);
            border-bottom: 1px solid var(--borde);
        }

        .breadcrumb-text {
            color: var(--texto-secundario);
            font-size: 12px;
        }

        .breadcrumb-text strong {
            color: var(--bordo);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            font-weight: 600;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--rosa-suave);
            color: var(--bordo);
            font-size: 17px;
        }

        .btn-menu {
            display: none;
            border: none;
            background: transparent;
            color: var(--bordo);
            font-size: 23px;
        }

        .page-container {
            padding: 34px 35px 25px;
        }

        .page-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 27px;
        }

        .page-eyebrow {
            margin-bottom: 7px;
            color: var(--rosa);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            color: var(--bordo-oscuro);
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 600;
        }

        .page-description {
            max-width: 650px;
            margin-top: 8px;
            color: var(--texto-secundario);
            font-size: 13px;
            line-height: 1.7;
        }

        .date-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border: 1px solid var(--borde);
            border-radius: 10px;
            background: white;
            color: var(--texto-secundario);
            font-size: 12px;
            white-space: nowrap;
        }

        .help-banner {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 27px;
            padding: 17px 20px;
            border: 1px solid #f0dce4;
            border-radius: 13px;
            background: linear-gradient(100deg, #fff7fa, #fffdfc);
        }

        .help-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 12px;
            background: var(--rosa-suave);
            color: var(--bordo);
            font-size: 20px;
        }

        .help-banner strong {
            display: block;
            margin-bottom: 3px;
            color: var(--bordo);
            font-size: 13px;
        }

        .help-banner p {
            margin: 0;
            color: var(--texto-secundario);
            font-size: 12px;
            line-height: 1.5;
        }

        .section-heading {
            margin-bottom: 15px;
            color: var(--bordo-oscuro);
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            font-weight: 600;
        }

        .report-selector {
            margin-bottom: 22px;
            padding: 22px;
            border: 1px solid var(--borde);
            border-radius: 15px;
            background: white;
            box-shadow: 0 4px 15px rgba(53,27,43,.035);
        }

        .report-selector label,
        .report-filters label {
            margin-bottom: 7px;
            color: var(--bordo);
            font-size: 12px;
            font-weight: 700;
        }

        .report-selector .form-select,
        .report-filters .form-select,
        .report-filters .form-control {
            min-height: 40px;
            border-color: var(--borde);
            color: var(--texto);
            font-size: 12px;
        }

        .report-selector .form-select {
            min-height: 44px;
        }

        .report-selector .form-select:focus,
        .report-filters .form-select:focus,
        .report-filters .form-control:focus {
            border-color: var(--rosa);
            box-shadow: 0 0 0 3px rgba(201,108,139,.12);
        }

        .btn-report {
            min-height: 44px;
            padding: 0 20px;
            border: none;
            border-radius: 9px;
            background: var(--bordo);
            color: white;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-report:hover {
            background: var(--bordo-claro);
            color: white;
        }

        .report-content {
            min-height: 220px;
            padding: 25px;
            border: 1px solid var(--borde);
            border-radius: 15px;
            background: white;
        }

        .report-content h2 {
            margin-bottom: 8px;
            color: var(--bordo-oscuro);
            font-family: 'Playfair Display', serif;
            font-size: 21px;
        }

        .report-content p {
            color: var(--texto-secundario);
            font-size: 13px;
            line-height: 1.6;
        }

        .report-empty {
            padding: 35px 15px;
            text-align: center;
        }

        .report-empty i {
            display: block;
            margin-bottom: 12px;
            color: var(--rosa);
            font-size: 35px;
        }

        .report-filters {
            margin-bottom: 25px;
            padding: 20px;
            border: 1px solid var(--borde);
            border-radius: 12px;
            background: var(--crema);
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .summary-card {
            padding: 17px;
            border: 1px solid var(--borde);
            border-radius: 12px;
            background: white;
        }

        .summary-card span {
            display: block;
            margin-bottom: 8px;
            color: var(--texto-secundario);
            font-size: 11px;
        }

        .summary-card strong {
            color: var(--bordo);
            font-size: 20px;
        }

        .report-table-container {
            margin-top: 20px;
            overflow-x: auto;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .report-table th {
            padding: 13px 12px;
            background: var(--bordo);
            color: white;
            text-align: left;
            white-space: nowrap;
        }

        .report-table td {
            padding: 12px;
            border-bottom: 1px solid var(--borde);
            color: var(--texto);
            white-space: nowrap;
        }

        .report-table tbody tr:hover {
            background: var(--rosa-suave);
        }

        .report-section-title {
            margin: 25px 0 12px;
            color: var(--bordo-oscuro);
            font-family: 'Playfair Display', serif;
            font-size: 17px;
            font-weight: 600;
        }

        .footer {
            margin: 30px 35px 0;
            padding: 18px 0;
            border-top: 1px solid var(--borde);
            color: var(--texto-secundario);
            font-size: 11px;
            text-align: center;
        }

        .footer strong {
            color: var(--bordo);
        }

        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 1100px) {
            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 999;
                background: rgba(25,15,21,.45);
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                padding: 13px 18px;
            }

            .btn-menu {
                display: inline-block;
            }

            .page-container {
                padding: 25px 18px;
            }

            .page-heading {
                flex-direction: column;
            }

            .date-chip {
                align-self: flex-start;
            }

            .footer {
                margin-right: 18px;
                margin-left: 18px;
            }
        }

        @media (max-width: 420px) {
            h1 {
                font-size: 25px;
            }

            .user-name {
                display: none;
            }

            .help-banner {
                align-items: flex-start;
                padding: 14px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            .sidebar,
            .sidebar-overlay,
            .topbar,
            .footer,
            .report-filters,
            .report-selector {
                display: none !important;
            }

            .main-content {
                margin: 0;
            }

            .page-container {
                padding: 10px;
            }

            .report-content {
                border: none;
            }

            .report-table th {
                background: #eee !important;
                color: #222 !important;
            }
        }
    </style>
</head>

<body>

    <!-- MENÚ LATERAL -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-scissors"></i>
            </div>

            <div>
                <div class="brand-name">Taller Municipal</div>
                <span class="brand-subtitle">PIRAPÓ · SISTEMA DE GESTIÓN</span>
            </div>
        </div>

        <div class="menu-label">Menú principal</div>

        <nav class="nav flex-column">

            <a class="nav-link" href="<?= base_url('inicio') ?>">
                <i class="bi bi-house-door"></i>
                Inicio
            </a>

            <a class="nav-link" href="<?= base_url('inventario') ?>">
                <i class="bi bi-box-seam"></i>
                Inventario
            </a>

            <a class="nav-link" href="<?= base_url('personas') ?>">
                <i class="bi bi-people"></i>
                Personas
            </a>

            <a class="nav-link" href="<?= base_url('mensualidades') ?>">
                <i class="bi bi-calendar-check"></i>
                Mensualidades
            </a>

            <a class="nav-link" href="<?= base_url('finanzas') ?>">
                <i class="bi bi-wallet2"></i>
                Finanzas
            </a>

            <a class="nav-link active" href="<?= base_url('reportes') ?>">
                <i class="bi bi-file-earmark-bar-graph"></i>
                Reportes
            </a>

        </nav>

        <div class="sidebar-bottom">
            <i class="bi bi-heart-fill me-1"></i>
            Taller de Confección Municipal de Pirapó
            <br>
            Sistema de Gestión Administrativa
        </div>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main-content">

        <!-- BARRA SUPERIOR -->
        <header class="topbar">

            <div class="d-flex align-items-center gap-3">

                <button class="btn-menu" id="btnMenu" type="button" aria-label="Abrir menú">
                    <i class="bi bi-list"></i>
                </button>

                <div class="breadcrumb-text">
                    Inicio <i class="bi bi-chevron-right mx-1"></i>
                    <strong>Reportes</strong>
                </div>

            </div>

            <div class="user-info">

                <div class="user-avatar">
                    <i class="bi bi-person"></i>
                </div>

                <span class="user-name">
                    <?= esc(session()->get('nombre_usuario') ?? 'Encargada') ?>
                </span>

                <a href="<?= base_url('logout') ?>"
                   class="text-decoration-none text-secondary ms-2"
                   title="Cerrar sesión"
                   onclick="return confirm('¿Está segura de que desea cerrar sesión?')">
                    <i class="bi bi-box-arrow-right fs-5"></i>
                </a>

            </div>

        </header>

        <!-- PÁGINA -->
        <section class="page-container">

            <div class="page-heading">

                <div>
                    <div class="page-eyebrow">Consultas y documentos</div>

                    <h1>Centro de reportes</h1>

                    <p class="page-description">
                        Consulte la información administrativa del taller mediante reportes
                        organizados por área. Seleccione el tipo de reporte que desea visualizar
                        y aplique los filtros disponibles para obtener los datos que necesita.
                    </p>
                </div>

                <div class="date-chip">
                    <i class="bi bi-calendar3"></i>
                    <?= date('d/m/Y') ?>
                </div>

            </div>

            <!-- AYUDA -->
            <div class="help-banner">

                <div class="help-icon">
                    <i class="bi bi-lightbulb"></i>
                </div>

                <div>
                    <strong>¿Cómo utilizar esta sección?</strong>

                    <p>
                        Elija una de las categorías para consultar sus registros.
                        Dentro de cada reporte podrá utilizar filtros y, cuando corresponda,
                        imprimir los resultados.
                    </p>
                </div>

            </div>

            <h2 class="section-heading">Reportes disponibles</h2>

            <!-- SELECTOR DE REPORTES -->
            <div class="report-selector">

                <form action="<?= base_url('reportes') ?>" method="GET">

                    <div class="row align-items-end g-3">

                        <div class="col-md-8">

                            <label for="tipo" class="form-label">
                                <i class="bi bi-file-earmark-bar-graph me-1"></i>
                                Tipo de reporte
                            </label>

                            <select name="tipo" id="tipo" class="form-select" required>

                                <option value="">Seleccione una categoría</option>

                                <?php foreach ($tiposReportes as $clave => $nombre): ?>

                                    <option
                                        value="<?= esc($clave) ?>"
                                        <?= $tipoReporte === $clave ? 'selected' : '' ?>>
                                        <?= esc($nombre) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="col-md-4">

                            <button type="submit" class="btn btn-report w-100">
                                <i class="bi bi-search me-2"></i>
                                Consultar reporte
                            </button>

                        </div>

                    </div>

                </form>

            </div>

            <!-- ÁREA DEL REPORTE -->
            <div class="report-content">

                <?php if ($tipoReporte === ''): ?>

                    <div class="report-empty">

                        <i class="bi bi-file-earmark-text"></i>

                        <h2>Seleccione un reporte</h2>

                        <p class="mb-0">
                            Elija una categoría en el selector para consultar
                            la información administrativa del taller.
                        </p>

                    </div>

                <?php else: ?>

                    <div class="mb-4">

                        <div class="page-eyebrow">Reporte seleccionado</div>

                        <h2><?= esc($tituloReporte) ?></h2>

                        <p class="mb-0">
                            Consulte los registros y la información correspondiente
                            a esta categoría.
                        </p>

                    </div>

                    <!-- FILTROS -->
                    <form action="<?= base_url('reportes') ?>"
                          method="GET"
                          class="report-filters">

                        <input type="hidden" name="tipo"
                               value="<?= esc($tipoReporte) ?>">

                        <div class="row g-3 align-items-end">

                            <?php if ($tipoReporte === 'personas'): ?>

                                <div class="col-md-3">
                                    <label for="buscar">Buscar</label>
                                    <input type="text"
                                           name="buscar"
                                           id="buscar"
                                           class="form-control"
                                           value="<?= esc($datosReporte['buscar'] ?? '') ?>"
                                           placeholder="Nombre o documento">
                                </div>

                                <div class="col-md-3">
                                    <label for="rol">Rol</label>
                                    <select name="rol" id="rol" class="form-select">
                                        <option value="">Todos los roles</option>

                                        <?php foreach (($datosReporte['roles'] ?? []) as $rol): ?>

                                            <option
                                                value="<?= esc($rol['id_rol'] ?? '') ?>"
                                                <?= (string) ($datosReporte['rolSeleccionado'] ?? '') === (string) ($rol['id_rol'] ?? '') ? 'selected' : '' ?>>
                                                <?= esc($rol['nombre_rol'] ?? '') ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label for="curso">Curso</label>
                                    <select name="curso" id="curso" class="form-select">
                                        <option value="">Todos los cursos</option>

                                        <?php foreach (($datosReporte['cursos'] ?? []) as $curso): ?>

                                            <option
                                                value="<?= esc($curso['id_curso'] ?? '') ?>"
                                                <?= (string) ($datosReporte['cursoSeleccionado'] ?? '') === (string) ($curso['id_curso'] ?? '') ? 'selected' : '' ?>>
                                                <?= esc($curso['nombre_curso'] ?? '') ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label for="estado">Estado</label>
                                    <select name="estado" id="estado" class="form-select">
                                        <option value="">Todos los estados</option>

                                        <?php foreach (($datosReporte['estados'] ?? []) as $estado): ?>

                                            <?php
                                            $valorEstado = is_array($estado)
                                                ? ($estado['estado'] ?? $estado['nombre_estado'] ?? '')
                                                : $estado;
                                            ?>

                                            <option
                                                value="<?= esc($valorEstado) ?>"
                                                <?= (string) ($datosReporte['estadoSeleccionado'] ?? '') === (string) $valorEstado ? 'selected' : '' ?>>
                                                <?= esc($valorEstado) ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>
                                </div>

                            <?php elseif ($tipoReporte === 'mensualidades'): ?>

                                <div class="col-md-3">
                                    <label for="buscar">Buscar</label>
                                    <input type="text"
                                           name="buscar"
                                           id="buscar"
                                           class="form-control"
                                           value="<?= esc($datosReporte['buscar'] ?? '') ?>"
                                           placeholder="Buscar alumna">
                                </div>

                                <div class="col-md-3">
                                    <label for="anio">Año</label>
                                    <select name="anio" id="anio" class="form-select">
                                        <option value="">Todos los años</option>

                                        <?php foreach (($datosReporte['anios'] ?? []) as $anio): ?>

                                            <option
                                                value="<?= esc($anio) ?>"
                                                <?= (string) ($datosReporte['anioSeleccionado'] ?? '') === (string) $anio ? 'selected' : '' ?>>
                                                <?= esc($anio) ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label for="mes">Mes</label>
                                    <select name="mes" id="mes" class="form-select">
                                        <option value="">Todos los meses</option>

                                        <?php foreach (($datosReporte['meses'] ?? []) as $numero => $nombre): ?>

                                            <option
                                                value="<?= esc($numero) ?>"
                                                <?= (string) ($datosReporte['mesSeleccionado'] ?? '') === (string) $numero ? 'selected' : '' ?>>
                                                <?= esc($nombre) ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label for="estado">Estado</label>
                                    <select name="estado" id="estado" class="form-select">
                                        <option value="">Todos los estados</option>

                                        <?php
                                        $estadosMensualidad = [
                                            'Pagada',
                                            'Pendiente',
                                            'Vencida'
                                        ];
                                        ?>

                                        <?php foreach ($estadosMensualidad as $estado): ?>

                                            <option
                                                value="<?= esc($estado) ?>"
                                                <?= ($datosReporte['estadoSeleccionado'] ?? '') === $estado ? 'selected' : '' ?>>
                                                <?= esc($estado) ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>
                                </div>

                            <?php elseif ($tipoReporte === 'inventario'): ?>

                                <div class="col-md-4">
                                    <label for="buscar">Buscar</label>
                                    <input type="text"
                                           name="buscar"
                                           id="buscar"
                                           class="form-control"
                                           value="<?= esc($datosReporte['buscar'] ?? '') ?>"
                                           placeholder="Buscar producto">
                                </div>

                                <div class="col-md-4">
                                    <label for="categoria">Categoría</label>
                                    <select name="categoria" id="categoria" class="form-select">
                                        <option value="">Todas las categorías</option>

                                        <?php foreach (($datosReporte['categorias'] ?? []) as $categoria): ?>

                                            <option
                                                value="<?= esc($categoria['id_categoria'] ?? '') ?>"
                                                <?= (string) ($datosReporte['categoriaSeleccionada'] ?? '') === (string) ($categoria['id_categoria'] ?? '') ? 'selected' : '' ?>>
                                                <?= esc($categoria['nombre_categoria'] ?? '') ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label for="estado">Disponibilidad</label>
                                    <select name="estado" id="estado" class="form-select">
                                        <option value="">Todos los estados</option>

                                        <?php
                                        $estadosInventario = [
                                            'Disponible',
                                            'Stock bajo',
                                            'Sin stock'
                                        ];
                                        ?>

                                        <?php foreach ($estadosInventario as $estado): ?>

                                            <option
                                                value="<?= esc($estado) ?>"
                                                <?= ($datosReporte['estadoSeleccionado'] ?? '') === $estado ? 'selected' : '' ?>>
                                                <?= esc($estado) ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>
                                </div>

                            <?php elseif ($tipoReporte === 'compras' || $tipoReporte === 'ventas'): ?>

                                <div class="col-md-3">
                                    <label for="buscar">Buscar</label>
                                    <input type="text"
                                           name="buscar"
                                           id="buscar"
                                           class="form-control"
                                           value="<?= esc($datosReporte['buscar'] ?? '') ?>"
                                           placeholder="<?= $tipoReporte === 'compras' ? 'Buscar proveedor' : 'Buscar cliente' ?>">
                                </div>

                                <div class="col-md-3">
                                    <label for="desde">Desde</label>
                                    <input type="date"
                                           name="desde"
                                           id="desde"
                                           class="form-control"
                                           value="<?= esc($datosReporte['desde'] ?? '') ?>">
                                </div>

                                <div class="col-md-3">
                                    <label for="hasta">Hasta</label>
                                    <input type="date"
                                           name="hasta"
                                           id="hasta"
                                           class="form-control"
                                           value="<?= esc($datosReporte['hasta'] ?? '') ?>">
                                </div>

                                <div class="col-md-3">
                                    <label for="estado">Estado</label>
                                    <select name="estado" id="estado" class="form-select">
                                        <option value="">Todos los estados</option>

                                        <?php
                                        $estadosOperaciones = [
                                            'Pagada',
                                            'Parcial',
                                            'Pendiente'
                                        ];
                                        ?>

                                        <?php foreach ($estadosOperaciones as $estado): ?>

                                            <option
                                                value="<?= esc($estado) ?>"
                                                <?= ($datosReporte['estadoSeleccionado'] ?? '') === $estado ? 'selected' : '' ?>>
                                                <?= esc($estado) ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>
                                </div>

                            <?php endif; ?>

                            <div class="col-12 d-flex flex-wrap gap-2">

                                <button type="submit" class="btn btn-report">
                                    <i class="bi bi-funnel me-2"></i>
                                    Aplicar filtros
                                </button>

                                <a href="<?= base_url('reportes?tipo=' . urlencode($tipoReporte)) ?>"
                                   class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-counterclockwise me-2"></i>
                                    Limpiar filtros
                                </a>

                                <button type="button"
                                        onclick="window.print()"
                                        class="btn btn-outline-secondary">
                                    <i class="bi bi-printer me-2"></i>
                                    Imprimir
                                </button>

                            </div>

                        </div>

                    </form>

                    <!-- RESUMEN -->
                    <?php
                    $resumen = $datosReporte['resumen'] ?? [];

                    if (is_object($resumen)) {
                        $resumen = get_object_vars($resumen);
                    }
                    ?>

                    <?php if (is_array($resumen) && !empty($resumen)): ?>

                        <?php
                        $resumenNormalizado = $normalizarFila($resumen);
                        $resumenEsLista = array_is_list($resumen);
                        ?>

                        <?php if (!$resumenEsLista): ?>

                            <h3 class="report-section-title">Resumen del reporte</h3>

                            <div class="summary-grid">

                                <?php foreach ($resumenNormalizado as $campo => $valor): ?>

                                    <?php if (!is_array($valor) && !is_object($valor)): ?>

                                        <div class="summary-card">

                                            <span>
                                                <?= esc($etiquetaCampo($campo)) ?>
                                            </span>

                                            <strong>
                                                <?= esc($mostrarValor($valor, $campo)) ?>
                                            </strong>

                                        </div>

                                    <?php endif; ?>

                                <?php endforeach; ?>

                            </div>

                        <?php endif; ?>

                    <?php endif; ?>

<!-- GRÁFICOS DEL REPORTE -->
<div class="contenedor-graficos">

    <?php if ($tipoReporte === 'personas'): ?>

        <div class="tarjeta-grafico grafico-ancho">
            <h3>Alumnas por curso</h3>
            <p>Cantidad de alumnas registradas en cada curso.</p>

            <div class="area-grafico">
                <canvas id="graficoPersonas"></canvas>
            </div>
        </div>

    <?php elseif ($tipoReporte === 'mensualidades'): ?>

        <div class="tarjeta-grafico">
            <h3>Estado de las mensualidades</h3>
            <p>Distribución de cuotas pagadas, pendientes y vencidas.</p>

            <div class="area-grafico">
                <canvas id="graficoMensualidades"></canvas>
            </div>
        </div>

        <div class="tarjeta-grafico">
            <h3>Recaudación por mes</h3>
            <p>Importes recaudados según el mes seleccionado en el reporte.</p>

            <div class="area-grafico">
                <canvas id="graficoRecaudacion"></canvas>
            </div>
        </div>

    <?php elseif ($tipoReporte === 'inventario'): ?>

        <div class="tarjeta-grafico grafico-ancho">
            <h3>Valor del inventario por categoría</h3>
            <p>Valor económico de las existencias agrupadas por categoría.</p>

            <div class="area-grafico">
                <canvas id="graficoInventario"></canvas>
            </div>
        </div>

    <?php elseif ($tipoReporte === 'compras'): ?>

        <div class="tarjeta-grafico grafico-ancho">
            <h3>Estado de las compras</h3>
            <p>Distribución de las compras pagadas, parciales y pendientes.</p>

            <div class="area-grafico">
                <canvas id="graficoCompras"></canvas>
            </div>
        </div>

    <?php elseif ($tipoReporte === 'ventas'): ?>

        <div class="tarjeta-grafico grafico-ancho">
            <h3>Estado de las ventas</h3>
            <p>Distribución de las ventas pagadas, parciales y pendientes.</p>

            <div class="area-grafico">
                <canvas id="graficoVentas"></canvas>
            </div>
        </div>

    <?php endif; ?>

</div>

                    <!-- REGISTROS DEL REPORTE -->
                    <?php
                    $tablasPorReporte = [
                        'personas' => [
                            'alumnasPorCurso',
                            'personas',
                        ],

                        'mensualidades' => [
                            'mensualidades',
                            'recaudacion',
                        ],

                        'inventario' => [
                            'productos',
                            'valorPorCategoria',
                        ],

                        'compras' => [
                            'compras',
                        ],

                        'ventas' => [
                            'ventas',
                        ],
                    ];

                    $tablasPermitidas = $tablasPorReporte[$tipoReporte] ?? [];
                    $hayTablas = false;
                    ?>

                    <?php foreach ($tablasPermitidas as $nombreColeccion): ?>

                        <?php
                        $registros = $datosReporte[$nombreColeccion] ?? [];

                        if (!is_array($registros) || empty($registros)) {
                            continue;
                        }

                        $primeraFila = $normalizarFila(reset($registros));

                        if (empty($primeraFila)) {
                            continue;
                        }

                        $hayTablas = true;
                        ?>

                        <h3 class="report-section-title">
                            <?= esc($etiquetaCampo($nombreColeccion)) ?>
                        </h3>

                        <div class="report-table-container">

                            <table class="report-table">

                                <thead>
                                    <tr>

                                        <?php foreach (array_keys($primeraFila) as $columna): ?>

                                            <th>
                                                <?= esc($etiquetaCampo($columna)) ?>
                                            </th>

                                        <?php endforeach; ?>

                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach ($registros as $registro): ?>

                                        <?php $fila = $normalizarFila($registro); ?>

                                        <tr>

                                            <?php foreach (array_keys($primeraFila) as $columna): ?>

                                                <td>
                                                    <?= esc($mostrarValor(
                                                        $fila[$columna] ?? null,
                                                        $columna
                                                    )) ?>
                                                </td>

                                            <?php endforeach; ?>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    <?php endforeach; ?>

                    <?php if (!$hayTablas): ?>

                        <div class="report-empty">

                            <i class="bi bi-inbox"></i>

                            <h2>Sin registros disponibles</h2>

                            <p class="mb-0">
                                No se encontraron registros para mostrar
                                con los criterios de búsqueda seleccionados.
                            </p>

                        </div>

                    <?php endif; ?>

                <?php endif; ?>

            </div>
            <!-- FIN report-content -->

        </section>

        <!-- PIE DE PÁGINA -->
        <footer class="footer">
            <strong>Taller de Confección Municipal de Pirapó</strong>
            <br>
            Sistema de Gestión Administrativa · <?= date('Y') ?>
        </footer>

    </main>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const btnMenu = document.getElementById('btnMenu');

        function abrirMenu() {
            sidebar.classList.add('show');
            overlay.classList.add('show');
        }

        function cerrarMenu() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }

        btnMenu.addEventListener('click', abrirMenu);
        overlay.addEventListener('click', cerrarMenu);

        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.addEventListener('click', cerrarMenu);
        });
    </script>

<!-- BIBLIOTECA DE GRÁFICOS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Datos provenientes del controlador y preparados en PHP.
    const graficoPersonas = <?= json_encode(
        $graficoPersonas,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    const graficoMensualidades = <?= json_encode(
        $graficoMensualidades,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    const graficoRecaudacion = <?= json_encode(
        $graficoRecaudacion,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    const graficoInventario = <?= json_encode(
        $graficoInventario,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    const graficoCompras = <?= json_encode(
        $graficoCompras,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    const graficoVentas = <?= json_encode(
        $graficoVentas,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    // Colores del sistema.
    const coloresReportes = [
        '#54283f',
        '#c96c8b',
        '#e5a9bd',
        '#a77b91',
        '#d8c0ca',
        '#79435e'
    ];

    // Formato de importes en guaraníes.
    const formatoGuaranies = valor =>
        'Gs. ' + new Intl.NumberFormat('es-PY', {
            maximumFractionDigits: 0
        }).format(valor || 0);

    // Configuración común.
    Chart.defaults.font.family = 'DM Sans, sans-serif';
    Chart.defaults.color = '#81747c';

    // Función para crear gráficos circulares.
    function crearGraficoCircular(id, datos) {
        const elemento = document.getElementById(id);

        if (!elemento) {
            return;
        }

        new Chart(elemento, {
            type: 'doughnut',

            data: {
                labels: datos.labels,

                datasets: [{
                    data: datos.valores,
                    backgroundColor: coloresReportes,
                    borderColor: '#ffffff',
                    borderWidth: 3,
                    hoverOffset: 6
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'bottom',

                        labels: {
                            usePointStyle: true,
                            padding: 18,
                            font: {
                                size: 11
                            }
                        }
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' +
                                    new Intl.NumberFormat('es-PY').format(
                                        context.raw || 0
                                    );
                            }
                        }
                    }
                }
            }
        });
    }

    // Función para crear gráficos de barras.
    function crearGraficoBarras(id, datos, etiqueta, esMonetario = false) {
        const elemento = document.getElementById(id);

        if (!elemento) {
            return;
        }

        new Chart(elemento, {
            type: 'bar',

            data: {
                labels: datos.labels,

                datasets: [{
                    label: etiqueta,
                    data: datos.valores,
                    backgroundColor: coloresReportes,
                    borderRadius: 6,
                    maxBarThickness: 55
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const valor = context.raw || 0;

                                return esMonetario
                                    ? formatoGuaranies(valor)
                                    : new Intl.NumberFormat('es-PY').format(valor);
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            precision: 0,

                            callback: function(valor) {
                                return esMonetario
                                    ? formatoGuaranies(valor)
                                    : valor;
                            }
                        }
                    },

                    x: {
                        ticks: {
                            maxRotation: 35,
                            minRotation: 0
                        }
                    }
                }
            }
        });
    }

    // PERSONAS.
    crearGraficoBarras(
        'graficoPersonas',
        graficoPersonas,
        'Cantidad de alumnas'
    );

    // MENSUALIDADES.
    crearGraficoCircular(
        'graficoMensualidades',
        graficoMensualidades
    );

    crearGraficoBarras(
        'graficoRecaudacion',
        graficoRecaudacion,
        'Recaudación',
        true
    );

    // INVENTARIO.
    crearGraficoBarras(
        'graficoInventario',
        graficoInventario,
        'Valor del inventario',
        true
    );

    // COMPRAS.
    crearGraficoCircular(
        'graficoCompras',
        graficoCompras
    );

    // VENTAS.
    crearGraficoCircular(
        'graficoVentas',
        graficoVentas
    );
</script>

</body>
</html>
