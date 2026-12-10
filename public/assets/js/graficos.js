/**
 * taller-pirapo :: graficos.js
 * Inicializacion de graficos estadisticos con Chart.js en paleta Atelier Nocturno.
 */
(function () {
    'use strict';

    function formatearGsTooltip(valor) {
        if (window.TallerMoneda && typeof window.TallerMoneda.formatearGs === 'function') {
            return window.TallerMoneda.formatearGs(valor, true);
        }
        return 'Gs. ' + Math.round(Number(valor) || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function obtenerDatosGraficos() {
        const nodo = document.getElementById('datos-graficos');
        if (!nodo) {
            return null;
        }
        try {
            return JSON.parse(nodo.textContent || '{}');
        } catch (e) {
            return null;
        }
    }

    function inicializarGraficos() {
        if (typeof window.Chart === 'undefined') {
            return;
        }

        const datos = obtenerDatosGraficos();
        if (!datos) {
            return;
        }

        window.Chart.defaults.font.family = "'DM Sans', system-ui, -apple-system, sans-serif";
        window.Chart.defaults.color = '#d9c5cd';

        const colorGrilla = 'rgba(255, 92, 147, 0.14)';

        // 1. Flujo mensual (Finanzas)
        const canvasFlujo = document.getElementById('graficoFlujoMensual');
        if (canvasFlujo && datos.flujo) {
            new window.Chart(canvasFlujo.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: datos.flujo.etiquetas || [],
                    datasets: [
                        {
                            label: 'Ingresos',
                            data: datos.flujo.ingresos || [],
                            backgroundColor: 'rgba(94, 234, 212, 0.78)',
                            borderRadius: 6,
                            borderSkipped: false
                        },
                        {
                            label: 'Egresos',
                            data: datos.flujo.egresos || [],
                            backgroundColor: 'rgba(255, 92, 147, 0.88)',
                            borderRadius: 6,
                            borderSkipped: false
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: { usePointStyle: true, boxWidth: 9, color: '#f7eff2' }
                        },
                        tooltip: {
                            backgroundColor: '#1b1418',
                            borderColor: 'rgba(255, 92, 147, 0.40)',
                            borderWidth: 1,
                            callbacks: {
                                label: function (ctx) {
                                    return ctx.dataset.label + ': ' + formatearGsTooltip(ctx.parsed.y);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: colorGrilla },
                            ticks: {
                                color: '#bfa9b2',
                                callback: function (v) {
                                    return formatearGsTooltip(v);
                                }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#d9c5cd' }
                        }
                    }
                }
            });
        }

        // 2. Composicion de ingresos (Finanzas - dona)
        const canvasComp = document.getElementById('graficoComposicion');
        if (canvasComp && datos.composicion) {
            new window.Chart(canvasComp.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: datos.composicion.etiquetas || [],
                    datasets: [{
                        data: datos.composicion.valores || [],
                        backgroundColor: ['#e63977', '#5eead4', '#dfc08d', '#ff5c93', '#b81d58'],
                        borderWidth: 2,
                        borderColor: '#161014'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, padding: 14, color: '#f7eff2' }
                        },
                        tooltip: {
                            backgroundColor: '#1b1418',
                            borderColor: 'rgba(255, 92, 147, 0.40)',
                            borderWidth: 1,
                            callbacks: {
                                label: function (ctx) {
                                    return ctx.label + ': ' + formatearGsTooltip(ctx.parsed);
                                }
                            }
                        }
                    }
                }
            });
        }

        // 3. Graficos en Reportes
        const canvasRepBarra = document.getElementById('graficoReporteBarra');
        if (canvasRepBarra && datos.reporteBarra) {
            new window.Chart(canvasRepBarra.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: datos.reporteBarra.etiquetas || [],
                    datasets: datos.reporteBarra.datasets || []
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top', labels: { usePointStyle: true, color: '#f7eff2' } },
                        tooltip: {
                            backgroundColor: '#1b1418',
                            borderColor: 'rgba(255, 92, 147, 0.40)',
                            borderWidth: 1,
                            callbacks: {
                                label: function (ctx) {
                                    const esMoneda = datos.reporteBarra.esMoneda !== false;
                                    const val = esMoneda ? formatearGsTooltip(ctx.parsed.y) : ctx.parsed.y;
                                    return ctx.dataset.label + ': ' + val;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: colorGrilla },
                            ticks: {
                                color: '#bfa9b2',
                                callback: function (v) {
                                    return datos.reporteBarra.esMoneda === false ? v : formatearGsTooltip(v);
                                }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#d9c5cd' }
                        }
                    }
                }
            });
        }

        const canvasRepTorta = document.getElementById('graficoReporteTorta');
        if (canvasRepTorta && datos.reporteTorta) {
            new window.Chart(canvasRepTorta.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: datos.reporteTorta.etiquetas || [],
                    datasets: [{
                        data: datos.reporteTorta.valores || [],
                        backgroundColor: ['#e63977', '#5eead4', '#dfc08d', '#ff5c93', '#b81d58', '#ff8fb6'],
                        borderWidth: 2,
                        borderColor: '#161014'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true, padding: 12, color: '#f7eff2' } }
                    }
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', inicializarGraficos);
})();
