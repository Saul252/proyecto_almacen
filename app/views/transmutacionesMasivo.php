<?php /* views/transmutaciones.php */ ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transmutaciones | JSEA Sistem</title>
    <link rel="icon" type="image/png" href="/myvet/public/assets/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
    <?php require_once __DIR__ . '/layout/icono.php' ?>
    <?php if (function_exists('cargarEstilos'))
        cargarEstilos(); ?>
    <link href="/myvet/css/transmutaciones.css" rel="stylesheet">
    <style>
        .select2-container--default .select2-selection--single {
            height: 38px !important;
            padding: 5px 8px;
            background: var(--bs-body-bg, #fff) !important;
            border: 1px solid var(--bs-border-color, #dee2e6) !important;
            border-radius: .375rem !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: var(--bs-body-color, #212529) !important;
            line-height: 26px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
        }

        .select2-dropdown {
            background: var(--bs-body-bg, #fff) !important;
            z-index: 1060 !important;
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background: var(--bs-primary, #0d6efd) !important;
            color: #fff !important;
        }

        .box-ing {
            border-left: 4px solid #dc3545;
            background: rgba(220, 53, 69, .04);
        }

        .box-res {
            border-left: 4px solid #198754;
            background: rgba(25, 135, 84, .04);
        }

        .items-table th {
            font-size: .75rem;
            text-transform: uppercase;
            color: #6c757d;
        }

        .items-table td {
            vertical-align: middle;
        }

        .resultado-card .form-label {
            font-size: .75rem;
            text-transform: uppercase;
            color: #6c757d;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <?php if (function_exists('renderizarLayout'))
        renderizarLayout('Mermas'); ?>
    <div class="main-content">
        <div class="container-fluid">

            <div class="page-header mb-3">
                <div class="page-title">
                    <h1><i class="fas fa-random text-primary me-2"></i>Transmutación de Productos</h1>
                    <small class="text-body-secondary">Muchos ingredientes → un producto obtenido (receta de
                        cocina)</small>
                </div>
            </div>

            <!-- ============================================================= -->
            <!-- FORMULARIO N → 1                                               -->
            <!-- ============================================================= -->
            <div class="card card-custom mb-4">
                <div class="card-header-custom d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-plus-circle me-2"></i>Nueva Operación
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form id="formTransmutacion">

                        <!-- Almacén + Multiplicador + Observaciones -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-5">
                                <label class="form-label text-xs">Almacén de Trabajo</label>
                                <?php
                                $almacenSession = (int) ($_SESSION['almacen_id'] ?? 0);
                                $restringirAlmacen = ($almacenSession !== 0);
                                ?>
                                <select name="almacen_id" id="trans_almacen" class="form-select select2-general"
                                    required style="width:100%;">
                                    <?php if (!$restringirAlmacen): ?>

                                    <?php endif; ?>
                                    <?php foreach ($almacenes as $a): ?>
                                        <?php
                                        $idAlmacen = (int) $a['id'];
                                        $esSeleccionado = $restringirAlmacen && ($idAlmacen === $almacenSession);
                                        $deshabilitarOpcion = $restringirAlmacen && !$esSeleccionado;
                                        ?>
                                        <option value="<?= $idAlmacen ?>" <?= $esSeleccionado ? 'selected' : '' ?>
                                            <?= $deshabilitarOpcion ? 'disabled' : '' ?>>
                                            <?= htmlspecialchars($a['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label text-xs">Multiplicador</label>
                                <input type="number" step="0.01" min="0.01" name="multiplicador"
                                    id="trans_multiplicador" value="1" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-xs">Observaciones</label>
                                <input type="text" name="observaciones" id="trans_obs"
                                    class="form-control text-uppercase" placeholder="Notas del proceso...">
                            </div>
                        </div>

                        <div class="row g-4 align-items-start">
                            <!-- INGREDIENTES (N) + SELECTOR DE RECETA ARRIBA A LA IZQUIERDA -->
                            <div class="col-lg-7">
                                <div class="d-flex flex-nowrap gap-2 align-items-center mb-2">
                                    <select id="trans_receta_cargar" class="form-select form-select-sm flex-grow-1"
                                        style="min-width:0;">
                                        <option value="">-- Cargar plantilla guardada --</option>
                                    </select>
                                    <button type="button" id="btnCargarReceta"
                                        class="btn btn-sm btn-outline-primary flex-shrink-0 text-nowrap" disabled>
                                        <i class="fas fa-upload me-1"></i>Cargar
                                    </button>
                                </div>

                                <div class="section-box box-ing p-3 rounded">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="section-title text-danger m-0">
                                            <i class="fas fa-minus-circle me-2"></i>Elementos (Salen del inventario)
                                        </div>
                                        <button type="button" id="btnAddIngrediente"
                                            class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-plus"></i> Añadir elemento
                                        </button>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-sm items-table mb-0" id="tablaIngredientes">
                                            <thead>
                                                <tr>
                                                    <th style="min-width:200px;">Producto</th>
                                                    <th style="width:100px;">Cantidad</th>
                                                    <th style="min-width:180px;">Lote</th>
                                                    <th style="width:80px;">Stock</th>
                                                    <th style="width:40px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                    <div class="small text-muted mt-2">
                                        <i class="fas fa-info-circle"></i> El lote se elige al ejecutar la operación.
                                    </div>
                                </div>
                            </div>

                            <!-- RESULTADO ÚNICO (1) -->
                            <div class="col-lg-5">
                                <div class="section-box box-res p-3 rounded resultado-card">
                                    <div class="section-title text-success mb-2">
                                        <i class="fas fa-plus-circle me-2"></i>Producto Obtenido (Entra)
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Producto</label>
                                        <select id="result_producto" class="form-select select2-general" required
                                            style="width:100%;"></select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Cantidad obtenida</label>
                                        <input type="number" step="0.01" min="0.01" id="result_cantidad"
                                            class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Lote destino</label>
                                        <select id="result_lote" class="form-select select2-general" disabled
                                            style="width:100%;">
                                            <option value="0">-- Crear lote nuevo --</option>
                                        </select>
                                    </div>
                                    <div class="small text-muted">
                                        <i class="fas fa-info-circle"></i> Todo el costo de los ingredientes se asigna a
                                        este producto.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Guardar como receta + Ejecutar -->
                        <div class="row g-2 mt-4 align-items-center">
                            <div class="col-md-5">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text"><i class="fas fa-book"></i></span>
                                    <input type="text" id="receta_nombre" class="form-control"
                                        placeholder="Nombre de la plantilla (opcional)">
                                    <button type="button" id="btnGuardarReceta" class="btn btn-outline-primary">
                                        Guardar plantilla
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-7 text-end">
                                <button type="reset" class="btn btn-light btn-sm me-2">Limpiar</button>
                                <button type="submit" class="btn btn-primary btn-sm px-4 shadow">
                                    <i class="fas fa-check-circle me-1"></i> Ejecutar Transmutación
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

            <!-- ============================================================= -->
            <!-- HISTORIAL                                                      -->
            <!-- ============================================================= -->
            <div class="card card-custom">
                <div class="card-header-custom d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h6 class="m-0 font-weight-bold text-dark me-auto">
                        <i class="fas fa-history me-2"></i>Historial de Transmutaciones
                    </h6>
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="btnLimpiarFiltros">
                        <i class="fas fa-sync-alt me-1"></i> Limpiar Filtros
                    </button>
                </div>
                <div class="card-body">
                    <div class="row g-2 mb-3 align-items-end p-3 bg-light rounded border">
                        <div class="col-md-3">
                            <label class="form-label text-xs fw-bold text-secondary mb-1">Buscar</label>
                            <input type="text" id="f_search" class="form-control form-control-sm"
                                placeholder="ID, producto, receta...">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-xs fw-bold text-secondary mb-1">Almacén</label>
                            <select id="f_almacen" class="form-select form-select-sm">
                                <option value="0">Todos</option>
                                <?php foreach ($almacenes as $a): ?>
                                    <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-xs fw-bold text-secondary mb-1">Rango</label>
                            <select id="f_rango" class="form-select form-select-sm">
                                <option value="todos">Todas</option>
                                <option value="hoy">Hoy</option>
                                <option value="ayer">Ayer</option>
                                <option value="semana">Esta Semana</option>
                                <option value="mes">Este Mes</option>
                                <option value="personalizado">Personalizado</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-none" id="box_fechas_custom">
                            <div class="row g-1">
                                <div class="col-6"><input type="date" id="f_inicio"
                                        class="form-control form-control-sm">
                                </div>
                                <div class="col-6"><input type="date" id="f_fin" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="tablaHistorial" style="width:100%;">
                            <thead class="table-light">
                                <tr>
                                    <th width="60px">ID</th>
                                    <th>Fecha</th>
                                    <th>Almacén</th>
                                    <th>Receta</th>
                                    <th>Ingredientes (Salen)</th>
                                    <th>Obtenido (Entra)</th>
                                    <th>Responsable</th>
                                    <th width="80px"></th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>

        (() => {

            'use strict';
            const $ = jQuery;

            // ============ Config ============
            const baseUrl = '/myvet/app/controllers/transmutacionesControllerMasivo.php';
            const mermasUrl = '/myvet/app/controllers/mermasController.php'; // fallback productos

            // ============ Elementos jQuery ============
            const $almacen = $('#trans_almacen');
            const $multiplicador = $('#trans_multiplicador');
            const $recetaNombre = $('#receta_nombre');
            const $recetaSelect = $('#trans_receta_cargar');
            const $btnCargarReceta = $('#btnCargarReceta');
            const $tbodyIng = $('#tablaIngredientes tbody');
            const $resultProducto = $('#result_producto');
            const $resultCantidad = $('#result_cantidad');
            const $resultLote = $('#result_lote');

            let allProductsCache = null;
            let productosWarnOnce = false;
            let tablaHistorial = null;

            // ==========================================================
            // 🔑 Almacén se lee SIEMPRE en el momento de la petición
            // ==========================================================
            const almacenActual = () => String($almacen.val() || '');

            // ==========================================================
            // AJAX con jQuery (promesa que resuelve null en error)
            // ==========================================================
            function ajaxJSON(url, options = {}) {
                return new Promise(resolve => {
                    $.ajax({
                        url,
                        type: options.type || 'GET',
                        data: options.data || {},
                        dataType: 'json',
                        timeout: options.timeout || 8000
                    })
                        .done(res => resolve(res))
                        .fail(xhr => {
                            if (xhr.statusText !== 'abort') {
                                console.warn('AJAX falló:', url, '→', xhr.status, xhr.statusText,
                                    (xhr.responseText || '').slice(0, 180));
                            }
                            resolve(null);
                        });
                });
            }

            function escapeHtml(s) {
                return String(s).replace(/[&<>"']/g, c => ({
                    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                }[c]));
            }

            // ============ Select2 helpers ============
            function initSelect2($el) {
                if ($el.length && !$el.data('select2')) {
                    $el.select2({ width: '100%', placeholder: 'Seleccione...' });
                }
            }

            function setSelectOptions($el, html) {
                if (!$el.length) return;
                if ($el.data('select2')) $el.select2('destroy');
                $el.html(html);
                $el.select2({ width: '100%', placeholder: 'Seleccione...' });
            }

            function buildProductOptions(products) {
                if (!products.length) return '<option value="">(sin productos)</option>';
                return '<option value="">Seleccione...</option>' +
                    products.map(p =>
                        `<option value="${p.id}">${escapeHtml(p.sku || '')} - ${escapeHtml(p.nombre || '')} (${escapeHtml(p.unidad_medida || '')})</option>`
                    ).join('');
            }

            // ==========================================================
            // Productos: NO recibe almacenId, lo lee al llamar
            // ==========================================================
            async function cargarProductosAlmacen() {
                const almacenId = almacenActual();
                if (!almacenId) return [];
                if (allProductsCache && allProductsCache.almacenId === almacenId) {
                    return allProductsCache.data;
                }

                let data = await ajaxJSON(`${baseUrl}?action=obtenerProductos`, {
                    data: { almacen_id: almacenId }
                });
                if (!Array.isArray(data)) {
                    data = await ajaxJSON(`${mermasUrl}?action=obtenerProductosAlmacen`, {
                        data: { almacen_id: almacenId }
                    });
                }
                if (!Array.isArray(data)) {
                    if (!productosWarnOnce) {
                        productosWarnOnce = true;
                        console.warn('⚠️ No se pudo cargar el catálogo de productos del almacén.');
                    }
                    return [];
                }
                if (almacenActual() !== almacenId) return []; // cambió mientras cargaba
                allProductsCache = { almacenId, data };
                return data;
            }

            // ==========================================================
            // Lotes: NO recibe almacenId, lo lee al llamar
            // ==========================================================
            async function cargarLotes(productoId) {
                const almacenId = almacenActual();
                if (!productoId || !almacenId) return [];
                const data = await ajaxJSON(`${baseUrl}?action=obtenerLotes`, {
                    data: { producto_id: productoId, almacen_id: almacenId }
                });
                return Array.isArray(data) ? data : [];
            }

            // ==========================================================
            // Fila de ingrediente
            // ==========================================================
            function addIngrediente(data = null) {
                const $tr = $(`
            <tr class="fila-ingrediente">
                <td><select class="form-select form-select-sm prod-ing" required></select></td>
                <td><input type="number" step="0.01" min="0.01" class="form-control form-control-sm cant-ing" required></td>
                <td><select class="form-select form-select-sm lote-ing" disabled required>
                    <option value="">Seleccione producto...</option></select></td>
                <td><span class="stock-ing small text-muted">-</span></td>
                <td><button type="button" class="btn btn-sm btn-outline-danger btn-del" title="Quitar"><i class="fas fa-trash"></i></button></td>
            </tr>
        `);
                $tbodyIng.append($tr);
                wireIngredienteRow($tr, data);
                return $tr;
            }

            async function wireIngredienteRow($tr, data) {
                const $prod = $tr.find('.prod-ing');
                const $lote = $tr.find('.lote-ing');
                const $cant = $tr.find('.cant-ing');
                const $stk = $tr.find('.stock-ing');

                initSelect2($prod);
                initSelect2($lote);

                // Cargar productos si ya hay almacén (lee almacenActual() dentro)
                if (almacenActual()) {
                    const prods = await cargarProductosAlmacen();
                    if ($tr.closest('body').length) {
                        setSelectOptions($prod, buildProductOptions(prods));
                    }
                }

                $prod.on('change', async function () {
                    const pid = this.value;
                    if (!pid) {
                        setSelectOptions($lote, '<option value="">Seleccione producto...</option>');
                        $lote.prop('disabled', true);
                        $stk.text('-');
                        return;
                    }
                    const almacenInicio = almacenActual();
                    const lotes = await cargarLotes(pid); // ← almacén se lee al llamar
                    // Guardas: el almacén cambió o la fila fue eliminada
                    if (almacenActual() !== almacenInicio || !$tr.closest('body').length) return;

                    const html = '<option value="">Seleccione lote...</option>' +
                        lotes.map(l =>
                            `<option value="${l.id}" data-stock="${l.cantidad_actual}">${escapeHtml(l.codigo_lote)} (Disp: ${l.cantidad_actual})</option>`
                        ).join('');
                    setSelectOptions($lote, html);
                    $lote.prop('disabled', false);
                });

                $lote.on('change', function () {
                    const stock = parseFloat(this.selectedOptions[0]?.dataset.stock || 0);
                    $stk.text(stock.toFixed(2));
                    $cant.attr('max', stock);
                });

                $tr.find('.btn-del').on('click', () => $tr.remove());

                if (data) {
                    if (data.producto_id) {
                        $prod.val(String(data.producto_id)).trigger('change.select2');
                        $prod.trigger('change');
                        setTimeout(() => {
                            if (data.cantidad && $tr.closest('body').length) $cant.val(data.cantidad);
                        }, 300);
                    } else if (data.cantidad) {
                        $cant.val(data.cantidad);
                    }
                }
            }

            // ==========================================================
            // Producto resultado (único)
            // ==========================================================
            function setupResultado() {
                initSelect2($resultProducto);
                initSelect2($resultLote);

                $resultProducto.on('change', async function () {
                    const pid = this.value;
                    if (!pid) {
                        setSelectOptions($resultLote, '<option value="0">-- Crear lote nuevo --</option>');
                        $resultLote.prop('disabled', true);
                        return;
                    }
                    const almacenInicio = almacenActual();
                    const lotes = await cargarLotes(pid); // ← almacén se lee al llamar
                    if (almacenActual() !== almacenInicio) return;

                    const html = '<option value="0">-- Crear lote nuevo --</option>' +
                        lotes.map(l =>
                            `<option value="${l.id}">Sumar a: ${escapeHtml(l.codigo_lote)} (Disp: ${l.cantidad_actual})</option>`
                        ).join('');
                    setSelectOptions($resultLote, html);
                    $resultLote.prop('disabled', false);
                });
            }

            // ==========================================================
            // Cambio de almacén
            // ==========================================================
            async function onAlmacenChange() {
                const aId = almacenActual();
                allProductsCache = null;

                if (!aId) {
                    $tbodyIng.empty();
                    setSelectOptions($resultProducto, '<option value="">Seleccione almacén primero...</option>');
                    $resultProducto.prop('disabled', true).val('');
                    $resultCantidad.val('');
                    setSelectOptions($resultLote, '<option value="0">-- Crear lote nuevo --</option>');
                    $resultLote.prop('disabled', true);
                    return;
                }

                $resultProducto.prop('disabled', false);

                const prods = await cargarProductosAlmacen();
                if (almacenActual() !== aId) return; // cambió mientras cargaba

                if (!prods.length) {
                    alert('⚠️ No se pudieron cargar los productos del almacén.');
                }
                setSelectOptions($resultProducto, buildProductOptions(prods));
                $resultProducto.prop('disabled', false);

                $tbodyIng.empty();
                addIngrediente();

                await cargarListaRecetas(); // ← sin argumentos
            }

            // ==========================================================
            // Recetas: NO recibe almacenId, lo lee al llamar
            // ==========================================================
            async function cargarListaRecetas() {
                const almacenId = $('#trans_almacen').val();
                $recetaSelect.html('<option value="">-- Cargar plantilla guardada --</option>');
                $btnCargarReceta.prop('disabled', true);
                if (!almacenId) return;

                const recetas = await ajaxJSON(`${baseUrl}?action=obtenerRecetas`, {
                    data: { almacen_id: almacenId }
                });
                if (almacenActual() !== almacenId) return;
                if (Array.isArray(recetas)) {
                    recetas.forEach(r => $recetaSelect.append(new Option(r.nombre, r.id)));
                }
            }

            $recetaSelect.on('change', () => {
                $btnCargarReceta.prop('disabled', !$recetaSelect.val());
            });

            $btnCargarReceta.on('click', async () => {
                const id = $recetaSelect.val();
                if (!id) return;

                const almacenInicio = almacenActual();
                const data = await ajaxJSON(`${baseUrl}?action=obtenerReceta`, { data: { id } });
                if (almacenActual() !== almacenInicio) return;

                if (!data || !Array.isArray(data.items) || !data.items.length) {
                    alert('No se pudo cargar la receta.');
                    return;
                }

                const mult = parseFloat($multiplicador.val() || 1) || 1;

                $tbodyIng.empty();
                $resultProducto.val('').trigger('change.select2');
                $resultCantidad.val('');
                setSelectOptions($resultLote, '<option value="0">-- Crear lote nuevo --</option>');
                $resultLote.prop('disabled', true);

                for (const it of data.items) {
                    const cant = (parseFloat(it.cantidad || 0) * mult).toFixed(2);
                    if (it.tipo === 'entrada') {
                        addIngrediente({ producto_id: it.producto_id, cantidad: cant });
                    } else if (it.tipo === 'salida') {
                        $resultProducto.val(String(it.producto_id)).trigger('change.select2');
                        $resultProducto.trigger('change');
                        $resultCantidad.val(cant);
                    }
                }
                if (!$tbodyIng.children().length) addIngrediente();
            });

            // ==========================================================
            // Construir items
            // ==========================================================
            function construirItems() {
                const items = [];
                $tbodyIng.find('.fila-ingrediente').each(function () {
                    const $tr = $(this);
                    const pid = $tr.find('.prod-ing').val();
                    const lid = $tr.find('.lote-ing').val();
                    const cant = parseFloat($tr.find('.cant-ing').val() || 0);
                    if (pid && lid && cant > 0) {
                        items.push({ tipo: 'entrada', producto_id: +pid, lote_id: +lid, cantidad: cant });
                    }
                });
                const rpid = $resultProducto.val();
                const rlid = $resultLote.val() || 0;
                const rcant = parseFloat($resultCantidad.val() || 0);
                if (rpid && rcant > 0) {
                    items.push({ tipo: 'salida', producto_id: +rpid, lote_id: +rlid, cantidad: rcant });
                }
                return items;
            }

            // ==========================================================
            // Submit ejecutar
            // ==========================================================
            $('#formTransmutacion').on('submit', async function (e) {
                e.preventDefault();
                if (!almacenActual()) { alert('Seleccione un almacén.'); return; }

                const items = construirItems();
                const nIng = items.filter(i => i.tipo === 'entrada').length;
                const nRes = items.filter(i => i.tipo === 'salida').length;
                if (nIng < 1) { alert('Añade al menos un ingrediente con lote y cantidad.'); return; }
                if (nRes !== 1) { alert('Debe haber exactamente un producto obtenido.'); return; }

                const $btn = $(this).find('button[type="submit"]').prop('disabled', true);

                try {
                    const res = await ajaxJSON(`${baseUrl}?action=guardar`, {
                        type: 'POST',
                        data: {
                            action: 'guardar',
                            almacen_id: almacenActual(), // ← leído AHORA
                            receta_id: $recetaSelect.val() || 0,
                            multiplicador: $multiplicador.val() || 1,
                            observaciones: $('#trans_obs').val() || '',
                            items: JSON.stringify(items)
                        }
                    });
                    if (!res) { alert('Error de conexión con el servidor.'); return; }
                    if (res.status === 'success') {
                        alert(`✅ Transmutación #${res.t_id} registrada.`);
                        location.reload();
                    } else {
                        alert('❌ ' + (res.message || 'Error desconocido.'));
                    }
                } finally {
                    $btn.prop('disabled', false);
                }
            });

            // ==========================================================
            // Guardar receta
            // ==========================================================
            $('#btnGuardarReceta').on('click', async () => {
                if (!almacenActual()) return alert('Seleccione un almacén.');
                if (!$recetaNombre.val().trim()) return alert('Escribe el nombre de la receta.');

                const items = [];
                $tbodyIng.find('.fila-ingrediente').each(function () {
                    const $tr = $(this);
                    const pid = $tr.find('.prod-ing').val();
                    const cant = parseFloat($tr.find('.cant-ing').val() || 0);
                    if (pid && cant > 0) items.push({ tipo: 'entrada', producto_id: +pid, cantidad: cant });
                });
                const rpid = $resultProducto.val();
                const rcant = parseFloat($resultCantidad.val() || 0);
                if (rpid && rcant > 0) items.push({ tipo: 'salida', producto_id: +rpid, cantidad: rcant });

                if (!items.some(i => i.tipo === 'entrada') || !items.some(i => i.tipo === 'salida')) {
                    return alert('La receta necesita al menos un ingrediente y un producto obtenido.');
                }

                const res = await ajaxJSON(`${baseUrl}?action=guardarReceta`, {
                    type: 'POST',
                    data: {
                        action: 'guardarReceta',
                        almacen_id: almacenActual(), // ← leído AHORA
                        nombre: $recetaNombre.val().trim(),
                        notas: '',
                        items: JSON.stringify(items)
                    }
                });
                if (!res) return alert('Error de conexión.');
                if (res.status === 'success') {
                    alert(res.message);
                    $recetaNombre.val('');
                    await cargarListaRecetas(); // ← sin argumentos
                } else {
                    alert('❌ ' + (res.message || 'Error.'));
                }
            });

            // ==========================================================
            // Historial
            // ==========================================================
            function renderLineas(str, color) {
                if (!str) return '<span class="text-muted">-</span>';
                return str.split('||').map(line => {
                    const [nombre, cant, uni] = line.split('::');
                    return `<div class="small">
                <span class="fw-semibold">${escapeHtml(nombre)}</span>
                <span class="fw-bold text-${color} ms-1">${color === 'danger' ? '-' : '+'}${cant}</span>
                <span class="text-muted">${escapeHtml(uni || '')}</span>
            </div>`;
                }).join('');
            }

            function initHistorialTable() {
                tablaHistorial = $('#tablaHistorial').DataTable({
                    destroy: true,
                    language: { url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json' },
                    ajax: {
                        url: `${baseUrl}?action=listar`,
                        type: 'GET',
                        dataSrc: json => Array.isArray(json) ? json : (console.warn('Listado inesperado:', json), []),
                        data: d => {
                            d.f_search = $('#f_search').val();
                            d.f_almacen = $('#f_almacen').val();
                            d.f_rango = $('#f_rango').val();
                            d.f_inicio = $('#f_inicio').val();
                            d.f_fin = $('#f_fin').val();
                        },
                        error: (xhr, err, thrown) =>
                            console.warn('DataTables AJAX error:', err, thrown, (xhr?.responseText || '').slice(0, 180))
                    },
                    columns: [
                        { data: 'id', render: id => `<span class="badge bg-light text-dark border">#${id}</span>` },
                        {
                            data: 'fecha_registro', render: v => {
                                if (!v) return 'N/A';
                                const d = new Date(v);
                                return isNaN(d) ? v :
                                    d.toLocaleDateString('es-ES', { day: '2-digit', month: '2-digit', year: 'numeric' }) + ' ' +
                                    d.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit' });
                            }
                        },
                        { data: 'almacen', render: v => `<i class="fas fa-warehouse me-1 text-secondary"></i>${escapeHtml(v || 'N/A')}` },
                        { data: 'receta', render: v => v ? `<span class="badge bg-primary-subtle text-primary">${escapeHtml(v)}</span>` : '<span class="text-muted">-</span>' },
                        { data: 'origenes', render: v => renderLineas(v, 'danger') },
                        { data: 'destinos', render: v => renderLineas(v, 'success') },
                        { data: 'usuario_nombre', render: v => `<i class="fas fa-user-circle me-1 text-secondary"></i><small>${escapeHtml(v || 'Sistema')}</small>` },
                        {
                            data: 'id', orderable: false, render: id =>
                                `<button class="btn btn-sm btn-outline-danger btn-revertir" data-id="${id}" title="Revertir">
                        <i class="fas fa-undo"></i>
                    </button>`
                        }
                    ],
                    order: [[0, 'desc']],
                    pageLength: 10,
                    responsive: true,
                    dom: '<"d-flex justify-content-between"f>rt<"d-flex justify-content-between"ip>'
                });
            }

            // ============ Filtros ============
            $('#f_almacen, #f_rango, #f_inicio, #f_fin').on('change', () => tablaHistorial?.ajax.reload());
            let searchTO;
            $('#f_search').on('keyup', () => {
                clearTimeout(searchTO);
                searchTO = setTimeout(() => tablaHistorial?.ajax.reload(), 300);
            });
            $('#f_rango').on('change', function () {
                $('#box_fechas_custom').toggleClass('d-none', this.value !== 'personalizado');
                if (this.value !== 'personalizado') $('#f_inicio, #f_fin').val('');
            });
            $('#btnLimpiarFiltros').on('click', () => {
                $('#f_search').val('');
                $('#f_almacen').val('0');
                $('#f_rango').val('todos').trigger('change');
                $('#f_inicio, #f_fin').val('');
                tablaHistorial?.ajax.reload();
            });

            // ============ Revertir ============
            $('#tablaHistorial').on('click', '.btn-revertir', async function () {
                const id = this.dataset.id;
                if (!confirm(`¿Revertir la transmutación #${id}? Se devolverá el stock y se eliminarán los movimientos.`)) return;
                const j = await ajaxJSON(`${baseUrl}?action=eliminar`, {
                    type: 'POST',
                    data: { action: 'eliminar', id }
                });
                if (!j) return alert('Error de conexión.');
                if (j.status === 'success') {
                    alert(j.message);
                    tablaHistorial?.ajax.reload(null, false);
                } else {
                    alert('❌ ' + (j.message || 'Error.'));
                }
            });

            // ============ Botón añadir ingrediente ============
            $('#btnAddIngrediente').on('click', () => addIngrediente());

            // ============ Almacén change ============
            $almacen.on('change', () => {
                onAlmacenChange().catch(e => console.error('onAlmacenChange:', e));
            });

            // ============ Arranque ============
            $(function () {
                initSelect2($almacen);
                setupResultado();
                cargarListaRecetas();
                initHistorialTable();

                const opts = $almacen.find('option[value!=""]');
                if (opts.length === 1) {
                    $almacen.val(opts.eq(0).val()).trigger('change');
                } else {
                    addIngrediente();
                }
            });
        })();
    </script>