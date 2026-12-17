<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entregas | Sistema</title>
    <link rel="icon" type="image/png" href="/myvet/public/assets/logo.png">

    <link rel="shortcut icon" href="/myvet/public/assets/logo.ico" type="image/x-icon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <?php require_once __DIR__ . '/layout/icono.php' ?>
    <?php if (function_exists('cargarEstilos')) {
        cargarEstilos();
    } ?>

    <!-- Failsafe: si cualquier script falla, el loader no se queda atrapado -->
    <script>
        window.addEventListener('error', function () {
            var l = document.getElementById('pageLoader');
            if (l) l.classList.add('oculto');
        });
    </script>

    <style>
        /* ============================================================
       BASE
       ============================================================ */
        :root {
            --sidebar-width: 250px;
            --surface-radius: 14px;
            --surface-border: var(--bs-border-color-translucent);
            --shadow-soft: 0 1px 2px rgba(0, 0, 0, .04), 0 4px 16px rgba(0, 0, 0, .04);
        }

        [data-bs-theme="dark"] {
            --surface-border: rgba(255, 255, 255, .08);
            --shadow-soft: 0 1px 2px rgba(0, 0, 0, .4), 0 4px 16px rgba(0, 0, 0, .3);
        }

        body {
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
            overflow-x: hidden;
            padding-top: 20px;
        }

        .main-content {

            padding: 2rem;
            min-height: 100vh;
            transition: all .3s;
        }

        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
        }

        /* ============================================================
       TABLA — superficie adaptativa
       ============================================================ */
        .scroll-table {
            background: var(--bs-body-bg);
            border: 1px solid var(--surface-border);
            border-radius: var(--surface-radius);
            box-shadow: var(--shadow-soft);
            overflow: hidden;
        }

        #tablaVentas {
            --bs-table-bg: transparent;
            --bs-table-color: var(--bs-body-color);
            margin: 0;
        }

        #tablaVentas thead.sticky-top th {
            background-color: var(--bs-tertiary-bg);
            color: var(--bs-secondary-color);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .06em;
            font-size: .68rem;
            padding: 14px 12px;
            border: none;
            border-bottom: 1px solid var(--surface-border);
            white-space: nowrap;
        }

        #tablaVentas tbody tr {
            transition: background-color .15s ease;
        }

        #tablaVentas tbody tr:hover {
            background-color: var(--bs-tertiary-bg);
        }

        #tablaVentas tbody td {
            border-color: var(--surface-border);
            vertical-align: middle;
        }

        /* Fila de totales — adaptativa */
        #tablaVentas tbody tr.table-light {
            --bs-table-bg: var(--bs-tertiary-bg);
            --bs-table-color: var(--bs-body-color);
            --bs-table-border-color: var(--surface-border);
        }

        .card-title-text {
            color: var(--bs-emphasis-color);
            letter-spacing: -.01em;
        }

        /* ============================================================
       FILTROS
       ============================================================ */
        .filter-card {
            background: var(--bs-body-bg);
            border: 1px solid var(--surface-border);
            border-radius: var(--surface-radius);
            box-shadow: var(--shadow-soft);
        }

        .filter-card .form-control,
        .filter-card .form-select,
        .filter-card .input-group-text {
            background-color: var(--bs-body-bg);
            border-color: var(--surface-border);
            color: var(--bs-body-color);
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .filter-card .form-control:focus,
        .filter-card .form-select:focus {
            border-color: var(--bs-primary);
            box-shadow: 0 0 0 .15rem rgba(var(--bs-primary-rgb), .15);
        }

        /* ============================================================
       BOTONES
       ============================================================ */
        .btn-action {
            background-color: var(--bs-secondary-bg);
            color: var(--bs-body-color);
            border: 1px solid var(--surface-border);
        }

        .btn-action:hover {
            background-color: var(--bs-tertiary-bg);
            color: var(--bs-emphasis-color);
        }

        /* Botón animado — degradado sobrio, adaptado a dark mode */
        .btn-animado-entrega {
            position: relative;
            overflow: hidden;
            color: #fff;
            font-weight: 600;
            letter-spacing: .3px;
            transition: transform .25s ease, box-shadow .25s ease;
            background: linear-gradient(135deg, #4f46e5, #7c3aed, #db2777);
            background-size: 200% 200%;
            box-shadow: 0 4px 14px rgba(79, 70, 229, .28);
        }

        .btn-animado-entrega:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(79, 70, 229, .4);
            color: #fff;
        }

        .btn-animado-entrega::before {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, .28), transparent);
            animation: brillo 3.5s linear infinite;
        }

        @keyframes brillo {
            0% {
                left: -120%;
            }

            100% {
                left: 140%;
            }
        }

        /* ============================================================
       PAGE LOADER
       ============================================================ */
        #pageLoader {
            position: fixed;
            inset: 0;
            z-index: 9998;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: rgba(245, 245, 247, .85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            transition: opacity .35s ease, visibility .35s ease;
        }

        [data-bs-theme="dark"] #pageLoader {
            background: rgba(28, 28, 30, .85);
        }

        #pageLoader.oculto {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .page-loader-logo {
            width: 68px;
            height: 68px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #376bd8, #2855b8);
            color: #fff;
            font-size: 1.8rem;
            box-shadow: 0 12px 30px rgba(55, 107, 216, .35);
            animation: pulseLogo 1.6s ease-in-out infinite;
        }

        .page-loader-spinner {
            margin-top: 22px;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 3px solid rgba(55, 107, 216, .15);
            border-top-color: #376bd8;
            animation: girar .85s linear infinite;
        }

        .page-loader-text {
            margin-top: 16px;
            font-weight: 600;
            font-size: .9rem;
            color: var(--bs-body-color);
        }

        @keyframes girar {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes pulseLogo {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.06);
            }
        }

        /* ============================================================
       MODALES Y OTROS
       ============================================================ */
        .modal-header {
            background-color: var(--bs-emphasis-color);
            color: var(--bs-body-bg);
            border: none;
        }

        .input-entrega {
            border: 2px solid var(--bs-success) !important;
            max-width: 90px;
            text-align: center;
            font-weight: bold;
        }

        /* Botones de acción de la tabla */
        .btn-tabla {
            width: 28px;
            height: 28px;
        }

        .btn-tabla i {
            font-size: .85rem;
        }
    </style>
</head>

<body>
    <?php if (function_exists('renderizarLayout')) {
        renderizarLayout($paginaActual);
    } ?>
    <div id="pageLoader">
        <div class="page-loader-logo">
            <i class="bi bi-bag-check-fill"></i>
        </div>
        <div class="page-loader-spinner"></div>
        <div class="page-loader-text">Cargando historial de ventas…</div>
    </div>
    <div class="main-content">
        <div class="velo-tema p-2">
            <div class="container-fluid">
                <div class="d-flex justify-contentcenter align-items-center mb-4">
                    <h3 class="fw-bold card-title-text m-0">Historial de entregas</h3>
                    <div id="loader" class="spinner-border spinner-border-sm text-secondary d-none"></div>
                </div>

                <div class="card filter-card mb-4">
                    <div class="velo-tema p-4">

                        <!-- Header del card -->


                        <!-- Filtros -->
                        <div class="row g-2 align-items-end">
                            <!-- Buscador (toma un poco más de espacio en escritorio) -->
                            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                <label for="f_search"
                                    class="form-label small fw-semibold text-body-secondary text-uppercase mb-1"
                                    style="font-size: 0.7rem;">Buscador</label>
                                <div class="input-group input-group-sm shadow-sm rounded-3">
                                    <span class="input-group-text bg-body-tertiary border-end-0 rounded-start-3 px-2">
                                        <i class="bi bi-search text-body-secondary" style="font-size: 0.75rem;"></i>
                                    </span>
                                    <input type="text" id="f_search" class="form-control border-start-0 rounded-end-3"
                                        placeholder="Folio o cliente..." oninput="filtrarConDebounce()">
                                </div>
                            </div>

                            <!-- Vendedor (se reparte el ancho equitativamente) -->
                            <div class="col-6 col-sm-6 col-md-4 col-lg">
                                <label for="select-encargado"
                                    class="form-label small fw-semibold text-body-secondary text-uppercase mb-1"
                                    style="font-size: 0.7rem;">Vendedor</label>
                                <select class="form-select form-select-sm rounded-3 shadow-sm" id="select-encargado"
                                    name="usuario_id" onchange="getDespachos()">
                                    <option value="">Todos...</option>
                                </select>
                            </div>

                            <!-- Periodo (se reparte el ancho equitativamente) -->
                            <div class="col-6 col-sm-4 col-md-4 col-lg">
                                <label for="f_rango"
                                    class="form-label small fw-semibold text-body-secondary text-uppercase mb-1"
                                    style="font-size: 0.7rem;">Periodo</label>
                                <select id="f_rango" class="form-select form-select-sm rounded-3 shadow-sm"
                                    onchange="togglePerso()">
                                    <option value="hoy">Hoy</option>
                                    <option value="ayer">Ayer</option>
                                    <option value="semana" selected>Semana</option>
                                    <option value="mes">Mes</option>
                                    <option value="todos">Historial</option>
                                    <option value="personalizado">Rango...</option>
                                </select>
                            </div>

                            <!-- Rango de Fechas (se encoge al tamaño exacto de los 2 inputs de fecha) -->
                            <div class="col-12 col-md-6 col-lg-auto d-none" id="div_p">
                                <label class="form-label small fw-semibold text-body-secondary text-uppercase mb-1"
                                    style="font-size: 0.7rem;">Rango de Fechas</label>
                                <div class="input-group input-group-sm shadow-sm rounded-3">
                                    <input type="date" id="f_ini" class="form-control rounded-start-3"
                                        value="<?= date('Y-m-d') ?>" onchange="getDespachos()">
                                    <span class="input-group-text bg-body-tertiary border-start-0 border-end-0 px-2">
                                        <i class="bi bi-arrow-right text-body-secondary"
                                            style="font-size: 0.75rem;"></i>
                                    </span>
                                    <input type="date" id="f_fin" class="form-control rounded-end-3"
                                        value="<?= date('Y-m-d') ?>" onchange="getDespachos()">
                                </div>
                            </div>

                            <!-- Ubicación (se reparte el ancho equitativamente) -->
                            <div class="col-6 col-sm-4 col-md-6 col-lg">
                                <label for="f_almacen"
                                    class="form-label small fw-semibold text-body-secondary text-uppercase mb-1"
                                    style="font-size: 0.7rem;">Ubicación</label>
                                <select id="f_almacen" class="form-select form-select-sm rounded-3 shadow-sm"
                                    onchange="getDespachos()">
                                    <?php if ($esadmin): ?>
                                        <option value="0">Todos</option>
                                    <?php endif; ?>
                                    <?php foreach ($almacenes as $a): ?>
                                        <option value="<?= $a['id'] ?>" <?= ($a['id'] == $_SESSION['almacen_id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($a['nombre'], ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Botón Limpiar (ocupa solo el ancho necesario sin desperdiciar columna) -->
                            <div class="col-6 col-sm-4 col-md-6 col-lg-auto d-grid">
                                <button type="button"
                                    class="btn btn-sm btn-outline-secondary rounded-3 shadow-sm text-nowrap px-3"
                                    onclick="limpiarFiltros()" title="Limpiar filtros">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Limpiar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="scroll-table shadow-sm">
                    <div class="table-responsive" style="max-height: 60vh; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0" id="tablaVentas">
                            <thead class="sticky-top" style="top: 0; z-index: 10;">
                                <tr>
                                    <th class="ps-3">Fecha</th>
                                    <th>Venta</th>
                                    <th>Reparto</th>
                                    <th>Cliente</th>
                                    <th>Almacén</th>
                                    <th>Encargado</th>
                                    <th>Vehículo</th>
                                    <th>Venta material</th>
                                    <th>Costo</th>
                                    <th>Ganancia</th>
                                    <th class="text-end pe-3">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Filas generadas por getDespachos() -->
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php require_once __DIR__ . '/ventasHistorialModales/imprimirDetalleVenta.php'; ?>
    <?php require_once __DIR__ . '/ventasHistorialModales/registarAbono.php'; ?>
    <?php require_once __DIR__ . '/ventasHistorialModales/evidenciasEntregaModel.php'; ?>
    <?php require_once __DIR__ . '/ventasHistorialModales/editarVentaModal.php'; ?>
    <?php require_once __DIR__ . '/ventasHistorialModales/facturaModal.php'; ?>
    <?php require_once __DIR__ . '/ventasHistorialModales/verDetalleModal.php'; ?>
    <?php require_once __DIR__ . '/ventasHistorialModales/modalGananciaVenta.php'; ?>
    <?php require_once __DIR__ . '/ventasHistorialModales/modalImprimirReporteGanancia.php'; ?>
    <?php require_once __DIR__ . '/ventasHistorialModales/modalSolicitudCancelacion.php'; ?>
    <?php require_once __DIR__ . '/entregasComponets/modalEntregaVentas.php'; ?>

    <script>
        (function () {
            'use strict';

            /* =========================================================
               Globales compartidos con los modales.
               Se asignan a window (no let/const) para que no choquen
               con declaraciones iguales en los archivos de modales.
               ========================================================= */
            window.URL_CONTROLLER = window.URL_CONTROLLER ?? '/myvet/app/controllers/despachosHistorialController.php';
            window.ventaActual = window.ventaActual ?? null;

            const API = window.URL_CONTROLLER;
            const API_RECURSOS = '/myvet/app/controllers/entregasController.php?ajax=get_recursos_sucursal&almacen_id=0';
            const COLSPAN = 11;
            const TIMEOUT_MS = 30000;
            const DEBOUNCE_MS = 400;

            /* ---------- Helpers ---------- */
            const ESC_MAP = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };
            const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ESC_MAP[c]);

            const fmtMoneda = n => '$' + n.toLocaleString('es-MX', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            const pad2 = n => String(n).padStart(2, '0');

            function fmtFecha(valor) {
                if (!valor) return '-';
                const f = new Date(String(valor).replace(/\s/, 'T'));
                if (isNaN(f.getTime())) return '-';
                return `${pad2(f.getDate())}/${pad2(f.getMonth() + 1)}/${f.getFullYear()} ${pad2(f.getHours())}:${pad2(f.getMinutes())}`;
            }

            const hoyISO = () => new Date().toISOString().slice(0, 10);

            const $tbody = () => $('#tablaVentas tbody');

            const filaMensaje = (html, clases) =>
                `<tr><td colspan="${COLSPAN}" class="text-center py-4 ${clases}">${html}</td></tr>`;

            // Botón-icono compacto. Los datos van en data-*; el click se maneja por delegación
            const iconBtn = (icon, variant, accion, title, d) =>
                `<button type="button"
                    class="btn btn-sm btn-${variant} btn-tabla border-0 rounded-2 p-1 d-inline-flex align-items-center justify-content-center"
                    data-accion="${accion}"
                    data-entrega="${esc(d.entrega)}"
                    data-venta="${esc(d.venta)}"
                    data-folio="${esc(d.folio)}"
                    title="${esc(title)}" aria-label="${esc(title)}">
                    <i class="bi ${icon}"></i>
                </button>`;

            /* =========================================================
               Acciones de la tabla (delegación de eventos)
               Usan typeof para no fallar si una función no existe.
               ========================================================= */
            function noDisponible(nombre) {
                console.warn(`La función "${nombre}" no está definida en esta página.`);
                if (window.Swal) Swal.fire('Aviso', 'Esta acción no está disponible.', 'info');
            }

            const ACCIONES = {
                despacho: (d) => {
                    if (typeof imprimirGananciaDespacho === 'function') return imprimirGananciaDespacho(d.entrega, d.folio);
                    if (typeof inprimirGananciaDespacho === 'function') return inprimirGananciaDespacho(d.entrega, d.folio);
                    noDisponible('imprimirGananciaDespacho');
                },
                venta: (d) => {
                    if (typeof imprimirVenta === 'function') return imprimirVenta(d.venta, d.folio);
                    noDisponible('imprimirVenta');
                },
                evidencias: (d) => {
                    if (typeof abrirModalEvidencias === 'function') return abrirModalEvidencias(Number(d.entrega));
                    noDisponible('abrirModalEvidencias');
                },
                cancelar: (d) => {
                    if (typeof cancelarEntrega === 'function') return cancelarEntrega(d.entrega);
                    noDisponible('cancelarEntrega');
                }
            };

            function initAccionesTabla() {
                document.querySelector('#tablaVentas tbody').addEventListener('click', e => {
                    const btn = e.target.closest('button[data-accion]');
                    if (!btn) return;
                    const fn = ACCIONES[btn.dataset.accion];
                    if (fn) fn({
                        entrega: btn.dataset.entrega,
                        venta: btn.dataset.venta,
                        folio: btn.dataset.folio
                    });
                });
            }

            /* =========================================================
               Carga de vendedores / choferes
               ========================================================= */
            async function cargarUsuariosSelect() {
                const select = document.getElementById('select-encargado');
                if (!select) return;

                try {
                    const respuesta = await fetch(API_RECURSOS);
                    if (!respuesta.ok) throw new Error(`HTTP ${respuesta.status}`);
                    const resultado = await respuesta.json();

                    if (!resultado.success) throw new Error(resultado.message || 'Error del servidor');

                    const choferes = Array.isArray(resultado.choferes) ? resultado.choferes : [];

                    // Limpiar opciones previas (excepto el placeholder)
                    select.querySelectorAll('option:not([value=""])').forEach(o => o.remove());

                    if (!choferes.length) {
                        select.innerHTML = '<option value="">Sin choferes disponibles</option>';
                        return;
                    }

                    const frag = document.createDocumentFragment();
                    choferes.forEach(u => {
                        const op = document.createElement('option');
                        op.value = u.id;
                        op.textContent = u.nombre;
                        frag.appendChild(op);
                    });
                    select.appendChild(frag);

                } catch (error) {
                    select.innerHTML = '<option value="">Error al cargar la lista</option>';
                    console.error('Error al ejecutar cargarUsuariosSelect:', error);
                }
            }

            /* =========================================================
               Listado de despachos
               ========================================================= */
            let controladorActual = null;   // AbortController de la petición en curso
            let reqId = 0;                  // identifica la última llamada
            let primeraCarga = true;        // el loader de pantalla completa solo en la primera

            async function getDespachos() {
                // Cancelar la petición anterior (si sigue en curso)
                if (controladorActual) controladorActual.abort();
                const ctrl = new AbortController();
                controladorActual = ctrl;
                const miReq = ++reqId;

                if (primeraCarga) $('#pageLoader').removeClass('oculto');
                $('#loader').removeClass('d-none');

                const timeout = setTimeout(() => ctrl.abort('timeout'), TIMEOUT_MS);

                try {
                    const params = new URLSearchParams({
                        action: 'listarGananciaDespacho',
                        f_search: $('#f_search').val() ?? '',
                        f_rango: $('#f_rango').val() ?? '',
                        f_inicio: $('#f_ini').val() ?? '',
                        f_fin: $('#f_fin').val() ?? '',
                        f_almacen: $('#f_almacen').val() ?? '',
                        f_encargado: $('#select-encargado').val() ?? ''
                    });

                    let res;
                    try {
                        res = await fetch(`${API}?${params}`, { signal: ctrl.signal });
                    } catch (err) {
                        if (err.name === 'AbortError') {
                            // Cancelada por una llamada más nueva: salir en silencio
                            if (miReq !== reqId) return;
                            throw new Error('El servidor tardó demasiado en responder');
                        }
                        throw err;
                    }
                    if (!res.ok) throw new Error(`HTTP ${res.status}`);

                    // Leer como texto para diagnosticar si no viene JSON
                    const texto = await res.text();
                    let rawData;
                    try {
                        rawData = JSON.parse(texto);
                    } catch {
                        console.error('❌ Respuesta no JSON:', texto);
                        throw new Error('Respuesta inválida del servidor');
                    }

                    if (miReq !== reqId) return;   // llegó una respuesta vieja

                    if (rawData && rawData.error) {
                        throw new Error(rawData.message || 'Error en el servidor');
                    }

                    const data = Array.isArray(rawData)
                        ? rawData
                        : (Array.isArray(rawData?.data) ? rawData.data : []);

                    if (!data.length) {
                        $tbody().html(filaMensaje(
                            `<i class="bi bi-inbox fs-3 d-block mb-1 opacity-50"></i>
                             No se encontraron despachos con esos filtros.`,
                            'text-body-secondary'
                        ));
                        return;
                    }

                    let totalVendido = 0;
                    let totalGanancia = 0;
                    let totalCosto = 0;
                    console.log(data);

                    const filas = data.map(v => {
                        const entregaId = v.entrega_id ?? v.id;
                        const ventaId = v.venta_id_id ?? v.id;
                        const activa = !v.estado_general || v.estado_general === 'activa';

                        const costo = parseFloat(v.costo_mercancia_vendida) || 0;
                        const ventaPactada = parseFloat(v.venta_pactada_total ?? v.total) || 0;
                        const ganancia = (v.ganancia_entrega !== undefined && v.ganancia_entrega !== null)
                            ? (parseFloat(v.ganancia_entrega) || 0)
                            : (ventaPactada - costo);

                        const total = v.estado_general !== 'cancelada' ? ventaPactada : 0;

                        if (activa) {
                            totalVendido += total;
                            totalGanancia += ganancia;
                            totalCosto += costo;
                        }

                        const d = { entrega: v.entrega_id ?? '', venta: ventaId ?? '', folio: v.folio ?? '' };

                        const acciones = activa ? `
                            ${iconBtn('bi-truck', 'outline-primary', 'despacho', 'Ver Despacho', d)}
                            ${iconBtn('bi-graph-up-arrow', 'outline-success', 'venta', `Ver Ganancia Venta #${ventaId}`, d)}
                            ${iconBtn('bi-images', 'outline-info', 'evidencias', 'Evidencias', d)}
                            ${iconBtn('bi-x-circle', 'outline-danger', 'cancelar', 'Cancelar Entrega', d)}
                        ` : '';

                        const idFallback = '#' + String(entregaId ?? '').padStart(5, '0');

                        return `<tr>
                            <td class="ps-3 small">${fmtFecha(v.fecha)}</td>
                            <td class="fw-bold">${esc(v.venta_id ?? idFallback)}</td>
                            <td class="fw-bold">${esc(v.folio_entrega ?? idFallback)}</td>
                            <td><div class="small fw-bold">${esc(v.cliente)}</div></td>
                            <td><span class="badge bg-light text-dark border fw-normal">${esc(v.almacen_origen)}</span></td>
                            <td><div class="small fw-bold">${esc(v.encargado)}</div></td>
                            <td><div class="small fw-bold">${esc(v.vehiculo_nombre)} [${esc(v.placas)}]</div></td>
                            <td class="fw-bold card-title-text">${fmtMoneda(total)}</td>
                            <td class="fw-bold card-title-text">${fmtMoneda(costo)}</td>
                            <td class="fw-bold ${ganancia >= 0 ? 'text-success' : 'text-danger'}">${fmtMoneda(ganancia)}</td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex align-items-center gap-1 bg-white rounded-3 shadow-sm border p-1"
                                     role="group" aria-label="Acciones de venta">
                                    ${acciones}
                                </div>
                            </td>
                        </tr>`;
                    });

                    // 11 columnas: fecha, venta, entrega, cliente, almacén, encargado, vehículo, total, costo, ganancia, acciones
                    const totalesFila = `<tr class="table-light fw-bold border-top border-dark">
                        <td class="ps-3 small"></td>
                        <td class="fw-bold">TOTALES</td>
                        <td></td><td></td><td></td><td></td><td></td>
                        <td class="card-title-text">Total: ${fmtMoneda(totalVendido)}</td>
                        <td class="text-warning">Costo: ${fmtMoneda(totalCosto)}</td>
                        <td class="text-success">Ganancia: ${fmtMoneda(totalGanancia)}</td>
                        <td></td>
                    </tr>`;

                    $tbody().html(filas.join('') + totalesFila);

                } catch (e) {
                    console.error('Error al cargar despachos/ventas:', e);
                    if (miReq === reqId) {
                        $tbody().html(filaMensaje(
                            `<i class="bi bi-exclamation-triangle fs-3 d-block mb-1"></i>
                             No se pudieron cargar los datos: ${esc(e.message)}`,
                            'text-danger'
                        ));
                    }
                } finally {
                    clearTimeout(timeout);
                    // Solo la última llamada limpia loaders
                    if (miReq === reqId) {
                        controladorActual = null;
                        $('#loader').addClass('d-none');
                        if (primeraCarga) {
                            primeraCarga = false;
                            setTimeout(() => $('#pageLoader').addClass('oculto'), 300);
                        }
                    }
                }
            }

            /* =========================================================
               Filtros
               ========================================================= */
            let timerDebounce = null;

            function filtrarConDebounce() {
                clearTimeout(timerDebounce);
                timerDebounce = setTimeout(getDespachos, DEBOUNCE_MS);
            }

            function togglePerso() {
                $('#div_p').toggleClass('d-none', $('#f_rango').val() !== 'personalizado');
                getDespachos();
            }

            let almacenInicial = '';

            // Solo se define si no existe ya en algún modal
            const limpiarFiltrosLocal = function () {
                $('#f_search').val('');
                $('#select-encargado').val('');
                $('#f_rango').val('semana');
                $('#f_ini, #f_fin').val(hoyISO());
                $('#f_almacen').val(almacenInicial);
                $('#div_p').addClass('d-none');
                getDespachos();
            };

            /* =========================================================
               Modo edición de entrega (usado por los modales)
               ========================================================= */
            function alternarModo(e) {
                $('.col-input').toggleClass('d-none', !e);
                $('#btnHabilitar').toggle(!e && window.ventaActual?.info?.estado_entrega !== 'entregado');
                $('#controlesGuardar').toggleClass('d-none', !e);
            }

            /* =========================================================
               Input de entrega: limita al rango y calcula cantidad base
               ========================================================= */
            document.addEventListener('input', e => {
                const el = e.target;
                if (!el.classList.contains('input-entrega1')) return;

                const contenedor = el.parentElement;
                const inputEntrega = contenedor.querySelector('.input-entrega');

                if (el.value === '') {
                    if (inputEntrega) inputEntrega.value = '';
                    return;
                }

                const max = parseFloat(el.max) || 0;
                const min = parseFloat(el.min) || 0;
                const factor = parseFloat(el.dataset.factor) || 1;

                let value = parseFloat(el.value);
                if (isNaN(value)) return;

                value = Math.min(Math.max(value, min), max);
                el.value = value;

                if (inputEntrega) inputEntrega.value = (value * factor).toFixed(2);
            });

            /* =========================================================
               Exponer lo que usan los onclick/onchange del HTML
               ========================================================= */
            window.getDespachos = getDespachos;
            window.filtrarConDebounce = filtrarConDebounce;
            window.togglePerso = togglePerso;
            window.alternarModo = alternarModo;
            if (typeof window.limpiarFiltros !== 'function') window.limpiarFiltros = limpiarFiltrosLocal;

            /* =========================================================
               Inicialización
               ========================================================= */
            $(function () {
                almacenInicial = $('#f_almacen').val();

                // Modales: se crean aquí y con protección si el elemento no existe
                const elDetalle = document.getElementById('modalDetalle');
                if (elDetalle && !window.modalObj) window.modalObj = new bootstrap.Modal(elDetalle);

                const elCancelar = document.getElementById('modalCancelarVenta');
                if (elCancelar && !window.modalCancelarVenta) window.modalCancelarVenta = new bootstrap.Modal(elCancelar);

                // Convertir a mayúsculas lo que se escribe en texto/textarea
                document.querySelectorAll('input[type="text"], textarea').forEach(el => {
                    el.addEventListener('input', function () {
                        const pos = this.selectionStart;
                        this.value = this.value.toUpperCase();
                        if (pos !== null && this.setSelectionRange) {
                            try { this.setSelectionRange(pos, pos); } catch { /* tipos sin selección */ }
                        }
                    });
                });

                initAccionesTabla();
                cargarUsuariosSelect();
                getDespachos();

                console.log('Sistema de historial listo.');
            });

        })();
    </script>
</body>

</html>