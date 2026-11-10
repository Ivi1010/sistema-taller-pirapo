<?php
$moneda = static function ($valor) {
    return 'Gs. ' . number_format((float) $valor, 0, ',', '.');
};

$numero = static function ($valor) {
    return number_format((float) $valor, 0, ',', '.');
};

$resumen = $resumen ?? [];
$ventas = $ventas ?? [];

$totalVentas = (int) ($resumen['total_ventas'] ?? 0);
$montoTotal = (float) ($resumen['monto_total'] ?? 0);
$totalCobrado = (float) ($resumen['total_cobrado'] ?? 0);
$saldoPendiente = (float) ($resumen['saldo_pendiente'] ?? 0);

$ventasPagadas = (int) ($resumen['ventas_pagadas'] ?? 0);
$ventasParciales = (int) ($resumen['ventas_parciales'] ?? 0);
$ventasPendientes = (int) ($resumen['ventas_pendientes'] ?? 0);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reporte de Ventas | Taller de Confección Municipal de Pirapó</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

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
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 255px;
            padding: 28px 18px;
            background: linear-gradient(180deg, var(--bordo-oscuro), var(--bordo));
            color: white;
            z-index: 1000;
            transition: transform .3s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 28px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: rgba(255,255,255,.13);
            font-size: 21px;
        }

        .brand h5 {
            font-size: 14px;
            font-weight: 700;
            margin: 0;
        }

        .brand small {
            font-size: 10px;
            color: rgba(255,255,255,.65);
        }

        .menu-label {
            margin: 28px 12px 12px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,.48);
            text-transform: uppercase;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 10px;
            color: rgba(255,255,255,.78);
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .menu-link:hover,
        .menu-link.active {
            background: rgba(255,255,255,.13);
            color: white;
        }

        .menu-link.active {
            border-left: 3px solid #e9a3bb;
        }

        .menu-link i {
            font-size: 17px;
        }

        .main {
            margin-left: 255px;
            min-height: 100vh;
        }

        .topbar {
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 36px;
            background: white;
            border-bottom: 1px solid var(--borde);
        }

        .breadcrumb-text {
            font-size: 12px;
            color: var(--texto-secundario);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--rosa-suave);
            color: var(--bordo);
        }

        .content {
            padding: 32px 36px;
            max-width: 1600px;
            margin: auto;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 27px;
        }

        .page-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            color: var(--bordo);
            margin: 0 0 7px;
        }

        .page-heading p {
            color: var(--texto-secundario);
            font-size: 13px;
            margin: 0;
        }

        .btn-print {
            background: var(--bordo);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 10px 16px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-print:hover {
            background: var(--bordo-oscuro);
            color: white;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--borde);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(53,27,43,.035);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .stat-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: var(--rosa-suave);
            color: var(--bordo);
            font-size: 18px;
        }

        .stat-card h3 {
            font-size: 24px;
            font-weight: 800;
            margin: 0 0 4px;
            color: var(--bordo);
        }

        .stat-card p {
            font-size: 12px;
            color: var(--texto-secundario);
            margin: 0;
        }

        .panel {
            background: white;
            border: 1px solid var(--borde);
            border-radius: 15px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 4px 15px rgba(53,27,43,.035);
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 19px;
        }

        .panel-heading h5 {
            color: var(--bordo);
            font-size: 15px;
            font-weight: 700;
            margin: 0;
        }

        .panel-heading p {
            font-size: 11px;
            color: var(--texto-secundario);
            margin: 5px 0 0;
        }

        .filters {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 12px;
            align-items: end;
        }

        .form-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--texto-secundario);
            margin-bottom: 6px;
        }

        .form-control,
        .form-select {
            border-color: var(--borde);
            border-radius: 9px;
            font-size: 12px;
            padding: 10px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--rosa);
            box-shadow: 0 0 0 3px rgba(201,108,139,.12);
        }

        .btn-filter {
            background: var(--bordo);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 10px 17px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-filter:hover {
            background: var(--bordo-oscuro);
            color: white;
        }

        .btn-clear {
            color: var(--bordo);
            text-decoration: none;
            font-size: 12px;
            display: inline-block;
            margin-top: 12px;
        }

        .table-responsive {
            border-radius: 10px;
        }

        .table {
            margin: 0;
            white-space: nowrap;
        }

        .table thead th {
            background: #faf6f8;
            color: var(--texto-secundario);
            border-bottom: 1px solid var(--borde);
            padding: 13px 12px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .table tbody td {
            padding: 13px 12px;
            border-color: var(--borde);
            font-size: 12px;
            vertical-align: middle;
        }

        .sale-name {
            font-weight: 700;
            color: var(--bordo);
        }

        .badge-status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .badge-paid {
            background: #e9f5ed;
            color: #287348;
        }

        .badge-partial {
            background: #fff4df;
            color: #9a6712;
        }

        .badge-pending {
            background: #fbe9e9;
            color: #a43b3b;
        }

        .text-muted-custom {
            color: var(--texto-secundario);
        }

        .empty-state {
            padding: 35px 15px;
            text-align: center;
            color: var(--texto-secundario);
            font-size: 13px;
        }

        .empty-state i {
            display: block;
            font-size: 30px;
            color: #c7b8c0;
            margin-bottom: 10px;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: var(--texto-secundario);
            font-size: 10px;
        }

        .menu-toggle {
            display: none;
            border: 0;
            background: none;
            color: var(--bordo);
            font-size: 22px;
        }

        .overlay {
            display: none;
        }

        @media(max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .filters {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
            }

            .topbar {
                padding: 0 18px;
            }

            .menu-toggle {
                display: block;
            }

            .overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.35);
                z-index: 999;
            }

            .content {
                padding: 25px 17px;
            }

            .page-heading {
                flex-direction: column;
            }

            .filters {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            @page {
                size: landscape;
                margin: 12mm;
            }

            body {
                background: white;
            }

            .sidebar,
            .topbar,
            .filters-panel,
            .btn-print,
            .btn-clear,
            .footer {
                display: none !important;
            }

            .main {
                margin: 0;
            }

            .content {
                max-width: none;
                padding: 0;
            }

            .panel,
            .stat-card {
                box-shadow: none;
                break-inside: avoid;
            }

            .table {
                white-space: normal;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-scissors"></i>
            </div>

            <div>
                <h5>Taller Municipal</h5>
                <small>Gestión administrativa</small>
            </div>
        </div>

        <div class="menu-label">Menú principal</div>

        <a href="<?= base_url('dashboard') ?>" class="menu-link">
            <i class="bi bi-grid"></i> Inicio
        </a>

        <a href="<?= base_url('inventario') ?>" class="menu-link">
            <i class="bi bi-box-seam"></i> Inventario
        </a>

        <a href="<?= base_url('personas') ?>" class="menu-link">
            <i class="bi bi-people"></i> Personas
        </a>

        <a href="<?= base_url('mensualidades') ?>" class="menu-link">
            <i class="bi bi-calendar-check"></i> Mensualidades
        </a>

        <a href="<?= base_url('finanzas') ?>" class="menu-link">
            <i class="bi bi-cash-stack"></i> Finanzas
        </a>

        <a href="<?= base_url('reportes') ?>" class="menu-link active">
            <i class="bi bi-bar-chart-line"></i> Reportes
        </a>

    </aside>

    <div class="overlay" id="overlay"></div>

    <main class="main">

        <header class="topbar">

            <div class="d-flex align-items-center gap-3">
                <button class="menu-toggle" id="menuToggle">
                    <i class="bi bi-list"></i>
                </button>

                <div class="breadcrumb-text">
                    Reportes / Ventas
                </div>
            </div>

            <div class="user-info">
                <div class="user-avatar">
                    <i class="bi bi-person"></i>
                </div>

                <?= esc(session()->get('nombre_usuario') ?? 'Encargada') ?>

                <a href="<?= base_url('logout') ?>"
                   class="text-secondary ms-2"
                   title="Cerrar sesión"
                   onclick="return confirm('¿Desea cerrar la sesión?')">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>

        </header>

        <section class="content">

            <div class="page-heading">

                <div>
                    <h1>Reporte de ventas</h1>
                    <p>Consulta de ventas realizadas, cobros recibidos y saldos pendientes de clientes.</p>
                </div>

                <button class="btn-print" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i>
                    Imprimir reporte
                </button>

            </div>

            <!-- INDICADORES ECONÓMICOS -->

            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="text-muted-custom small">Ventas registradas</span>
                        <div class="stat-icon"><i class="bi bi-cart-check"></i></div>
                    </div>
                    <h3><?= $numero($totalVentas) ?></h3>
                    <p>Total de operaciones de venta</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="text-muted-custom small">Monto total</span>
                        <div class="stat-icon"><i class="bi bi-receipt"></i></div>
                    </div>
                    <h3 style="font-size:19px;"><?= $moneda($montoTotal) ?></h3>
                    <p>Importe total de las ventas</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="text-muted-custom small">Total cobrado</span>
                        <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                    </div>
                    <h3 style="font-size:19px;"><?= $moneda($totalCobrado) ?></h3>
                    <p>Importe recibido por las ventas</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="text-muted-custom small">Saldo pendiente</span>
                        <div class="stat-icon"><i class="bi bi-exclamation-circle"></i></div>
                    </div>
                    <h3 style="font-size:19px;"><?= $moneda($saldoPendiente) ?></h3>
                    <p>Importe pendiente de cobro</p>
                </div>

            </div>

            <!-- ESTADOS DE PAGO -->

            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="text-muted-custom small">Ventas pagadas</span>
                        <div class="stat-icon"><i class="bi bi-check2-circle"></i></div>
                    </div>
                    <h3><?= $numero($ventasPagadas) ?></h3>
                    <p>Ventas cuyo importe fue cobrado</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="text-muted-custom small">Ventas parciales</span>
                        <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                    </div>
                    <h3><?= $numero($ventasParciales) ?></h3>
                    <p>Ventas con cobros incompletos</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="text-muted-custom small">Ventas pendientes</span>
                        <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
                    </div>
                    <h3><?= $numero($ventasPendientes) ?></h3>
                    <p>Ventas sin cobros registrados</p>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="text-muted-custom small">Registros analizados</span>
                        <div class="stat-icon"><i class="bi bi-clipboard-data"></i></div>
                    </div>
                    <h3><?= $numero(count($ventas)) ?></h3>
                    <p>Ventas incluidas en el detalle filtrado</p>
                </div>

            </div>

            <!-- FILTROS -->

            <div class="panel filters-panel">

                <div class="panel-heading">
                    <div>
                        <h5>Filtrar información</h5>
                        <p>Buscá ventas por cliente, período o estado de pago.</p>
                    </div>
                </div>

                <form method="GET" action="<?= base_url('reportes/ventas') ?>">

                    <div class="filters">

                        <div>
                            <label class="form-label">Buscar cliente</label>
                            <input
                                type="text"
                                name="buscar"
                                class="form-control"
                                placeholder="Nombre, apellido o cédula..."
                                value="<?= esc($buscar) ?>">
                        </div>

                        <div>
                            <label class="form-label">Fecha desde</label>
                            <input type="date" name="desde" class="form-control" value="<?= esc($desde) ?>">
                        </div>

                        <div>
                            <label class="form-label">Fecha hasta</label>
                            <input type="date" name="hasta" class="form-control" value="<?= esc($hasta) ?>">
                        </div>

                        <div>
                            <label class="form-label">Estado de pago</label>
                            <select name="estado" class="form-select">
                                <option value="">Todos los estados</option>
                                <option value="Pagada" <?= $estadoSeleccionado === 'Pagada' ? 'selected' : '' ?>>Pagada</option>
                                <option value="Parcial" <?= $estadoSeleccionado === 'Parcial' ? 'selected' : '' ?>>Parcial</option>
                                <option value="Pendiente" <?= $estadoSeleccionado === 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                            </select>
                        </div>

                        <div>
                            <button type="submit" class="btn-filter w-100">
                                <i class="bi bi-search me-1"></i> Aplicar
                            </button>
                        </div>

                    </div>

                    <a href="<?= base_url('reportes/ventas') ?>" class="btn-clear">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Limpiar filtros
                    </a>

                </form>

            </div>

            <!-- DETALLE DE VENTAS -->

            <div class="panel">

                <div class="panel-heading">
                    <div>
                        <h5>Detalle de ventas</h5>
                        <p>Clientes, importes cobrados y saldos pendientes por operación.</p>
                    </div>
                    <span class="text-muted-custom" style="font-size:11px;">
                        <?= count($ventas) ?> registros
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>N.º</th>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Cédula</th>
                                <th>Total</th>
                                <th>Cobrado</th>
                                <th>Saldo pendiente</th>
                                <th>Estado de pago</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($ventas)): ?>
                                <?php foreach ($ventas as $venta): ?>
                                    <?php
                                    $nombreCliente = trim(
                                        ($venta['nombre'] ?? '') . ' ' . ($venta['apellido'] ?? '')
                                    );
                                    ?>
                                    <tr>
                                        <td>
                                            <span class="sale-name">#<?= esc($venta['id_venta']) ?></span>
                                        </td>
                                        <td>
                                            <?= !empty($venta['fecha_venta'])
                                                ? date('d/m/Y', strtotime($venta['fecha_venta']))
                                                : '—' ?>
                                        </td>
                                        <td><?= esc($nombreCliente !== '' ? $nombreCliente : 'Sin nombre') ?></td>
                                        <td><?= esc($venta['cedula'] ?? '—') ?></td>
                                        <td class="fw-bold"><?= $moneda($venta['total'] ?? 0) ?></td>
                                        <td><?= $moneda($venta['total_cobrado'] ?? 0) ?></td>
                                        <td class="fw-bold"><?= $moneda($venta['saldo_pendiente'] ?? 0) ?></td>
                                        <td>
                                            <?php if (($venta['estado_reporte'] ?? '') === 'Pagada'): ?>
                                                <span class="badge-status badge-paid">Pagada</span>
                                            <?php elseif (($venta['estado_reporte'] ?? '') === 'Parcial'): ?>
                                                <span class="badge-status badge-partial">Parcial</span>
                                            <?php else: ?>
                                                <span class="badge-status badge-pending">Pendiente</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <i class="bi bi-search"></i>
                                            No se encontraron ventas con los filtros seleccionados.
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>

            <div class="footer">
                Taller de Confección Municipal de Pirapó
                <br>
                Sistema de Gestión Administrativa
            </div>

        </section>

    </main>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const menuToggle = document.getElementById('menuToggle');

        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    </script>

</body>
</html>
