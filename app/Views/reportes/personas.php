
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reporte de Personas | Taller Municipal de Pirapó</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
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
            background: white;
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
            padding: 32px 35px 25px;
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
            font-size: 29px;
            font-weight: 600;
        }

        .page-description {
            margin-top: 7px;
            color: var(--texto-secundario);
            font-size: 13px;
            line-height: 1.6;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 20px;
            color: var(--bordo-claro);
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .back-link:hover {
            color: var(--rosa);
        }

        .help-banner {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 22px 0;
            padding: 15px 18px;
            border: 1px solid #f0dce4;
            border-radius: 12px;
            background: linear-gradient(100deg, #fff7fa, #fffdfc);
        }

        .help-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 12px;
            background: var(--rosa-suave);
            color: var(--bordo);
            font-size: 19px;
        }

        .help-banner strong {
            display: block;
            margin-bottom: 3px;
            color: var(--bordo);
            font-size: 12px;
        }

        .help-banner p {
            margin: 0;
            color: var(--texto-secundario);
            font-size: 11px;
            line-height: 1.5;
        }

        .filter-card,
        .table-card {
            margin-bottom: 22px;
            padding: 22px;
            border: 1px solid var(--borde);
            border-radius: 15px;
            background: white;
            box-shadow: 0 4px 15px rgba(53,27,43,.035);
        }

        .section-title {
            margin: 0 0 18px;
            color: var(--bordo-oscuro);
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 600;
        }

        .form-label {
            margin-bottom: 7px;
            color: var(--texto);
            font-size: 11px;
            font-weight: 700;
        }

        .form-control,
        .form-select {
            min-height: 41px;
            border-color: var(--borde);
            border-radius: 9px;
            color: var(--texto);
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--rosa);
            box-shadow: 0 0 0 .2rem rgba(201,108,139,.13);
        }

        .btn-search {
            min-height: 41px;
            padding: 8px 17px;
            border: 0;
            border-radius: 9px;
            background: var(--bordo);
            color: white;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-search:hover {
            background: var(--bordo-oscuro);
            color: white;
        }

        .btn-clear {
            min-height: 41px;
            padding: 8px 14px;
            border: 1px solid var(--borde);
            border-radius: 9px;
            background: white;
            color: var(--texto-secundario);
            font-size: 12px;
            text-decoration: none;
        }

        .btn-clear:hover {
            background: var(--rosa-suave);
            color: var(--bordo);
        }

        .results-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 17px;
        }

        .results-heading h2 {
            margin: 0;
            color: var(--bordo-oscuro);
            font-family: 'Playfair Display', serif;
            font-size: 19px;
        }

        .result-count {
            padding: 7px 11px;
            border-radius: 20px;
            background: var(--rosa-suave);
            color: var(--bordo);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .btn-print {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 14px;
            border: 1px solid var(--bordo);
            border-radius: 9px;
            background: white;
            color: var(--bordo);
            font-size: 11px;
            font-weight: 600;
        }

        .btn-print:hover {
            background: var(--bordo);
            color: white;
        }

        .table-responsive {
            border: 1px solid var(--borde);
            border-radius: 10px;
        }

        .table {
            min-width: 900px;
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table thead th {
            padding: 13px 12px;
            background: #fbf5f7;
            color: var(--bordo);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 13px 12px;
            border-color: #f3edf0;
            color: var(--texto);
            font-size: 11px;
        }

        .person-name {
            color: var(--bordo-oscuro);
            font-weight: 700;
        }

        .subtext {
            display: block;
            margin-top: 3px;
            color: var(--texto-secundario);
            font-size: 10px;
        }

        .role-badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: var(--rosa-suave);
            color: var(--bordo);
            font-size: 10px;
            font-weight: 700;
        }

        .empty-state {
            padding: 45px 20px;
            text-align: center;
        }

        .empty-state i {
            display: block;
            margin-bottom: 12px;
            color: #cdbbc4;
            font-size: 37px;
        }

        .empty-state strong {
            display: block;
            margin-bottom: 5px;
            color: var(--bordo);
            font-size: 14px;
        }

        .empty-state p {
            margin: 0;
            color: var(--texto-secundario);
            font-size: 11px;
        }

        .footer {
            margin: 25px 35px 0;
            padding: 18px 0;
            border-top: 1px solid var(--borde);
            color: var(--texto-secundario);
            font-size: 11px;
            text-align: center;
        }

        .footer strong {
            color: var(--bordo);
        }

/* ==========================================
   INDICADORES DEL REPORTE
========================================== */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 22px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
    padding: 19px;
    border: 1px solid var(--borde);
    border-radius: 14px;
    background: white;
    box-shadow: 0 4px 15px rgba(53,27,43,.035);
}

.stat-icon {
    width: 44px;
    height: 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 12px;
    background: var(--rosa-suave);
    color: var(--bordo);
    font-size: 21px;
}

.stat-label {
    display: block;
    margin-bottom: 4px;
    color: var(--texto-secundario);
    font-size: 10px;
    font-weight: 600;
}

.stat-number {
    color: var(--bordo-oscuro);
    font-size: 25px;
    font-weight: 700;
    line-height: 1.2;
}

.course-card {
    margin-bottom: 22px;
    padding: 22px;
    border: 1px solid var(--borde);
    border-radius: 15px;
    background: white;
    box-shadow: 0 4px 15px rgba(53,27,43,.035);
}

.course-item {
    padding: 15px 0;
    border-bottom: 1px solid var(--borde);
}

.course-item:last-child {
    border-bottom: 0;
    padding-bottom: 0;
}

.course-name {
    color: var(--bordo-oscuro);
    font-size: 12px;
    font-weight: 700;
}

.course-total {
    color: var(--bordo);
    font-size: 12px;
    font-weight: 700;
}

.course-progress {
    height: 7px;
    margin-top: 9px;
    overflow: hidden;
    border-radius: 10px;
    background: var(--rosa-suave);
}

.course-progress-bar {
    height: 100%;
    border-radius: 10px;
    background: var(--rosa);
}

.course-detail {
    margin-top: 7px;
    color: var(--texto-secundario);
    font-size: 10px;
}

@media (max-width: 992px) {
    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 420px) {
    .stats-grid {
        grid-template-columns: 1fr;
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
                padding: 24px 17px;
            }

            .filter-card,
            .table-card {
                padding: 17px;
            }

            .footer {
                margin-right: 18px;
                margin-left: 18px;
            }

            .results-heading {
                align-items: flex-start;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 420px) {
            h1 {
                font-size: 25px;
            }

            .user-name {
                display: none;
            }
        }

        @media print {
            body {
                background: white;
            }

.sidebar,
.sidebar-overlay,
.topbar,
.back-link,
.help-banner,
.filter-card,
.btn-print,
.footer {
    display: none !important;
}

            .main-content {
                margin: 0;
            }

            .page-container {
                padding: 0;
            }

            .table-card {
                padding: 0;
                border: 0;
                box-shadow: none;
            }

            .table-responsive {
                overflow: visible;
                border: 0;
            }

            .table {
                min-width: 0;
            }

            .table thead th,
            .table tbody td {
                padding: 7px 5px;
                font-size: 9px;
            }

            .role-badge {
                padding: 0;
                background: transparent;
            }

            @page {
                size: landscape;
                margin: 12mm;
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
                <i class="bi bi-house-door"></i> Inicio
            </a>

            <a class="nav-link" href="<?= base_url('inventario') ?>">
                <i class="bi bi-box-seam"></i> Inventario
            </a>

            <a class="nav-link" href="<?= base_url('personas') ?>">
                <i class="bi bi-people"></i> Personas
            </a>

            <a class="nav-link" href="<?= base_url('mensualidades') ?>">
                <i class="bi bi-calendar-check"></i> Mensualidades
            </a>

            <a class="nav-link" href="<?= base_url('finanzas') ?>">
                <i class="bi bi-wallet2"></i> Finanzas
            </a>

            <a class="nav-link active" href="<?= base_url('reportes') ?>">
                <i class="bi bi-file-earmark-bar-graph"></i> Reportes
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

    <!-- CONTENIDO -->
    <main class="main-content">

        <header class="topbar">

            <div class="d-flex align-items-center gap-3">

                <button class="btn-menu" id="btnMenu" type="button" aria-label="Abrir menú">
                    <i class="bi bi-list"></i>
                </button>

                <div class="breadcrumb-text">
                    Reportes
                    <i class="bi bi-chevron-right mx-1"></i>
                    <strong>Personas y alumnas</strong>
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

        <section class="page-container">

            <a href="<?= base_url('reportes') ?>" class="back-link">
                <i class="bi bi-arrow-left"></i>
                Volver a reportes
            </a>

            <div class="page-eyebrow">Consultas administrativas</div>

            <h1>Reporte de personas y alumnas</h1>

            <p class="page-description">
                Consulte las personas registradas en el sistema, sus roles,
                cursos e inscripciones.
            </p>

            <!-- AYUDA -->
            <div class="help-banner">

                <div class="help-icon">
                    <i class="bi bi-info-circle"></i>
                </div>

                <div>
                    <strong>Información del reporte</strong>
                    <p>
                        Puede buscar una persona por sus datos o combinar los filtros
                        de rol, curso y estado de inscripción. Los filtros pueden utilizarse
                        individualmente o en conjunto.
                    </p>
                </div>

            </div>


<!-- RESUMEN GENERAL -->
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon">
            <i class="bi bi-people"></i>
        </div>
        <div>
            <span class="stat-label">Total de personas</span>
            <div class="stat-number">
                <?= number_format($totalPersonas, 0, ',', '.') ?>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="bi bi-mortarboard"></i>
        </div>
        <div>
            <span class="stat-label">Alumnas</span>
            <div class="stat-number">
                <?= number_format($totalAlumnas, 0, ',', '.') ?>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="bi bi-person-check"></i>
        </div>
        <div>
            <span class="stat-label">Clientes</span>
            <div class="stat-number">
                <?= number_format($totalClientes, 0, ',', '.') ?>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="bi bi-truck"></i>
        </div>
        <div>
            <span class="stat-label">Proveedores</span>
            <div class="stat-number">
                <?= number_format($totalProveedores, 0, ',', '.') ?>
            </div>
        </div>
    </div>

</div>

<!-- DISTRIBUCIÓN POR CURSO -->
<div class="course-card">

    <h2 class="section-title">
        <i class="bi bi-bar-chart-line me-2"></i>
        Distribución de alumnas por curso
    </h2>

    <p class="page-description mb-3">
        Cantidad de alumnas inscriptas y estado de sus inscripciones.
    </p>

    <?php if (!empty($alumnasPorCurso)): ?>

        <?php
            $maxAlumnas = max(
                array_column($alumnasPorCurso, 'total_alumnas')
            );
        ?>

        <?php foreach ($alumnasPorCurso as $curso): ?>

            <?php
                $totalCurso = (int) $curso['total_alumnas'];
                $activasCurso = (int) $curso['alumnas_activas'];

                $porcentaje = $maxAlumnas > 0
                    ? ($totalCurso / $maxAlumnas) * 100
                    : 0;
            ?>

            <div class="course-item">

                <div class="d-flex justify-content-between align-items-center gap-2">

                    <span class="course-name">
                        <?= esc($curso['nombre_curso']) ?>
                    </span>

                    <span class="course-total">
                        <?= $totalCurso ?>
                        <?= $totalCurso === 1 ? 'alumna' : 'alumnas' ?>
                    </span>

                </div>

                <div class="course-progress">
                    <div
                        class="course-progress-bar"
                        style="width: <?= $porcentaje ?>%;"
                    ></div>
                </div>

                <div class="course-detail">
                    <?= $activasCurso ?> con inscripción activa
                    ·
                    <?= $totalCurso - $activasCurso ?> con otro estado
                </div>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="empty-state">
            <i class="bi bi-mortarboard"></i>
            <strong>Sin alumnas inscriptas</strong>
            <p>
                Todavía no existen inscripciones de alumnas registradas por curso.
            </p>
        </div>

    <?php endif; ?>

</div>


            <!-- FILTROS -->
            <div class="filter-card">

                <h2 class="section-title">
                    <i class="bi bi-funnel me-2"></i>
                    Filtros de búsqueda
                </h2>

                <form action="<?= base_url('reportes/personas') ?>" method="get">

                    <div class="row g-3">

                        <div class="col-lg-4 col-md-6">

                            <label for="buscar" class="form-label">
                                Buscar persona
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="buscar"
                                name="buscar"
                                value="<?= esc($buscar) ?>"
                                placeholder="Cédula, nombre, teléfono o RUC..."
                            >

                        </div>

                        <div class="col-lg-2 col-md-6">

                            <label for="rol" class="form-label">
                                Rol
                            </label>

                            <select class="form-select" id="rol" name="rol">

                                <option value="">Todos los roles</option>

                                <?php foreach ($roles as $r): ?>

                                    <option
                                        value="<?= esc($r['id_rol']) ?>"
                                        <?= (string) $rolSeleccionado === (string) $r['id_rol'] ? 'selected' : '' ?>
                                    >
                                        <?= esc($r['nombre_rol']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="col-lg-3 col-md-6">

                            <label for="curso" class="form-label">
                                Curso
                            </label>

                            <select class="form-select" id="curso" name="curso">

                                <option value="">Todos los cursos</option>

                                <?php foreach ($cursos as $c): ?>

                                    <option
                                        value="<?= esc($c['id_curso']) ?>"
                                        <?= (string) $cursoSeleccionado === (string) $c['id_curso'] ? 'selected' : '' ?>
                                    >
                                        <?= esc($c['nombre_curso']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="col-lg-3 col-md-6">

                            <label for="estado" class="form-label">
                                Estado de inscripción
                            </label>

                            <select class="form-select" id="estado" name="estado">

                                <option value="">Todos los estados</option>

                                <?php foreach ($estados as $e): ?>

                                    <option
                                        value="<?= esc($e['estado']) ?>"
                                        <?= $estadoSeleccionado === $e['estado'] ? 'selected' : '' ?>
                                    >
                                        <?= esc($e['estado']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="col-12 d-flex flex-wrap gap-2">

                            <button type="submit" class="btn-search">
                                <i class="bi bi-search me-1"></i>
                                Buscar
                            </button>

                            <a href="<?= base_url('reportes/personas') ?>" class="btn-clear">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>
                                Limpiar filtros
                            </a>

                        </div>

                    </div>

                </form>

            </div>

            <!-- RESULTADOS -->
            <div class="table-card">

                <div class="results-heading">

                    <div>
                        <h2>Personas registradas</h2>

                        <span class="text-secondary" style="font-size: 11px;">
                            Resultado de la consulta
                        </span>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">

                        <span class="result-count">
                            <?= count($personas) ?>
                            <?= count($personas) === 1 ? 'registro' : 'registros' ?>
                        </span>

                        <button type="button" class="btn-print" onclick="window.print()">
                            <i class="bi bi-printer"></i>
                            Imprimir
                        </button>

                    </div>

                </div>

                <?php if (!empty($personas)): ?>

                    <div class="table-responsive">

                        <table class="table">

                            <thead>
                                <tr>
                                    <th>N.º</th>
                                    <th>DOCUMENTO</th>
                                    <th>PERSONA</th>
                                    <th>TIPO</th>
                                    <th>TELÉFONO</th>
                                    <th>ROL</th>
                                    <th>CURSO</th>
                                    <th>INSCRIPCIÓN</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($personas as $index => $persona): ?>

                                    <?php
                                        $nombreCompleto = trim(
                                            ($persona['nombre'] ?? '') . ' ' .
                                            ($persona['apellido'] ?? '')
                                        );

                                        if (!empty($persona['razon_social'])) {
                                            $nombreCompleto = $persona['razon_social'];
                                        }

                                        $documento = $persona['cedula']
                                            ?: ($persona['ruc'] ?: '—');
                                    ?>

                                    <tr>

                                        <td><?= $index + 1 ?></td>

                                        <td>
                                            <?= esc($documento) ?>

                                            <?php if (!empty($persona['ruc']) && !empty($persona['cedula'])): ?>
                                                <span class="subtext">
                                                    RUC: <?= esc($persona['ruc']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <span class="person-name">
                                                <?= esc($nombreCompleto ?: 'Sin nombre') ?>
                                            </span>

                                            <?php if (!empty($persona['direccion'])): ?>
                                                <span class="subtext">
                                                    <?= esc($persona['direccion']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <?= esc($persona['tipo_persona'] ?? '—') ?>
                                        </td>

                                        <td>
                                            <?= esc($persona['telefono'] ?: '—') ?>
                                        </td>

                                        <td>
                                            <span class="role-badge">
                                                <?= esc($persona['nombre_rol'] ?? 'Sin rol') ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= esc($persona['cursos'] ?: '—') ?>
                                        </td>

                                        <td>
                                            <?= esc($persona['estados_inscripcion'] ?: '—') ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php else: ?>

                    <div class="empty-state">

                        <i class="bi bi-search"></i>

                        <strong>No se encontraron registros</strong>

                        <p>
                            No existen personas que coincidan con los filtros seleccionados.
                            Intente modificar la búsqueda o limpiar los filtros.
                        </p>

                    </div>

                <?php endif; ?>

            </div>

        </section>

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

</body>
</html>
