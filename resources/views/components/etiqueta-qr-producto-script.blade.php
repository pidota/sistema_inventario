<script>
(function () {
    if (window.__etiquetaQrProductoInit) {
        return;
    }
    window.__etiquetaQrProductoInit = true;

    window.renderEstadoBadgeHtml = function (productoId, impreso, toggleUrl, csrf) {
        const base = 'btn-etiqueta-qr-estado inline-flex items-center gap-1 rounded-full font-semibold transition-colors hover:ring-2 hover:ring-offset-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-1 px-2 py-0.5 text-[10px]';
        const cls = impreso
            ? base + ' bg-emerald-100 text-emerald-800 hover:bg-emerald-200 focus-visible:ring-emerald-400'
            : base + ' bg-slate-100 text-slate-600 hover:bg-slate-200 focus-visible:ring-slate-400';
        const title = impreso ? 'Clic para marcar como pendiente' : 'Clic para marcar como impresa';
        const inner = impreso
            ? '<i class="fas fa-check text-[9px]" aria-hidden="true"></i> Impresa'
            : 'Pendiente';

        return '<button type="button" class="' + cls + '"'
            + ' data-producto-id="' + productoId + '"'
            + ' data-impreso="' + (impreso ? '1' : '0') + '"'
            + ' data-toggle-url="' + toggleUrl + '"'
            + ' data-csrf="' + csrf + '"'
            + ' title="' + title + '">' + inner + '</button>';
    };

    window.aplicarEstadoQrEnFilas = function (productoId, impresa) {
        const sampleBtn = document.querySelector('.btn-etiqueta-qr-estado[data-producto-id="' + productoId + '"]');
        const toggleUrl = sampleBtn ? sampleBtn.dataset.toggleUrl : '';
        const csrf = sampleBtn
            ? sampleBtn.dataset.csrf
            : (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

        document.querySelectorAll('tr[data-producto-row="' + productoId + '"], tr[data-producto-id="' + productoId + '"]').forEach(function (row) {
            row.dataset.qrImpreso = impresa ? '1' : '0';

            if (impresa) {
                row.classList.add('bg-emerald-50/80', 'ring-1', 'ring-inset', 'ring-emerald-100', 'border-l-4', 'border-l-emerald-500', 'qr-impreso');
                row.classList.remove('hover:bg-slate-50/80', 'hover:bg-slate-50');
            } else {
                row.classList.remove('bg-emerald-50/80', 'ring-1', 'ring-inset', 'ring-emerald-100', 'border-l-4', 'border-l-emerald-500', 'qr-impreso');
                if (!row.classList.contains('bg-red-50/70')) {
                    row.classList.add('hover:bg-slate-50/80');
                }
            }

            if (toggleUrl && csrf) {
                row.querySelectorAll('[data-qr-status]').forEach(function (cell) {
                    cell.innerHTML = window.renderEstadoBadgeHtml(productoId, impresa, toggleUrl, csrf);
                });
            }
        });
    };

    window.marcarFilaQrImpresa = function (productoId) {
        window.aplicarEstadoQrEnFilas(productoId, true);
    };

    window.imprimirEtiquetasQrProductos = function (productoIds, imprimirRoute, csrfToken, formato) {
        if (!productoIds.length) {
            return;
        }

        const tempForm = document.createElement('form');
        tempForm.method = 'POST';
        tempForm.action = imprimirRoute;
        tempForm.target = '_blank';
        tempForm.style.display = 'none';

        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = csrfToken;
        tempForm.appendChild(tokenInput);

        productoIds.forEach(function (id) {
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'ids[]';
            idInput.value = String(id);
            tempForm.appendChild(idInput);
        });

        const formatoInput = document.createElement('input');
        formatoInput.type = 'hidden';
        formatoInput.name = 'formato';
        formatoInput.value = formato || '8';
        tempForm.appendChild(formatoInput);

        document.body.appendChild(tempForm);
        tempForm.submit();
        tempForm.remove();

        productoIds.forEach(function (id) {
            window.marcarFilaQrImpresa(id);
        });
    };

    window.imprimirEtiquetaQrProducto = function (productoId, imprimirRoute, csrfToken, formato) {
        window.imprimirEtiquetasQrProductos([String(productoId)], imprimirRoute, csrfToken, formato || '1');
    };

    document.addEventListener('click', function (event) {
        const printBtn = event.target.closest('.btn-etiqueta-qr-producto');
        if (printBtn) {
            const productoId = printBtn.dataset.productoId;
            const imprimirRoute = printBtn.dataset.imprimirRoute;
            const csrfToken = printBtn.dataset.csrf;
            const formato = printBtn.dataset.formato || '1';
            if (productoId && imprimirRoute && csrfToken) {
                window.imprimirEtiquetaQrProducto(productoId, imprimirRoute, csrfToken, formato);
            }
            return;
        }

        const estadoBtn = event.target.closest('.btn-etiqueta-qr-estado');
        if (!estadoBtn || estadoBtn.disabled) {
            return;
        }

        const productoId = estadoBtn.dataset.productoId;
        const impresoActual = estadoBtn.dataset.impreso === '1';
        const toggleUrl = estadoBtn.dataset.toggleUrl;
        const csrf = estadoBtn.dataset.csrf;

        if (!productoId || !toggleUrl || !csrf) {
            return;
        }

        estadoBtn.disabled = true;

        fetch(toggleUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ impresa: !impresoActual }),
        })
            .then(function (response) {
                if (!response.ok) {
                    return response.json().then(function (data) {
                        throw new Error(data.message || 'No se pudo actualizar el estado.');
                    });
                }
                return response.json();
            })
            .then(function (data) {
                window.aplicarEstadoQrEnFilas(productoId, Boolean(data.impresa));
            })
            .catch(function (error) {
                window.alert(error.message || 'No se pudo actualizar el estado de la etiqueta QR.');
            })
            .finally(function () {
                estadoBtn.disabled = false;
            });
    });

    function getTableRows(table) {
        if (!table) {
            return [];
        }
        return Array.from(table.querySelectorAll('tbody tr[data-producto-row], tbody tr[data-producto-id]'));
    }

    function getVisibleRows(rows, soloPendientes) {
        return rows.filter(function (row) {
            if (row.style.display === 'none') {
                return false;
            }
            if (soloPendientes && row.dataset.qrImpreso === '1') {
                return false;
            }
            return true;
        });
    }

    function refreshBulkToolbar(toolbar) {
        const tableId = toolbar.dataset.targetTable;
        const table = tableId ? document.getElementById(tableId) : null;
        const rows = getTableRows(table);
        const soloPendientes = Boolean(toolbar.querySelector('.qr-bulk-solo-pendientes')?.checked);
        const visibleRows = getVisibleRows(rows, soloPendientes);
        const checkboxes = visibleRows.map(function (row) {
            return row.querySelector('.qr-item-bulk');
        }).filter(Boolean);
        const selected = checkboxes.filter(function (cb) {
            return cb.checked;
        }).length;

        const contador = toolbar.querySelector('.qr-bulk-contador');
        const btnImprimir = toolbar.querySelector('.qr-bulk-imprimir');
        const selectAll = toolbar.querySelector('.qr-bulk-select-all');

        if (contador) {
            contador.textContent = String(selected);
        }
        if (btnImprimir) {
            btnImprimir.disabled = selected === 0;
        }
        if (selectAll) {
            selectAll.checked = checkboxes.length > 0 && selected === checkboxes.length;
            selectAll.indeterminate = selected > 0 && selected < checkboxes.length;
        }
    }

    function applySoloPendientesFilter(toolbar) {
        const tableId = toolbar.dataset.targetTable;
        const table = tableId ? document.getElementById(tableId) : null;
        const soloPendientes = Boolean(toolbar.querySelector('.qr-bulk-solo-pendientes')?.checked);

        getTableRows(table).forEach(function (row) {
            if (soloPendientes && row.dataset.qrImpreso === '1') {
                row.style.display = 'none';
                const cb = row.querySelector('.qr-item-bulk');
                if (cb) {
                    cb.checked = false;
                }
            } else {
                row.style.display = '';
            }
        });

        refreshBulkToolbar(toolbar);
    }

    function initBulkToolbar(toolbar) {
        const tableId = toolbar.dataset.targetTable;
        const table = tableId ? document.getElementById(tableId) : null;
        if (!table) {
            return;
        }

        const selectAll = toolbar.querySelector('.qr-bulk-select-all');
        const soloPendientes = toolbar.querySelector('.qr-bulk-solo-pendientes');
        const btnImprimir = toolbar.querySelector('.qr-bulk-imprimir');

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                const rows = getVisibleRows(getTableRows(table), Boolean(soloPendientes?.checked));
                rows.forEach(function (row) {
                    const cb = row.querySelector('.qr-item-bulk');
                    if (cb) {
                        cb.checked = selectAll.checked;
                    }
                });
                refreshBulkToolbar(toolbar);
            });
        }

        if (soloPendientes) {
            soloPendientes.addEventListener('change', function () {
                applySoloPendientesFilter(toolbar);
            });
        }

        table.addEventListener('change', function (event) {
            if (event.target.classList.contains('qr-item-bulk')) {
                refreshBulkToolbar(toolbar);
            }
        });

        if (btnImprimir) {
            btnImprimir.addEventListener('click', function () {
                const ids = getTableRows(table)
                    .filter(function (row) {
                        const cb = row.querySelector('.qr-item-bulk');
                        return cb && cb.checked;
                    })
                    .map(function (row) {
                        return row.dataset.productoRow || row.dataset.productoId;
                    })
                    .filter(Boolean);

                const formato = toolbar.querySelector('.qr-bulk-formato')?.value || '8';
                window.imprimirEtiquetasQrProductos(
                    ids,
                    toolbar.dataset.imprimirRoute,
                    toolbar.dataset.csrf,
                    formato
                );
                refreshBulkToolbar(toolbar);
            });
        }

        refreshBulkToolbar(toolbar);
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.etiqueta-qr-bulk-toolbar').forEach(initBulkToolbar);
    });
})();
</script>
