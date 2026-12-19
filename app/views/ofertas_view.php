<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ofertas | Control de Inventario</title>
    <link rel="icon" type="image/png" href="/myvet/public/assets/logo.png">
    <link rel="shortcut icon" href="/myvet/public/assets/logo.ico" type="image/x-icon">

    <!-- CSS Frameworks & Iconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />

    <?php require_once __DIR__ . '/layout/icono.php' ?>
    <?php if (function_exists('cargarEstilos')) {
        cargarEstilos();
    } ?>

    <style>
        :root {
            --sidebar-width: 260px;
            --navbar-height: 65px;
            --apple-gray: #f5f5f7;
            --apple-blue: #0071e3;
            --apple-green: #34c759;
            --apple-red: #ff3b30;
        }

        body {
            background-color: var(--apple-gray);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        .main-content {

            padding: 40px;
            padding-top: calc(var(--navbar-height) + 20px);
        }

        .card-apple {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.04);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .header-title {
            font-weight: 600;
            letter-spacing: -0.02em;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border: 1px solid #d2d2d7;
            padding: 0.6rem 1rem;
            transition: all 0.2s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--apple-blue);
            box-shadow: 0 0 0 4px rgba(0, 113, 227, 0.1);
        }

        .btn-apple-primary {
            background-color: var(--apple-blue);
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 500;
            color: #fff;
            transition: transform 0.1s ease, background-color 0.2s ease;
        }

        .btn-apple-primary:hover {
            background-color: #0062c4;
            transform: scale(1.02);
            color: #fff;
        }

        .modal-content {
            border: none;
            border-radius: 20px;
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.12);
        }

        /* Scroll vertical con encabezado fijo */
        .tabla-scroll {
            max-height: 65vh;
            overflow-y: auto;
            overflow-x: auto;
        }

        .tabla-scroll thead th {
            position: sticky;
            top: 0;
            z-index: 2;

        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 20px;
                padding-top: 90px;
            }
        }
    </style>
</head>

<body>
    <?php if (function_exists('renderizarLayout'))
        renderizarLayout('Ofertas'); ?>

    <div class="main-content">
        <!-- ENCABEZADO -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div class="d-flex align-items-center">
                <div class="bg-primary text-white rounded-3 p-3 me-3 shadow-sm">
                    <i class="fas fa-tags fa-lg"></i>
                </div>
                <div>
                    <h2 class="header-title mb-0">Gestión de Ofertas</h2>
                    <p class="text-body-secondary mb-0">Administra descuentos y cantidades promocionales por producto
                    </p>
                </div>
            </div>
            <select name="almacen_id" id="almacen_id" class="form-select shadow-sm rounded-3 py-2" required
                onchange="cargarTablaOfertas()">
                <?php foreach ($listaAlmacenes as $a): ?>
                    <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="button" class="btn btn-apple-primary shadow-sm" id="btnAbrirModalCrear">
                <i class="fas fa-plus me-2"></i> Nueva Oferta
            </button>
        </div>

        <!-- TARJETA LISTADO Y BÚSQUEDA -->
        <div class="card card-apple shadow-sm rounded-4">
            <div class="p-3 border-bottom rounded-top-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <h6 class="m-0 fw-bold me-auto">
                        <i class="fas fa-percent me-2 text-primary"></i>Catálogo de Ofertas
                    </h6>
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3"
                        id="btnLimpiarBusqueda">
                        <i class="fas fa-sync-alt me-1"></i> Limpiar Búsqueda
                    </button>
                </div>

                <div class="row g-2 align-items-end pt-2">
                    <div class="col-md-5">
                        <label class="form-label text-xs fw-semibold text-secondary mb-1">Buscar Oferta</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" id="f_buscar_oferta" class="form-control form-control-sm"
                                placeholder="ID, producto_id o nombre de producto...">
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABLA OFERTAS (tabla HTML normal) -->
            <div class="table-responsive tabla-scroll p-0">
                <table class="table table-hover align-middle mb-0" id="tablaOfertas" style="font-size: 0.95rem;">
                    <thead>
                        <tr>
                            <th class="ps-4 py-3 text-uppercase small fw-bold text-body-secondary">ID</th>
                            <th class="py-3 text-uppercase small fw-bold text-body-secondary">Producto</th>
                            <th class="py-3 text-uppercase small fw-bold text-body-secondary text-end">Descuento</th>
                            <th class="py-3 text-uppercase small fw-bold text-body-secondary text-end">Cantidad</th>
                            <th class="pe-4 py-3 text-uppercase small fw-bold text-body-secondary text-end">Acciones
                            </th>
                        </tr>
                    </thead>
                    <tbody id="tbodyOfertas">
                        <!-- Las filas se llenan desde JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL CREAR OFERTA                                                    -->
    <!-- ===================================================================== -->
    <div class="modal fade" id="modalCrearOferta" tabindex="-1" aria-labelledby="modalCrearOfertaLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold" id="modalCrearOfertaLabel">
                        <i class="fas fa-plus-circle text-primary me-2"></i>Nueva Oferta
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <form id="formCrearOferta">
                    <div class="modal-body p-4">
                        <div>
                            <label class="form-label text-body-secondary fw-semibold small mb-1">
                                <i class="bi bi-box-seam me-1 text-primary"></i> Almacén de Cargo
                            </label>
                            <select name="almacen_id_crear" id="almacen_id_crear"
                                class="form-select shadow-sm rounded-3 py-2" required
                                onchange="  cargarProductosPorAlmacen()">
                                <?php foreach ($listaAlmacenes as $a): ?>
                                    <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>






                        <div class="mb-3">
                            <label class="form-label small text-uppercase fw-bold text-body-secondary">Producto</label>
                            <select name="producto_id" id="buscadorProductosCrear" class="form-select" required>
                                <option value="">Seleccione almacén primero...</option>
                            </select>
                        </div>

                        <!-- Selector de unidad de medida -->
                        <div class="mb-3">
                            <label class="form-label small text-uppercase fw-bold text-body-secondary">Unidad de
                                medida</label>
                            <select id="unidad_crear" class="form-select" disabled>
                                <option value="">Seleccione producto primero...</option>
                            </select>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label
                                    class="form-label small text-uppercase fw-bold text-body-secondary">Descuento</label>
                                <input type="number" step="0.01" min="0" name="descuento" id="crear_descuento"
                                    class="form-control" placeholder="0.00" required>
                            </div>
                            <div class="col-md-6">
                                <label
                                    class="form-label small text-uppercase fw-bold text-body-secondary">Cantidad</label>
                                <input type="number" step="0.0001" min="0.0001" name="cantidad" id="crear_cantidad"
                                    class="form-control" placeholder="0.00" required>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 pt-0 pb-4 px-4">
                        <button type="button" class="btn btn-light rounded-pill px-4"
                            data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-apple-primary rounded-pill px-4" id="btnGuardarOferta">
                            <i class="fas fa-save me-1"></i> Guardar Oferta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL EDITAR OFERTA                                                   -->
    <!-- ===================================================================== -->
    <div class="modal fade" id="modalEditarOferta" tabindex="-1" aria-labelledby="modalEditarOfertaLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold" id="modalEditarOfertaLabel">
                        <i class="fas fa-edit text-primary me-2"></i>Editar Oferta
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <form id="formEditarOferta">
                    <input type="hidden" name="id" id="editar_oferta_id">

                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small text-uppercase fw-bold text-body-secondary">Almacén</label>

                            <select name="almacen_id_editar" id="almacen_id_editar"
                                class="form-select shadow-sm rounded-3 py-2" required>
                                <?php foreach ($listaAlmacenes as $a): ?>
                                    <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>


                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-uppercase fw-bold text-body-secondary">Producto</label>
                            <select name="producto_id" id="buscadorProductosEditar" class="form-select" required>
                                <option value="">Seleccione almacén o producto...</option>
                            </select>
                        </div>

                        <!-- Selector de unidad de medida -->
                        <div class="mb-3">
                            <label class="form-label small text-uppercase fw-bold text-body-secondary">Unidad de
                                medida</label>
                            <select id="unidad_editar" class="form-select" disabled>
                                <option value="">Seleccione producto primero...</option>
                            </select>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label
                                    class="form-label small text-uppercase fw-bold text-body-secondary">Descuento</label>
                                <input type="number" step="0.01" min="0" name="descuento" id="editar_descuento"
                                    class="form-control" placeholder="0.00" required>
                            </div>
                            <div class="col-md-6">
                                <label
                                    class="form-label small text-uppercase fw-bold text-body-secondary">Cantidad</label>
                                <input type="number" step="0.0001" min="0.0001" name="cantidad" id="editar_cantidad"
                                    class="form-control" placeholder="0.00" required>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 pt-0 pb-4 px-4">
                        <button type="button" class="btn btn-light rounded-pill px-4"
                            data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-apple-primary rounded-pill px-4" id="btnActualizarOferta">
                            <i class="fas fa-check me-1"></i> Actualizar Oferta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- LIBRERÍAS JAVASCRIPT (ya sin DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const baseUrlOfertas = '/myvet/app/controllers/ofertasController.php';
        const baseUrlAcceso = '/myvet/app/controllers/accesoController.php';

        let modalCrearInstance;
        let modalEditarInstance;

        /* =====================================================================
           UTILIDADES
           ===================================================================== */

        function esc(t) {
            return $('<div>').text(t ?? '').html();
        }

        /* =====================================================================
           FUNCIONES DE MEDIDA
           Usan data-um (unidad base, factor 1), data-ur (unidad reporte, factor = data-factor)
           ===================================================================== */

        /**
         * Rellena el <select> de medida con máximo 2 opciones:
         *   1) Unidad base     -> data-um,  factor = 1
         *   2) Unidad reporte  -> data-ur,  factor = data-factor
         * Si ur es vacío o igual a um, solo se muestra la base.
         */
        function poblarSelectMedida($selectProducto, $selectMedida, idSeleccionado = null) {
            const $opt = $selectProducto.find('option:selected');
            $selectMedida.empty();

            if (!$opt.length || !$opt.val()) {
                $selectMedida
                    .append(new Option('Seleccione producto primero...', '', true, true))
                    .prop('disabled', true);
                return;
            }

            const ds = $opt[0].dataset || {};
            const um = (ds.um || 'Unidad').trim() || 'Unidad';
            const ur = (ds.ur || '').trim();
            const factor = parseFloat(ds.factor) || 1;

            // Opción 1: unidad base (factor 1)
            $selectMedida.append(
                $('<option>')
                    .val('base')
                    .text(um)
                    .attr('data-tipo', 'base')
                    .attr('data-factor', 1)
            );

            // Opción 2: unidad reporte (solo si existe y es distinta a la base)
            if (ur && ur !== um) {
                $selectMedida.append(
                    $('<option>')
                        .val('reporte')
                        .text(ur)
                        .attr('data-tipo', 'reporte')
                        .attr('data-factor', factor)
                );
            }

            $selectMedida.prop('disabled', false);

            // Selección por defecto / restaurada
            if (idSeleccionado != null && $selectMedida.find('option[value="' + idSeleccionado + '"]').length) {
                $selectMedida.val(String(idSeleccionado));
            } else {
                $selectMedida.val('base');
            }
        }

        function obtenerFactorMedida($selectMedida) {
            const $opt = $selectMedida.find('option:selected');
            if (!$opt.length) return 1;
            const f = parseFloat($opt.attr('data-factor'));
            return isNaN(f) || f === 0 ? 1 : f;
        }

        /**
         * cantidad_enviar = cantidad * factor
         *   - base:    factor = 1            -> cantidad * 1
         *   - reporte: factor = data-factor  -> cantidad * factor
         */
        function cantidadParaEnviar(cantidad, $selectMedida) {
            const factor = obtenerFactorMedida($selectMedida);
            return cantidad * factor;
        }

        /* =====================================================================
           CARGA DE PRODUCTOS
           ===================================================================== */

        async function recargarProductosPorAlmacen(almacenId = 1, productoSeleccionadoId = null) {
            const idFinal = almacenId || 1;
            const $select = $('#buscadorProductosEditar');

            const url = `${baseUrlAcceso}?action=obtenerProductosAlmacen&id=${encodeURIComponent(idFinal)}`;
            const resp = await fetch(url);
            const textoServidor = await resp.text();

            let res;
            try {
                res = JSON.parse(textoServidor);
            } catch (errJson) {
                console.error("❌ Respuesta no JSON de accesoController:", textoServidor);
                return;
            }

            if (!res.success) {
                console.error("❌ Error al obtener productos:", res.message);
                return;
            }

            $select.prop('disabled', false);
            $select.empty();
            $select.append(new Option('', '', true, true));

            if (Array.isArray(res.data)) {
                res.data.forEach(pr => {
                    const prodId = pr.producto_id ?? pr.id;
                    const nombreUpper = (pr.nombre || '').toUpperCase();
                    const skuUpper = (pr.sku || '').toUpperCase();
                    const option = new Option(`[${skuUpper}] ${nombreUpper}`, prodId, false, false);

                    $(option).attr({
                        'data-nombre': nombreUpper,
                        'data-medidas': JSON.stringify(pr.medidas_adicionales || []),
                        'data-sku': skuUpper,
                        'data-um': pr.unidad_medida || '',
                        'data-ur': pr.unidad_reporte || '',
                        'data-premin': pr.precio_minorista || 0,
                        'data-premat': pr.precio_mayorista || 0,
                        'data-predis': pr.precio_distribuidor || 0,
                        'data-factor': pr.factor_conversion || 1,
                        'data-stock': pr.stock || 1
                    });
                    $select.append(option);
                });
            }

            if (productoSeleccionadoId) {
                $select.val(String(productoSeleccionadoId));
            } else {
                $select.val('');
            }

            $select.trigger('change');
        }

        async function recargarProductosEditar(almacen_id, productoSeleccionadoId = null) {

            await recargarProductosPorAlmacen(almacen_id, productoSeleccionadoId);
        }

        async function cargarProductosPorAlmacen(almacenId = 1, productoSeleccionadoId = null) {
            const idFinal = $('#almacen_id_crear').val() || 1;
            const $select = $('#buscadorProductosCrear');

            const url = `${baseUrlAcceso}?action=obtenerProductosAlmacen&id=${encodeURIComponent(idFinal)}`;
            const resp = await fetch(url);
            const textoServidor = await resp.text();

            let res;
            try {
                res = JSON.parse(textoServidor);
            } catch (errJson) {
                console.error("❌ Respuesta no JSON de accesoController:", textoServidor);
                return;
            }

            if (!res.success) {
                console.error("❌ Error al obtener productos:", res.message);
                return;
            }

            $select.prop('disabled', false);
            $select.empty();
            // Opción vacía para que Select2 muestre el placeholder configurado
            $select.append(new Option('', '', true, true));

            if (Array.isArray(res.data)) {
                res.data.forEach(pr => {
                    const prodId = pr.producto_id ?? pr.id;
                    const nombreUpper = (pr.nombre || '').toUpperCase();
                    const skuUpper = (pr.sku || '').toUpperCase();
                    const option = new Option(`[${skuUpper}] ${nombreUpper}`, prodId, false, false);

                    $(option).attr({
                        'data-nombre': nombreUpper,
                        'data-medidas': JSON.stringify(pr.medidas_adicionales || []),
                        'data-sku': skuUpper,
                        'data-um': pr.unidad_medida || '',
                        'data-ur': pr.unidad_reporte || '',
                        'data-premin': pr.precio_minorista || 0,
                        'data-premat': pr.precio_mayorista || 0,
                        'data-predis': pr.precio_distribuidor || 0,
                        'data-factor': pr.factor_conversion || 1,
                        'data-stock': pr.stock || 1
                    });
                    $select.append(option);
                });
            }

            if (productoSeleccionadoId) {
                $select.val(String(productoSeleccionadoId));
            } else {
                $select.val('');
            }

            $select.trigger('change');
        }

        /* =====================================================================
           TABLA DE OFERTAS: se arma una fila (<tr>) por cada oferta
           ===================================================================== */

        function dibujarTabla(ofertas) {
            const $tbody = $('#tbodyOfertas');
            $tbody.empty();

            if (!ofertas.length) {
                $tbody.html(`
                <tr>
                    <td colspan="5" class="text-center text-muted py-5">
                        No hay ofertas para mostrar
                    </td>
                </tr>
            `);
                return;
            }

            ofertas.sort((a, b) => b.id - a.id);

            ofertas.forEach(o => {
                const factor = parseFloat(o.factor) || 1;
                const cantRaw = parseFloat(o.cantidad) || 0;
                const cantidad = cantRaw / factor;
                const cantidadReal = cantidad >= 1
                    ? `${formatearCantidad(cantidad)} ${o.ur || ''}`.trim()
                    : `${formatearCantidad(cantRaw)} ${o.um || ''}`.trim();

                $tbody.append(`
                <tr>
                    <td class="ps-4 font-monospace">${o.id}</td>
                    <td class="text-uppercase"><strong>${esc(o.producto)}</strong></td>
                    <td class="text-end fw-semibold text-success">$${parseFloat(o.descuento || 0).toFixed(2)}</td>
                    <td class="text-end fw-bold text-uppercase">${esc(cantidadReal || '0')}</td>
                    <td class="pe-4 text-end text-nowrap">
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill me-1"
                            onclick="abrirModalEditarOferta(${o.id})" title="Editar">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill"
                            onclick="eliminarOferta(${o.id})" title="Eliminar">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `);
            });
        }

        async function cargarTablaOfertas(termino = '') {
            const almacen_id = $('#almacen_id').val() || 1;
            const q = (termino || '').trim();
            const url = q !== ''
                ? `${baseUrlOfertas}?action=buscar&almacen_id=${almacen_id}&q=${encodeURIComponent(q)}`
                : `${baseUrlOfertas}?action=listar&almacen_id=${almacen_id}`;

            try {
                const r = await fetch(url);
                const texto = await r.text();

                if (!r.ok) {
                    console.error('HTTP', r.status, texto);
                    return Swal.fire('Error', `Servidor respondió ${r.status}`, 'error');
                }

                let res;
                try {
                    res = JSON.parse(texto);
                } catch (e) {
                    console.error('Respuesta NO es JSON:', texto);
                    return Swal.fire('Error', 'El servidor no devolvió JSON válido (revisa la consola)', 'error');
                }

                if (!res.success || !Array.isArray(res.data)) {
                    return dibujarTabla([]);
                }

                dibujarTabla(res.data);
            } catch (err) {
                console.error('Error de red:', err);
                Swal.fire('Error', 'Error de conexión con el servidor', 'error');
            }
        }

        /* =====================================================================
           EDITAR / ELIMINAR
           ===================================================================== */

        function formatearCantidad(n) {
            const num = parseFloat(n) || 0;
            let s = num.toFixed(4).replace(/\.?0+$/, '');
            return s === '' ? '0' : s;
        }

        async function abrirModalEditarOferta(id) {
            try {
                const r = await fetch(`${baseUrlOfertas}?action=obtener&id=${encodeURIComponent(id)}`);
                const res = await r.json();

                if (!res.success || !res.data) {
                    return Swal.fire('Error', res.message || 'No se pudo cargar la oferta', 'error');
                }

                const o = res.data;
                $('#editar_oferta_id').val(o.id);
                $('#editar_descuento').val(o.descuento);

                // Seleccionar el almacén de la oferta y cargar sus productos
                const almacenId = o.almacen_id || 1;
                $('#almacen_id_editar').val(almacenId);
                await recargarProductosEditar(almacenId, o.producto_id);

                if (!$('#buscadorProductosEditar option[value="' + o.producto_id + '"]').length && o.producto_id) {
                    const textoProd = o.producto ? `${o.producto} (ID: ${o.producto_id})` : `Producto #${o.producto_id}`;
                    $('#buscadorProductosEditar').append(new Option(textoProd, o.producto_id, true, true)).trigger('change');
                }

                poblarSelectMedida($('#buscadorProductosEditar'), $('#unidad_editar'));

                const $unidad = $('#unidad_editar');
                const $cantidad = $('#editar_cantidad');
                const cantRaw = parseFloat(o.cantidad) || 0;

                const $optReporte = $unidad.find('option[value="reporte"]');
                const factorReporte = parseFloat($optReporte.attr('data-factor')) || 1;

                if ($optReporte.length && factorReporte > 1 && (cantRaw / factorReporte) >= 1) {
                    $unidad.val('reporte');
                    $cantidad.val(formatearCantidad(cantRaw / factorReporte));
                } else {
                    $unidad.val('base');
                    $cantidad.val(formatearCantidad(cantRaw));
                }

                modalEditarInstance.show();
            } catch (err) {
                console.error(err);
                Swal.fire('Error', 'Error de conexión al consultar la oferta', 'error');
            }
        }
        async function eliminarOferta(id) {
            const confirmResult = await Swal.fire({
                title: `¿Eliminar oferta #${id}?`,
                text: 'Esta acción no se puede deshacer.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            });

            if (!confirmResult.isConfirmed) return;

            try {
                const body = new URLSearchParams();
                body.append('action', 'eliminar');
                body.append('id', id);

                const r = await fetch(baseUrlOfertas, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: body.toString()
                });
                const res = await r.json();

                if (!res.success) {
                    return Swal.fire('Error', res.message || 'No se pudo eliminar', 'error');
                }

                await Swal.fire('Eliminada', res.message || 'Oferta eliminada correctamente.', 'success');
                cargarTablaOfertas($('#f_buscar_oferta').val());
            } catch (err) {
                console.error(err);
                Swal.fire('Error', 'Error de conexión con el servidor', 'error');
            }
        }

        /* =====================================================================
           DOCUMENT READY
           ===================================================================== */

        $(document).ready(function () {
            modalCrearInstance = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalCrearOferta'));
            modalEditarInstance = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditarOferta'));

            $('#buscadorProductosCrear').select2({
                theme: 'bootstrap-5',
                dropdownParent: $('#modalCrearOferta'),
                width: '100%',
                placeholder: 'Escribe SKU o nombre...',
                allowClear: true
            });

            $('#buscadorProductosEditar').select2({
                theme: 'bootstrap-5',
                dropdownParent: $('#modalEditarOferta'),
                width: '100%',
                placeholder: 'Escribe SKU o nombre...',
                allowClear: true
            });

            $('#buscadorProductosCrear')
                .on('select2:select', function () {
                    poblarSelectMedida($(this), $('#unidad_crear'));
                })
                .on('select2:unselect', function () {
                    poblarSelectMedida($(this), $('#unidad_crear'));
                });

            $('#buscadorProductosEditar')
                .on('select2:select', function () {
                    poblarSelectMedida($(this), $('#unidad_editar'));
                })
                .on('select2:unselect', function () {
                    poblarSelectMedida($(this), $('#unidad_editar'));
                });

            cargarTablaOfertas();

            let searchTimer;
            $('#f_buscar_oferta').on('keyup', function () {
                clearTimeout(searchTimer);
                const val = $(this).val();
                searchTimer = setTimeout(() => {
                    cargarTablaOfertas(val);
                }, 300);
            });

            $('#btnLimpiarBusqueda').on('click', function () {
                $('#f_buscar_oferta').val('');
                cargarTablaOfertas('');
            });

            // Abrir modal crear
            $('#btnAbrirModalCrear').on('click', async function () {
                $('#formCrearOferta')[0].reset();
                const almacenInicial = $('#almacen_id_crear').val() || 1;
                await cargarProductosPorAlmacen(almacenInicial, null);
                poblarSelectMedida($('#buscadorProductosCrear'), $('#unidad_crear'));

                modalCrearInstance.show();
            });

            // Cambio de almacén en modal crear
            $('#almacen_id_crear').on('change', async function () {
                await cargarProductosPorAlmacen($(this).val(), null);
                poblarSelectMedida($('#buscadorProductosCrear'), $('#unidad_crear'));
            });

            // Cambio de almacén en modal editar
            $('#almacen_id_editar').on('change', function () {
                recargarProductosEditar();
            });

            /* -----------------------------------------------------------------
     SUBMIT CREAR
     cantidad_enviar = cantidad * factor
     ----------------------------------------------------------------- */
            $('#formCrearOferta').on('submit', async function (e) {
                e.preventDefault();

                const almacenId = $('#almacen_id_crear').val() || 1;
                const productoId = $('#buscadorProductosCrear').val();

                if (!productoId) {
                    return Swal.fire('Atención', 'Selecciona un producto.', 'warning');
                }

                const btn = document.getElementById('btnGuardarOferta');
                const htmlOriginal = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Guardando...';

                try {
                    const cantNum = parseFloat($('#crear_cantidad').val()) || 0;
                    const cantEnviar = cantidadParaEnviar(cantNum, $('#unidad_crear'));

                    const formData = new FormData(this);
                    formData.delete('almacen_id_crear');
                    formData.set('almacen_id', almacenId);
                    formData.set('producto_id', productoId);
                    formData.set('cantidad', cantEnviar.toFixed(4));
                    formData.set('action', 'guardar');

                    const r = await fetch(baseUrlOfertas, {
                        method: 'POST',
                        body: formData
                    });
                    const res = await r.json();

                    if (!res.success) {
                        return Swal.fire('Error', res.message || 'No se pudo guardar la oferta', 'error');
                    }

                    modalCrearInstance.hide();
                    await Swal.fire('Guardada', res.message || 'Oferta registrada correctamente.', 'success');
                    cargarTablaOfertas($('#f_buscar_oferta').val());
                } catch (err) {
                    console.error(err);
                    Swal.fire('Error', 'Error de conexión con el servidor', 'error');
                } finally {
                    btn.disabled = false;
                    btn.innerHTML = htmlOriginal;
                }
            });

            /* -----------------------------------------------------------------
               SUBMIT EDITAR
               cantidad_enviar = cantidad * factor
               ----------------------------------------------------------------- */
            $('#formEditarOferta').on('submit', async function (e) {
                e.preventDefault();

                const almacenId = $('#almacen_id_editar').val() || 1;
                const productoId = $('#buscadorProductosEditar').val();

                if (!productoId) {
                    return Swal.fire('Atención', 'Selecciona un producto.', 'warning');
                }

                const btn = document.getElementById('btnActualizarOferta');
                const htmlOriginal = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Actualizando...';

                try {
                    const cantNum = parseFloat($('#editar_cantidad').val()) || 0;
                    const cantEnviar = cantidadParaEnviar(cantNum, $('#unidad_editar'));

                    const formData = new FormData(this);
                    formData.delete('almacen_id_editar');
                    formData.set('almacen_id', almacenId);
                    formData.set('producto_id', productoId);
                    formData.set('cantidad', cantEnviar.toFixed(4));
                    formData.set('action', 'actualizar');

                    const r = await fetch(baseUrlOfertas, {
                        method: 'POST',
                        body: formData
                    });
                    const res = await r.json();

                    if (!res.success) {
                        return Swal.fire('Error', res.message || 'No se pudo actualizar la oferta', 'error');
                    }

                    modalEditarInstance.hide();
                    await Swal.fire('Actualizada', res.message || 'Oferta actualizada correctamente.', 'success');
                    cargarTablaOfertas($('#f_buscar_oferta').val());
                } catch (err) {
                    console.error(err);
                    Swal.fire('Error', 'Error de conexión con el servidor', 'error');
                } finally {
                    btn.disabled = false;
                    btn.innerHTML = htmlOriginal;
                }
            });
        });
    </script>
</body>

</html>