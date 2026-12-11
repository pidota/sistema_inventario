<script type="application/json" id="reporte-graficos-data">@json($graficos)</script>
<script>
(function () {
    function leerDatos() {
        const nodo = document.getElementById('reporte-graficos-data');
        if (!nodo) return null;
        try {
            return JSON.parse(nodo.textContent || '{}');
        } catch (e) {
            console.error('No se pudieron leer los datos de gráficos', e);
            return null;
        }
    }

    function ajustarAlturaBarra(canvasId, cantidadEtiquetas, minPx) {
        const canvas = document.getElementById(canvasId);
        if (!canvas || !canvas.parentElement) return;
        const alto = Math.max(minPx || 256, (cantidadEtiquetas || 1) * 28);
        canvas.parentElement.style.height = alto + 'px';
    }

    function iniciarGraficos() {
        if (typeof window.Chart === 'undefined') {
            console.error('Chart.js no está disponible.');
            return;
        }

        const data = leerDatos();
        if (!data) return;

        const money = (v) => '$' + Number(v || 0).toLocaleString('es-CL');
        const palette = ['#4f46e5', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#14b8a6', '#f97316', '#6366f1', '#84cc16', '#ec4899', '#64748b'];
        const paletteSoft = palette.map((c) => c + 'cc');

        window.Chart.defaults.font.family = 'ui-sans-serif, system-ui, sans-serif';
        window.Chart.defaults.font.size = 11;
        window.Chart.defaults.plugins.legend.labels.boxWidth = 12;

        const baseOpts = { responsive: true, maintainAspectRatio: false };

        const crear = (id, config) => {
            const el = document.getElementById(id);
            if (!el) return null;
            return new window.Chart(el, config);
        };

        const pat = data.patrimonio || {};
        const patEsMoneda = pat.formato === 'moneda';
        const patLabels = pat.labels || [];
        const patValores = pat.valores || [];
        const patColores = pat.colores || ['#3b82f6', '#f59e0b', '#94a3b8'];
        const patSuma = patValores.reduce((acc, v) => acc + Number(v || 0), 0);

        if (pat.subtitulo) {
            const sub = document.getElementById('chart-patrimonio-subtitulo');
            if (sub) sub.textContent = pat.subtitulo;
        }

        if (patSuma > 0) {
            crear('chart-patrimonio', {
                type: 'doughnut',
                data: {
                    labels: patLabels,
                    datasets: [{
                        data: patValores,
                        backgroundColor: patColores,
                        borderWidth: 2,
                        borderColor: '#ffffff',
                    }],
                },
                options: Object.assign({}, baseOpts, {
                    cutout: '52%',
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => {
                                    const valor = Number(ctx.parsed || 0);
                                    return patEsMoneda
                                        ? ' ' + money(valor)
                                        : ' ' + valor.toLocaleString('es-CL') + ' u.';
                                },
                            },
                        },
                    },
                }),
            });
        }

        crear('chart-ubicacion', {
            type: 'pie',
            data: {
                labels: data.ubicacion.labels,
                datasets: [{ data: data.ubicacion.unidades, backgroundColor: ['#2563eb', '#d97706'], borderWidth: 2 }],
            },
            options: Object.assign({}, baseOpts, { plugins: { legend: { position: 'bottom' } } }),
        });

        crear('chart-tipo', {
            type: 'doughnut',
            data: {
                labels: data.por_tipo.labels,
                datasets: [{ data: data.por_tipo.unidades, backgroundColor: ['#6366f1', '#a855f7'], borderWidth: 2 }],
            },
            options: Object.assign({}, baseOpts, { plugins: { legend: { position: 'bottom' } } }),
        });

        const barHorizontal = (id, labels, values, label, color, moneyFmt) => {
            if (!labels || !labels.length) return;
            ajustarAlturaBarra(id, labels.length, id === 'chart-depto-unidades' || id === 'chart-depto-valor' ? 288 : 320);
            crear(id, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{ label: label, data: values, backgroundColor: color, borderRadius: 6 }],
                },
                options: Object.assign({}, baseOpts, {
                    indexAxis: 'y',
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: moneyFmt ? { callback: (v) => money(v) } : {},
                        },
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: moneyFmt ? { callbacks: { label: (ctx) => ' ' + money(ctx.parsed.x) } } : {},
                    },
                }),
            });
        };

        barHorizontal('chart-depto-unidades', data.por_departamento.labels, data.por_departamento.unidades, 'Unidades', '#4f46e5', false);
        barHorizontal('chart-depto-valor', data.por_departamento.labels, data.por_departamento.valores, 'Valor', '#059669', true);
        barHorizontal('chart-oficinas', data.por_oficina.labels, data.por_oficina.unidades, 'Unidades', '#0ea5e9', false);
        barHorizontal('chart-categorias', data.por_categoria.labels, data.por_categoria.unidades, 'Unidades', '#8b5cf6', false);
        barHorizontal('chart-productos', data.top_productos.labels, data.top_productos.unidades, 'Unidades', '#f97316', false);

        if ((data.por_estado.labels || []).length) {
            crear('chart-estado', {
                type: 'bar',
                data: {
                    labels: data.por_estado.labels,
                    datasets: [{ label: 'Unidades', data: data.por_estado.unidades, backgroundColor: paletteSoft, borderRadius: 6 }],
                },
                options: Object.assign({}, baseOpts, {
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                    plugins: { legend: { display: false } },
                }),
            });
        }

        crear('chart-ingresos', {
            type: 'line',
            data: {
                labels: data.ingresos_mensuales.labels,
                datasets: [{
                    label: 'Unidades ingresadas',
                    data: data.ingresos_mensuales.unidades,
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.12)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                }],
            },
            options: Object.assign({}, baseOpts, {
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                plugins: { legend: { display: false } },
            }),
        });
    }

    function cargarChartJs(callback) {
        if (typeof window.Chart !== 'undefined') {
            callback();
            return;
        }

        const script = document.createElement('script');
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.7/chart.umd.min.js';
        script.crossOrigin = 'anonymous';
        script.onload = callback;
        script.onerror = function () {
            const fallback = document.createElement('script');
            fallback.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js';
            fallback.onload = callback;
            fallback.onerror = function () {
                console.error('No se pudo cargar Chart.js desde CDN.');
            };
            document.body.appendChild(fallback);
        };
        document.body.appendChild(script);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            cargarChartJs(iniciarGraficos);
        });
    } else {
        cargarChartJs(iniciarGraficos);
    }
})();
</script>
