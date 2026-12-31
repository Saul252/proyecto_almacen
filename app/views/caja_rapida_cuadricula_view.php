<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8" name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ventas | Sistema</title>
    <link rel="icon" type="image/png"
        href="/myvet/<?= htmlspecialchars($_SESSION['logo'] ?? 'public/assets/logo.png') ?>">

    <link rel="shortcut icon" href="/myvet/<?= htmlspecialchars($_SESSION['ico'] ?? 'public/assets/logo.ico') ?>"
        type="image/x-icon">

    <?php

    require_once __DIR__ . '/layout/icono.php' ?>
    <?php if (function_exists('cargarEstilos')) {
        cargarEstilos();
    } ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />

    <style>
        /* Variables de color para Modo Claro (por defecto) */
        :root {

            --card-bg: #ffffff;
            --card-shadow: rgba(15, 23, 42, 0.08);
            --header-gradient: linear-gradient(135deg, #09b009 0%, #0f2a13 100%);
            --filter-box-bg: #f8fafc;
            --filter-box-border: #e2e8f0;
            --form-label-color: #64748b;
            --table-header-bg: #0f172a;
            --table-header-text: #94a3b8;
            --tooltip-bg: #212529;
            --tooltip-text: #ffffff;
        }

        /* Sobrescritura de variables para Modo Oscuro */
        [data-bs-theme="dark"] {

            --card-bg: #1e293b;
            --card-shadow: rgba(0, 0, 0, 0.35);
            --header-gradient: linear-gradient(135deg, #059669 0%, #022c22 100%);
            --filter-box-bg: #0f172a;
            --filter-box-border: #334155;
            --form-label-color: #94a3b8;
            --table-header-bg: #020617;
            --table-header-text: #cbd5e1;
            --tooltip-bg: #020617;
            --tooltip-text: #f8fafc;
        }

        body {
            background-color: var(--bg-main);
            transition: background-color 0.3s ease;
        }



        .main-card {

            border-radius: 20px;

            box-shadow: 0 10px 30px var(--card-shadow);
            overflow: hidden;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .page-header-gradient {
            background: var(--header-gradient);
            color: #ffffff;
            padding: .5rem .5rem;
        }

        .card-filter-box {
            background-color: var(--filter-box-bg);
            border: 1px solid var(--filter-box-border);
            border-radius: 18px;
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        .form-label-custom {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            color: var(--form-label-color);
            text-transform: uppercase;
        }

        .btn-action-primary {
            background-color: #4f46e5;
            border-color: #4f46e5;
            color: #ffffff;
            transition: all 0.2s ease;
        }

        .btn-action-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
            color: #ffffff;
        }

        .table-custom-header {
            background-color: var(--table-header-bg) !important;
            color: var(--table-header-text) !important;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }

        .table-custom-header th {
            background-color: transparent !important;
            color: var(--table-header-text) !important;
            border-bottom: none !important;
            padding-top: 12px;
            padding-bottom: 12px;
        }

        .total-badge-card {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: #ffffff;
            border-radius: 16px;
            padding: 0 28px;
            box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.4);
        }

        .entregado-tooltip {
            position: relative;
            display: inline-flex;
            align-items: center;
            cursor: help;
        }

        .fixed-top {
            z-index: 1050;
        }

        .tooltip-custom {
            position: absolute;
            bottom: 130%;
            left: 50%;
            transform: translateX(-50%);
            min-width: 240px;
            max-width: 300px;
            padding: .6rem .8rem;
            background: var(--tooltip-bg);
            color: var(--tooltip-text);
            border-radius: .6rem;
            font-size: .82rem;
            line-height: 1.3;
            text-align: center;
            opacity: 0;
            visibility: hidden;
            transition: .2s ease;
            z-index: 9999;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .25);
        }

        .tooltip-custom::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border-width: 6px;
            border-style: solid;
            border-color: var(--tooltip-bg) transparent transparent transparent;
        }

        .entregado-tooltip:hover .tooltip-custom {
            opacity: 1;
            visibility: visible;
        }

        /* ==========================================================================
   ESTILOS BASE & VARIABLES DE TEMA
   ========================================================================== */
        :root {
            /* MODO CLARO (EFECTO CRISTAL / GLASSMORPHISM) */
            --pos-bg-main: #f0f4f9;
            --pos-card-bg: rgba(255, 255, 255, 0.65);
            --pos-card-border: rgba(255, 255, 255, 0.8);
            --pos-glass-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.08);
            --pos-backdrop-blur: blur(16px);
            --pos-text-main: #1e293b;
            --pos-text-muted: #64748b;
            --pos-input-bg: rgba(255, 255, 255, 0.75);
            --pos-input-border: rgba(203, 213, 225, 0.6);
            --pos-table-header-bg: rgba(241, 245, 249, 0.8);
            --pos-accent: #3b82f6;
            --pos-success: #10b981;
            --pos-header-gradient: linear-gradient(135deg, #2563eb, #1d4ed8);
        }

        [data-bs-theme="dark"],
        .dark-mode,
        body.dark {
            /* MODO OSCURO (EFECTO HUMO NEBULAR / SMOKE) */
            --pos-bg-main: #0b0f19;
            --pos-card-bg: rgba(18, 24, 38, 0.7);
            --pos-card-border: rgba(255, 255, 255, 0.08);
            --pos-glass-shadow: 0 10px 30px rgba(0, 0, 0, 0.5), 0 0 40px rgba(15, 23, 42, 0.6);
            --pos-backdrop-blur: blur(20px);
            --pos-text-main: #f1f5f9;
            --pos-text-muted: #94a3b8;
            --pos-input-bg: rgba(30, 41, 59, 0.6);
            --pos-input-border: rgba(255, 255, 255, 0.12);
            --pos-table-header-bg: rgba(30, 41, 59, 0.5);
            --pos-accent: #60a5fa;
            --pos-success: #34d399;
            --pos-header-gradient: linear-gradient(135deg, #1e1b4b, #311b92);
        }

        /* ==========================================================================
   ESTRUCTURA GENERAL & EFECTOS BÁSICOS
   ========================================================================== */
        .main-content {

            color: var(--pos-text-main);
            padding: .5rem;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        /* Encabezado */
        .page-header-gradient {
            background: var(--pos-header-gradient) !important;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        /* Tarjetas Transparentes con Cristal/Humo */
        .card-filter-box,
        .main-content .card {
            background: var(--pos-card-bg) !important;
            backdrop-filter: var(--pos-backdrop-blur) !important;
            -webkit-backdrop-filter: var(--pos-backdrop-blur) !important;
            border: 1px solid var(--pos-card-border) !important;
            box-shadow: var(--pos-glass-shadow) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        /* Efecto Humo Animado en Modo Oscuro */
        [data-bs-theme="dark"] .card-filter-box,
        [data-bs-theme="dark"] .main-content .card {
            position: relative;
            overflow: hidden;
        }

        [data-bs-theme="dark"] .card-filter-box::before,
        [data-bs-theme="dark"] .main-content .card::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.03) 0%, transparent 60%);
            animation: humoMovimiento 18s ease-in-out infinite alternate;
            pointer-events: none;
        }

        @keyframes humoMovimiento {
            0% {
                transform: translate(0, 0) scale(1);
            }

            50% {
                transform: translate(-5%, 5%) scale(1.1);
            }

            100% {
                transform: translate(5%, -5%) scale(1);
            }
        }

        /* ==========================================================================
   ELEMENTOS DE FORMULARIO & INPUTS
   ========================================================================== */
        .main-content .form-control,
        .main-content {
            background-color: var(--pos-input-bg) !important;
            border: 1px solid var(--pos-input-border) !important;
            color: var(--pos-text-main) !important;
            backdrop-filter: blur(8px);
            transition: all 0.2s ease;
        }

        .main-content .form-control:focus,
        .main-content {
            border-color: var(--pos-accent) !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2) !important;
        }

        .main-content .text-body-secondary,
        .main-content .text-secondary {
            color: var(--pos-text-muted) !important;
        }

        /* Select2 Integración */


        /* ==========================================================================
   TABLA DE PRODUCTOS
   ========================================================================== */
        .main-content table {
            color: var(--pos-text-main) !important;
        }

        .main-content table thead tr {
            background-color: var(--pos-table-header-bg) !important;
            border-bottom: 2px solid var(--pos-input-border);
        }

        .main-content table tbody tr {
            border-bottom: 1px solid var(--pos-input-border);
            transition: background-color 0.15s ease;
        }

        .main-content table tbody tr:hover {
            background-color: rgba(59, 130, 246, 0.05) !important;
        }

        /* ==========================================================================
   WIDGETS Y CONTENEDORES ESPECIALES
   ========================================================================== */
        /* Contenedor de Cambio al cliente */
        #contenedor_cambio {
            background: rgba(16, 185, 129, 0.12) !important;
            border: 1px dashed var(--pos-success) !important;
            backdrop-filter: blur(10px);
        }

        /* Total Venta Estilizado */
        #costoTotalCompraEditar {
            font-size: 2.75rem;
            letter-spacing: -1px;
            background: linear-gradient(135deg, #10b981, #059669);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }

        [data-bs-theme="dark"] #costoTotalCompraEditar {
            background: linear-gradient(135deg, #34d399, #10b981);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>

    <!-- ============================================================
         NUEVO: Layout full-height para que la tabla crezca
         ============================================================ -->
    <style>
        html,
        body {
            min-height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .main-content {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            min-height: 0 !important;
        }

        .main-card {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        #formEditarSolicitud {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        #formEditarSolicitud>.page-header-gradient {
            flex: 0 0 auto;
        }

        /* El div anónimo que envuelve la row principal */
        #formEditarSolicitud>div:not(.page-header-gradient) {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        #formEditarSolicitud>div:not(.page-header-gradient)>.row {
            flex: 1 1 auto;
            min-height: 0;
        }

        /* Columna izquierda: filtro (auto) + tabla (flex) + pagos (auto) */
        #formEditarSolicitud .row>.col-lg-9 {
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        #formEditarSolicitud .row>.col-lg-9>.card-filter-box {
            flex: 0 0 auto;
        }

        /* Card de la tabla: crece y permite scroll interno */
        #formEditarSolicitud .row>.col-lg-9>.card.shadow-sm.rounded-4.overflow-hidden {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        /* El table-responsive quita el max-height de 340px y crece */
        #formEditarSolicitud .row>.col-lg-9>.card.shadow-sm.rounded-4.overflow-hidden>.table-responsive {
            flex: 1 1 auto !important;
            max-height: none !important;
            overflow: auto;
        }

        /* La fila de pagos/observaciones se queda con su alto natural */
        #formEditarSolicitud .row>.col-lg-9>.row {
            flex: 0 0 auto;
        }

        /* Sidebar derecho */
        #formEditarSolicitud .row>.col-lg-3 {
            min-height: 0;
        }
    </style>
</head>

<body>

    <?php renderizarLayout($paginaActual); ?>

    <div class="main-content ">
        <div class="main-card velo-tema ">
            <form id="formEditarSolicitud">
                <input type="hidden" id="editar_venta_id" name="cotizacion_id" value="">

                <!-- Encabezado de la Página -->
                <div class="page-header-gradient d-flex justify-content-between align-items-center m-1 ">
                    <h4 class="fw-bold mb-1 text-white d-flex align-items-center">
                        <i class="bi bi-cart-check-fill me-2 fs-3"></i> Caja Rapida
                    </h4>
                    <div class="d-flex flex-wrap justify-content-end align-items-center ">
                        <div class="d-flex ">
                            <button type="button" class="btn btn-primary" onclick="abrirModalLeerVale()">
                                <i class="bi bi-upc-scan"></i> ver
                            </button>

                            <button type="button" class="btn btn-danger" onclick="verProductosEnOferta()">
                                <i class="bi bi-tags me-1"></i> Ofertas
                            </button>

                        </div>

                    </div>

                </div>

                <div>
                    <div class="row g-3">

                        <!-- IZQUIERDA: PRODUCTOS -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card-filter-box p-3 shadow-sm h-100">
                                <div class="d-flex gap-2 mb-3">
                                    <input type="search" id="buscarGrid" class="form-control rounded-pill"
                                        placeholder="Buscar SKU o nombre (F2)" autocomplete="off">
                                    <button type="button" class="btn btn-primary rounded-circle flex-shrink-0"
                                        onclick="abrirModalProducto()" title="Agregar nuevo producto">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>
                                <div id="gridProductos"></div>
                                <div class="d-none">
                                    <select id="buscadorProductosEditar">
                                        <option value=""></option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- DERECHA: DATOS, CARRITO Y TOTAL -->
                        <div class="col-xl-8 col-lg-7 d-flex flex-column gap-3">

                            <div class="card shadow-sm rounded-4 p-3">
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold mb-1">Almacén de Cargo</label>
                                        <select name="almacen_id_editar" id="almacen_id_editar" class="form-select"
                                            required>
                                            <?php foreach ($almacenes as $a): ?>
                                                <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nombre']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold mb-1">Cliente</label>
                                        <div class="input-group flex-nowrap">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <select name="cliente_id_editar" id="cliente_id_editar"
                                                    class="form-select select2-pagina" required>
                                                    <option value="">Seleccionar cliente...</option>
                                                    <?php foreach ($clientes as $p): ?>
                                                        <option value="<?= $p['id'] ?>">
                                                            <?= htmlspecialchars($p['nombre_comercial']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <button class="btn btn-primary" type="button"
                                                onclick="abrirModalNuevoCliente()" title="Nuevo Cliente">
                                                <i class="bi bi-person-plus-fill"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold mb-1">Vendedor</label>
                                        <select name="select-vendedor1" id="select-vendedor1"
                                            class="form-select select2-pagina" required>
                                            <option value="">Seleccionar vendedor...</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- CARRITO -->
                            <div class="card shadow-sm rounded-4 overflow-hidden flex-grow-1 d-flex flex-column">
                                <div class="px-3 py-2 fw-bold border-bottom">
                                    <i class="bi bi-cart3 text-success me-2"></i>Carrito
                                </div>
                                <div class="table-responsive flex-grow-1" style="min-height:280px; max-height:45vh;">
                                    <table class="table table-hover table-striped align-middle mb-0"
                                        id="tablaDetalleEditar">
                                        <thead class="border-bottom">
                                            <tr class="text-secondary small fw-bold text-uppercase">
                                                <th class="ps-4">Producto</th>
                                                <th>Existencias</th>
                                                <th>Cantidad</th>
                                                <th>Presentación</th>
                                                <th>Tipo Precio</th>
                                                <th>Precio Unit.</th>
                                                <th>Total</th>
                                                <th class="text-center">Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                    <div id="emptyStateEditar" class="text-center py-5">
                                        <i class="bi bi-cart-x fs-1 text-secondary opacity-50"></i>
                                        <h6 class="fw-bold mb-1">El carrito está vacío</h6>
                                        <p class="text-body-secondary small mb-0">Da clic en un producto para agregarlo
                                        </p>
                                    </div>
                                </div>
                                <div
                                    class="px-3 py-2 border-top bg-body-tertiary d-flex justify-content-end align-items-baseline gap-2">
                                    <button type="button" class="btn btn-outline-secondary" onclick="location.reload()"
                                        title="Reiniciar">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </button>
                                    <span class="small text-uppercase fw-semibold text-dark">Total:</span>
                                    <span id="costoTotalCompraEditar" class="fs-4 fw-bold text-dark">$0.00</span>
                                    <input type="hidden" id="totalCotizacionEditar" name="totalCotizacionEditar"
                                        value="0">
                                </div>
                            </div>

                            <!-- PAGO Y TOTAL -->
                            <div class="card shadow-sm rounded-4 p-3">
                                <div class="row g-2">
                                    <div class="col-sm-4">
                                        <label class="form-label small fw-semibold mb-1">Monto Pagado</label>
                                        <div class="input-group">
                                            <span
                                                class="input-group-text bg-success-subtle text-success fw-bold">$</span>
                                            <input type="number" id="monto_pagar"
                                                class="form-control fw-bold fs-5 text-success" placeholder="0.0"
                                                step="0.01" min="0" oninput="calcularCambio()" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="form-label small fw-semibold mb-1">Método de Pago</label>
                                        <select id="metodo_pago" class="form-select fw-semibold"
                                            onchange="verificarMetodoPago(this.value)">
                                            <option value="Efectivo">💵 Efectivo</option>
                                            <option value="Transferencia">🏦 Transferencia</option>
                                            <option value="Tarjeta">💳 Tarjeta</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-4 d-flex  justify-content-center align-items-center">
                                        <div> <button type="submit" id="botonEnviar"
                                                class="btn btn-success btn-lg rounded-pill px-4 fw-bold">
                                                <i class="bi bi-check2-circle me-1"></i> Finalizar Venta (F10)
                                            </button></div>
                                    </div>
                                </div>

                                <div id="contenedor_cambio" class="rounded-4 text-center p-2 mt-2">
                                    <span class="text-success small fw-bold text-uppercase">Cambio para el
                                        cliente</span>
                                    <span class="fw-bold text-success ms-2" id="texto_cambio">$0.00</span>
                                </div>

                                <div id="contenedorReferencia" class="mt-2" style="display:none;">
                                    <label class="form-label small fw-semibold mb-1">Referencia de Transacción</label>
                                    <input type="text" id="inputReferencia" class="form-control"
                                        placeholder="Ej. N° de Rastreo / Voucher">
                                </div>
                                <div id="pago_aviso" class="small fw-semibold"></div>

                                <textarea id="obsVenta" class="form-control mt-2" rows="1"
                                    placeholder="Notas / Observaciones"></textarea>



                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>


        <div style="display:none;" class="col-12 mt-3">
            <div class="card shadow-sm" style="border-radius: 1.5rem;">
                <div class="card-body p-4">
                    <h6 class="text-uppercase fw-bold mb-4 text-secondary"
                        style="font-size: 0.7rem; letter-spacing: 1px;">
                        <i class="bi bi-truck me-2 text-primary"></i>Datos de Despacho
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="p-3 rounded-4">
                                <label class="form-label small fw-bold text-body-secondary mb-1"
                                    style="font-size: 0.6rem;">DESPACHADOR RESPONSABLE</label>
                                <select name="chofer_id" id="patio_chofer_id"
                                    class="form-select bg-transparent shadow-none fw-bold p-0">
                                    <option value="">Seleccione encargado...</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-4">
                                <label class="form-label small fw-bold text-body-secondary mb-1"
                                    style="font-size: 0.6rem;">AYUDANTES (MULTIPLE)</label>
                                <select name="tripulantes[]" id="patio_tripulantes"
                                    class="form-select bg-transparent shadow-none fw-bold p-0" multiple
                                    style="min-height: 24px;">
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-4">
                                <label class="form-label small fw-bold text-body-secondary mb-1"
                                    style="font-size: 0.6rem;">OBSERVACIONES DE ENTREGA</label>
                                <textarea name="observaciones"
                                    class="form-control bg-transparent shadow-none p-0 fw-medium" rows="1"
                                    placeholder="Ej. Revisado por cliente..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php require_once __DIR__ . '/egresosComponets/agregarPoductoModal.php'; ?>
    <?php require_once __DIR__ . '/clientes/clientesModal.php'; ?>
    <script>window.ID_USUARIO = "<?= $_SESSION['usuario_id'] ?? '' ?>";</script>
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php require_once __DIR__ . '/ventasModales/modalIframe.php'; ?>
    <?php require_once __DIR__ . '/ventasModales/valeModal.php'; ?>
    <?php require_once __DIR__ . '/ventasModales/leerValesModal.php'; ?>
    <?php require_once __DIR__ . '/ventasModales/promosModal.php'; ?>
    <script>
        const URL_ACCESO = '/myvet/app/controllers/accesoController.php';
        const URL_CAJA = '/myvet/app/controllers/cajaRapidaCuadriculaController.php';
        const URL_EGRESOS = '/myvet/app/controllers/egresosController.php';
        const RUTA_IMAGENES = '/myvet/'; // carpeta base de imagen_producto

        let total_inicial = 0;
        let recalculandoFilaEditar = false;
        let productos = [];

        const $almacen = () => $('#almacen_id_editar');
        const $cliente = () => $('#cliente_id_editar');
        const $tabla = () => $('#tablaDetalleEditar tbody');
        const getAlmacenId = () => $almacen().val();
        const err = (...a) => console.error(...a);

        const formatMoney = (n) => Number(n || 0).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
        const esc1 = (t) => $('<div>').text(t ?? '').html().replace(/"/g, '&quot;');

        /* ================= ESTILOS DEL GRID ================= */

        /* ================= INICIO ================= */
        $(async function init() {
            $('#select-vendedor1').select2({ theme: 'bootstrap-5' });
            $('.select2-pagina').not('#buscadorProductosEditar, #select-vendedor1').each(function () {
                $(this).select2({ theme: 'bootstrap-5' });
            });

            $almacen().on('change', function () {
                if (!this.value) return;
                $('#buscarGrid').val('');
                vaciarTablaEditar();
                recargarProductosEditar();
                cargarVendedores3();
                cargarClientes();
                cargarPersonalDespacho();
            });

            $('#buscarGrid')
                .on('input', renderizarCuadricula)
                .on('keydown', function (e) {
                    if (e.key !== 'Enter') return;
                    e.preventDefault(); // que no finalice la venta
                    const texto = this.value.toLowerCase().trim();
                    if (!texto) return;
                    // SKU exacto primero (lector de códigos); si no, primera coincidencia
                    const pr = productos.find(p => String(p.sku).toLowerCase() === texto) || filtrarProductos()[0];
                    if (!pr) return;
                    this.value = '';
                    renderizarCuadricula();
                    agregarProducto(pr);
                });

            $tabla().on('input', '.cantidad-editar', function () {
                actualizarEquivalencia(this);
                calcularTotalSolEditar(this);
            });
            $tabla().on('input', '.precio-unitario-editar', function () {
                calcularTotalSolEditar(this);
            });
            $tabla().on('input', '.precio-total-editar', function () {
                calcularTotalSolEditar(null);
            });
            $tabla().on('change', '.unidad-select-editar', function () {
                actualizarEquivalencia(this);
                calcularPrecioSugeridoEditar(this);
            });
            $tabla().on('change', '.tipoPrecio-select-editar', function () {
                calcularPrecioSugeridoEditar(this);
            });
            $tabla().on('keydown', 'input', function (e) {
                if (e.key !== 'Enter') return;
                e.preventDefault();
                enfocarBuscadorProducto();
            });
            $tabla().on('click', '[data-accion="quitar"]', function () {
                quitarFilaEditar($(this).data('id'));
            });

            $('#formEditarSolicitud').on('submit', guardarVenta);
            $('#btnSaldoFavor').on('click', aplicarSaldoFavor);
            calcularTotalSolEditar(null);
            cargarPersonalDespacho();

            await Promise.allSettled([
                cargarVendedores3(),
                getAlmacenId() ? recargarProductosEditar() : Promise.resolve(),
                cargarClientes()
            ]);
            enfocarBuscadorProducto();
        });

        function enfocarBuscadorProducto() {
            $('#buscarGrid').trigger('focus').trigger('select');
        }

        /* ================= PRODUCTOS Y GRID ================= */
        async function recargarProductosEditar() {
            const almacenId = getAlmacenId();
            if (!almacenId) return;

            productos = [];
            $('#gridProductos').text('Cargando productos...');

            try {
                const r = await fetch(`${URL_ACCESO}?action=obtenerProductosAlmacen&id=${encodeURIComponent(almacenId)}`);
                if (!r.ok) throw new Error(`HTTP ${r.status}`);
                const data = await r.json();
                if (!data.success) throw new Error(data.message);
                if (almacenId !== getAlmacenId()) return; // cambió el almacén mientras cargaba

                productos = data.data || [];
                renderizarCuadricula();
            } catch (e) {
                err('[recargarProductosEditar]', e);
                $('#gridProductos').text('Error al cargar los productos');
            }
        }

        function filtrarProductos() {
            const texto = ($('#buscarGrid').val() || '').toLowerCase().trim();
            return productos.filter(p => `${p.sku} ${p.nombre}`.toLowerCase().includes(texto));
        }
        $('head').append(`<style>
    #gridProductos { display:grid; grid-template-columns:repeat(auto-fill, minmax(145px, 1fr));
        grid-auto-rows:max-content; gap:12px; height:calc(100vh - 230px); min-height:320px;
        overflow-y:auto; padding:4px; }
    .prod-item { position:relative; display:flex; flex-direction:column; align-items:center; gap:6px; padding:8px;
        border:1px solid var(--bs-border-color); border-radius:14px; background:var(--bs-body-bg);
        color:var(--bs-body-color); box-shadow:0 2px 6px rgba(0,0,0,.06); transition:.15s; overflow:visible; }
    .prod-item:hover, .prod-item:focus-visible { transform:translateY(-3px); border-color:var(--bs-primary, #0d6efd);
        box-shadow:0 8px 18px rgba(var(--bs-primary-rgb, 13, 110, 253), .25); z-index:20; }

    .prod-img-wrap { position:relative; width:100%; }
    .prod-img { width:100%; height:115px; border-radius:10px; display:flex; align-items:center;
        justify-content:center; font-size:46px; color:var(--bs-primary, #0d6efd); background:var(--bs-tertiary-bg, rgba(0,0,0,.03));
        transition:transform .22s cubic-bezier(.22,1,.36,1), box-shadow .22s ease; transform-origin:center center; }
    img.prod-img { object-fit:cover; padding:4px; }
    .prod-item:hover .prod-img, .prod-item:focus-visible .prod-img {
        transform:scale(1.35); box-shadow:0 14px 28px rgba(0,0,0,.28); background:var(--bs-body-bg); }

    /* Descripción como texto debajo de la imagen al hacer hover */
    .prod-desc-hover {
        display:none;
        position:absolute;
        left:0;
        right:0;
        top:calc(100% + 6px);
        padding:6px 8px;
        border-radius:8px;
        background:var(--bs-body-bg);
        border:1px solid var(--bs-primary, #0d6efd);
        color:var(--bs-body-color);
        font-size:11px;
        line-height:1.25;
        text-align:center;
        box-shadow:0 10px 22px rgba(0,0,0,.22);
        z-index:30;
        pointer-events:none;
        max-height:76px;
        overflow:hidden;
        display:-webkit-box;
        -webkit-line-clamp:3;
        -webkit-box-orient:vertical;
        opacity:0;
        visibility:hidden;
        transition:opacity .15s ease, visibility .15s ease;
    }
    .prod-item:hover .prod-desc-hover,
    .prod-item:focus-visible .prod-desc-hover {
        opacity:1;
        visibility:visible;
    }
    .prod-desc-hover:empty { display:none; }

    .prod-nombre { font-size:12px; font-weight:600; line-height:1.2; min-height:29px; text-align:center;
        overflow:hidden; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; }
    .prod-precio { font-size:13px; font-weight:800; color:var(--bs-primary, #0d6efd); }
    .prod-stock { font-size:10px; color:var(--bs-secondary-color); }
    #tablaDetalleEditar { min-width:850px; }
</style>`);

        function renderizarCuadricula() {
            const icono = '<span class="prod-img"><i class="bi bi-box-seam"></i></span>';
            const $grid = $('#gridProductos').empty();

            filtrarProductos().forEach(pr => {
                const factor = Number(pr.factor_conversion) || 1;
                const stock = +((Number(pr.stock) || 0) / factor).toFixed(2);
                const desc = (pr.descripcion || '').trim();

                const $item = $(`
            <button type="button" class="prod-item" title="${esc1(pr.sku)} - ${esc1(pr.nombre)}">
                <div class="prod-img-wrap">
                    ${icono}
                    <span class="prod-desc-hover">${esc1(desc)}</span>
                </div>
                <span class="prod-nombre">${esc1(pr.nombre)}</span>
                <span class="prod-precio">${formatMoney((Number(pr.precio_minorista) || 0) * factor)}</span>
                <span class="prod-stock">Stock: ${stock} ${esc1(pr.unidad_reporte)}</span>
            </button>`);

                const ruta = pr.imagen_producto;
                if (ruta) {
                    const $img = $('<img class="prod-img" alt="" loading="lazy">')
                        .on('error', function () { $(this).replaceWith(icono); })
                        .attr('src', /^(https?:|\/)/.test(ruta) ? ruta : RUTA_IMAGENES + ruta);
                    $item.find('.prod-img').replaceWith($img);
                }

                $item.on('click', () => agregarProducto(pr));
                $grid.append($item);
            });

            if (!$grid.children().length) $grid.text('No se encontraron productos');
        }
        /* ================= CARRITO ================= */
        function agregarProducto(pr) {
            const id = pr.producto_id;
            const $existe = $(`#filaEditar-${id}`);

            if ($existe.length) {
                Swal.fire('Aviso', 'El producto ya está en la lista', 'info');
                return;
            }

            $('#emptyStateEditar').addClass('d-none');

            const opcionesUnidad = (pr.medidas_adicionales || []).map(m =>
                `<option value="${m.id}" data-equivalencia="${m.equivalencia}" data-medida-id="${m.id}">${esc1(m.nombre)}</option>`
            ).join('');

            const preMin = parseFloat(pr.precio_minorista) || 0;
            const preMat = parseFloat(pr.precio_mayorista) || 0;
            const preDis = parseFloat(pr.precio_distribuidor) || 0;
            const factor = parseFloat(pr.factor_conversion) || 1;
            const stock = parseFloat(pr.stock) || 0;
            const ur = esc1(pr.unidad_reporte);

            $tabla().append(`
        <tr id="filaEditar-${id}">
            <td><b>${esc1(pr.nombre)}</b><br><small class="text-body-secondary">${esc1(pr.sku)}</small></td>
            <td class="ps-4">
                <input type="hidden" class="cantidad-exis" value="${stock}">
                <span>${+(stock / factor).toFixed(2)}</span> <b>${ur}</b>
            </td>
            <td>
                <input type="number" class="form-control cantidad-editar" step="0.01" value="1" min="0.01" required>
                <input type="hidden" class="equivalencia" value="1">
            </td>
            <td><select class="form-select unidad-select-editar">${opcionesUnidad}</select></td>
            <td>
                <select class="form-select tipoPrecio-select-editar">
                    <option value="minorista" data-precio="${preMin}">Min $${(preMin * factor).toFixed(2)} x ${ur}</option>
                    <option value="mayorista" data-precio="${preMat}">May $${(preMat * factor).toFixed(2)} x ${ur}</option>
                    <option value="distribuidor" data-precio="${preDis}">Dis $${(preDis * factor).toFixed(2)} x ${ur}</option>
                </select>
            </td>
            <td><input type="number" lang="en-US" class="form-control precio-unitario-editar"
                    step="0.01" min="0.01" placeholder="0.00" required></td>
            <td style="min-width:140px;"><input type="number" lang="en-US"
                    class="form-control precio-total-editar fw-bold text-success"
                    step="0.01" min="0" placeholder="0.00"></td>
            <td class="text-center">
                <button type="button" class="btn btn-link text-danger p-0" data-accion="quitar" data-id="${id}">
                    <i class="bi bi-trash fs-5"></i>
                </button>
            </td>
        </tr>`);

            const $fila = $(`#filaEditar-${id}`);
            actualizarEquivalencia($fila.find('.unidad-select-editar')[0]);
            calcularPrecioSugeridoEditar($fila.find('.tipoPrecio-select-editar')[0]);
            $fila.find('.cantidad-editar').trigger('focus').trigger('select');
        }

        function calcularTotalSolEditar(input) {
            if (recalculandoFilaEditar) return;
            recalculandoFilaEditar = true;

            try {
                const fila = input ? input.closest('tr') : null;
                if (fila) {
                    const cant = parseFloat(fila.querySelector('.cantidad-editar')?.value) || 0;
                    const precio = parseFloat(fila.querySelector('.precio-unitario-editar')?.value) || 0;
                    fila.querySelector('.precio-total-editar').value = (cant * precio).toFixed(2);
                }

                let total = 0;
                $tabla().find('.precio-total-editar').each(function () {
                    total += parseFloat(this.value) || 0;
                });
                $('#costoTotalCompraEditar').text(formatMoney(total));
                $('#totalCotizacionEditar').val(total.toFixed(2));
                calcularCambio();
            } finally {
                recalculandoFilaEditar = false;
            }
        }

        function actualizarEquivalencia(input) {
            const fila = $(input).closest('tr');
            const unidad = fila.find('.unidad-select-editar').val();
            if (!unidad || unidad === '0') return;

            let eq = parseFloat(fila.find('.unidad-select-editar option:selected').data('equivalencia'));
            if (isNaN(eq) || eq <= 0) return;

            eq = 1 / eq;
            if (eq >= 1 && Math.abs(eq - Math.round(eq)) <= 0.00001) eq = Math.round(eq);

            fila.find('.equivalencia').val(eq);
            validarExistencias(fila, eq);
            calcularTotalSolEditar(input);
        }

        function validarExistencias(fila, equivalencia) {
            const cantidad = parseFloat(fila.find('.cantidad-editar').val()) || 0;
            const existencias = parseFloat(fila.find('.cantidad-exis').val()) || 0;
            if (cantidad * equivalencia <= existencias) return;

            const maximo = existencias / equivalencia;
            fila.find('.cantidad-editar').val(maximo.toFixed(4));
            Swal.fire('Existencias insuficientes', `Solo hay ${maximo.toFixed(4)} unidades disponibles.`, 'warning');
        }

        function calcularPrecioSugeridoEditar(select) {
            const fila = select.closest('tr');
            const inputPrecio = fila.querySelector('.precio-unitario-editar');
            const unidadSelect = fila.querySelector('.unidad-select-editar');
            const tipoSelect = fila.querySelector('.tipoPrecio-select-editar');
            const eq = Number(unidadSelect.options[unidadSelect.selectedIndex]?.dataset.equivalencia || 1);
            const base = Number(tipoSelect.options[tipoSelect.selectedIndex]?.dataset.precio || 0);

            inputPrecio.value = (eq > 0 ? base / eq : base).toFixed(2);
            calcularTotalSolEditar(inputPrecio);
        }

        function quitarFilaEditar(id) {
            $(`#filaEditar-${id}`).remove();
            if (!$tabla().children('tr').length) $('#emptyStateEditar').removeClass('d-none');
            calcularTotalSolEditar(null);
        }

        function vaciarTablaEditar() {
            $tabla().empty();
            $('#emptyStateEditar').removeClass('d-none');
            calcularTotalSolEditar(null);
        }

        /* ================= VENDEDORES Y CLIENTES ================= */
        async function cargarVendedores3(vendedor_id = null) {
            const $select = $('#select-vendedor1');
            if (!$select.length) return;
            $select.empty().append(new Option('Seleccionar vendedor...', ''));

            try {
                const r = await fetch(`${URL_ACCESO}?action=obtenerUsuarios&almacen_id=${encodeURIComponent(getAlmacenId())}`);
                if (!r.ok) throw new Error(`HTTP ${r.status}`);
                const data = await r.json();
                if (!data.success || !Array.isArray(data.data)) throw new Error(data.message);

                data.data.forEach(u => $select.append(new Option(u.nombre, u.id)));
                const elegido = vendedor_id || window.ID_USUARIO;
                if (elegido) $select.val(String(elegido));
            } catch (e) {
                err('[cargarVendedores3]', e);
                $select.empty().append(new Option('Error al cargar la lista', ''));
            }
            $select.trigger('change.select2');
        }

        async function cargarClientes() {
            const $select = $cliente();
            if (!$select.length) return;
            const almacenId = getAlmacenId();

            try {
                const r = await fetch(`${URL_ACCESO}?action=obtenerClientes&almacen_id=${encodeURIComponent(almacenId)}`);
                if (!r.ok) throw new Error(`HTTP ${r.status}`);
                const data = await r.json();
                if (!data.success || !Array.isArray(data.data)) throw new Error(data.message || 'Respuesta inválida');

                const filtrados = data.data.filter(c => {
                    const nombre = String(c.nombre_comercial || '').toLowerCase();
                    const esPublico = nombre.includes('publico en general') || nombre.includes('público en general');
                    return esPublico ? String(c.almacen_id) === String(almacenId) : true;
                });

                $select.empty().append(new Option('-- Seleccione un cliente --', ''));
                filtrados.forEach(c => {
                    const opt = new Option(String(c.nombre_comercial || '').toUpperCase(), c.id);
                    opt.dataset.extra = `${c.razon_social || ''} ${c.contacto || ''}`.trim();
                    $select.append(opt);
                });

                if ($select.hasClass('select2-hidden-accessible')) $select.select2('destroy');
                $select.select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    // Busca por nombre, razón social o contacto
                    matcher: (params, data) => {
                        const term = (params.term || '').toLowerCase().trim();
                        const texto = `${data.text} ${data.element?.dataset.extra || ''}`.toLowerCase();
                        return !term || texto.includes(term) ? data : null;
                    },
                    templateResult: (s) => {
                        const extra = s.element?.dataset.extra;
                        return extra ? $(`<div><b>${esc1(s.text)}</b><br><small>${esc1(extra.toUpperCase())}</small></div>`) : s.text;
                    }
                });

                $select.val(filtrados.length ? filtrados[0].id : null).trigger('change');
            } catch (e) {
                err('[cargarClientes]', e);
                $select.empty().append(new Option('Error al cargar clientes', '')).trigger('change.select2');
            }
        }

        /* ================= PAGO Y CAMBIO ================= */
        function calcularCambio() {
            const total = parseFloat($('#totalCotizacionEditar').val()) || 0;
            const $contenedor = $('#contenedor_cambio');
            const $texto = $('#texto_cambio');
            const $boton = $('#botonEnviar');

            if ($('#metodo_pago').val() !== 'Efectivo') {
                $contenedor.addClass('d-none');
                $('#monto_pagar').val(total);
                $boton.removeClass('d-none');
                return;
            }

            const efectivo = parseFloat($('#monto_pagar').val()) || 0;
            const cambio = efectivo - total;
            const falta = efectivo <= 0 || cambio < 0;

            $contenedor.removeClass('d-none');
            $texto.toggleClass('text-danger', falta).toggleClass('text-success', !falta);
            $texto.text(efectivo <= 0 ? 'Ingrese el monto a pagar'
                : cambio < 0 ? `Faltan: $${Math.abs(cambio).toFixed(2)}`
                    : `Cambio: $${cambio.toFixed(2)}`);
            $boton.toggleClass('d-none', falta);
        }

        function verificarMetodoPago(metodo) {
            const conReferencia = metodo === 'Tarjeta' || metodo === 'Transferencia';
            $('#contenedorReferencia').toggle(conReferencia);
            $('#inputReferencia').prop('required', conReferencia);
            if (!conReferencia) $('#inputReferencia').val('');
            calcularCambio();
        }

        /* ================= PERSONAL DE DESPACHO ================= */
        async function cargarPersonalDespacho() {
            const $chofer = $('#patio_chofer_id');
            const $ayudantes = $('#patio_tripulantes');
            if (!$chofer.length) return;

            $chofer.empty().append(new Option('Cargando personal...', ''));
            $ayudantes.empty();

            try {
                const r = await fetch(`${URL_CAJA}?action=get_recursos_sucursal&almacen_id=${encodeURIComponent(getAlmacenId())}`);
                const res = await r.json();
                if (!res.success || !res.choferes) throw new Error(res.message || 'No se encontró personal');

                $chofer.empty();
                res.choferes.forEach(p => {
                    $chofer.append(new Option(p.nombre, p.id));
                    $ayudantes.append(new Option(p.nombre, p.id));
                });

                // El despachador no puede ser ayudante
                $chofer.off('change').on('change', function () {
                    const id = this.value;
                    $ayudantes.find('option').show().prop('disabled', false);
                    if (!id) return;
                    $ayudantes.find(`option[value="${id}"]`).hide().prop({ disabled: true, selected: false });
                }).trigger('change');
            } catch (e) {
                err('[cargarPersonalDespacho]', e);
                $chofer.empty().append(new Option('Error al cargar personal', ''));
            }
        }

        /* ================= GUARDAR VENTA ================= */
        async function guardarVenta(e) {
            e.preventDefault();

            if (!$tabla().children('tr').length) {
                Swal.fire('Error', 'Agregue al menos un producto a la venta', 'warning');
                return;
            }

            const $btn = $('#botonEnviar').prop('disabled', true);
            const totalVenta = parseFloat($('#totalCotizacionEditar').val()) || 0;
            const almacenId = getAlmacenId();
            const montoPagado = parseFloat($('#monto_pagar').val()) || 0;

            if (montoPagado < totalVenta) {
                Swal.fire('Monto insuficiente',
                    `El monto ($${montoPagado.toFixed(2)}) debe ser igual o mayor al total ($${totalVenta.toFixed(2)}).`, 'warning');
                $btn.prop('disabled', false);
                return;
            }

            const payload = {
                accion: 'guardar_venta',
                id_cliente: $cliente().val(),
                id_vendedor: $('#select-vendedor1').val(),
                monto_pagado: montoPagado,
                monto_usado_favor: 0,
                total_venta: totalVenta,
                almacen_id: almacenId,
                metodo_pago: $('#metodo_pago').val(),
                referencia: $('#inputReferencia').val(),
                observaciones: $('#obsVenta').val() || '',
                usar_saldo_favor: 0,
                chofer_id: parseInt($('#patio_chofer_id').val()) || 0,
                tripulantes: $('#patio_tripulantes').val() || [],
                observaciones_entrega: $('textarea[name="observaciones"]').val() || 'Entrega en Patio',
                carrito: []
            };

            $tabla().children('tr').each(function () {
                const $f = $(this);
                const unidadSel = $f.find('.unidad-select-editar option:selected');
                const cantT = (parseFloat($f.find('.cantidad-editar').val()) || 0) *
                    (parseFloat($f.find('.equivalencia').val()) || 1);

                const cantidadFinal = (cantT % 1 > 0) ? cantT.toFixed(2) : cantT;

                payload.carrito.push({
                    producto_id: this.id.replace('filaEditar-', ''),
                    almacen_id: almacenId,
                    cantidad: cantidadFinal,
                    entrega_hoy: cantidadFinal,
                    unidad_base: unidadSel.val(),
                    idunidadMedida: unidadSel.data('medida-id'),
                    unidadEquivalencia: unidadSel.data('equivalencia'),
                    tipo_precio: $f.find('.tipoPrecio-select-editar').val(),
                    precio_unitario: $f.find('.precio-unitario-editar').val(),
                    subtotal: $f.find('.precio-total-editar').val()
                });
            });

            Swal.fire({ title: 'Guardando venta...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

            try {
                const resp = await fetch(URL_CAJA, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const res = await resp.json();
                if (res.status !== 'success') throw new Error(res.message || 'Error desconocido');

                const lanzarEvaluacionVale = async () => {
                    if (typeof evaluarOfertasYAbrirCupon === 'function') await evaluarOfertasYAbrirCupon();
                };

                const entregaTotal = (res.total_entregado ?? 0) >= (res.total_pedido ?? 0);
                const cambio = montoPagado - totalVenta;
                const htmlCambio = cambio > 0
                    ? `<div class="alert bg-success-subtle text-success fw-bold py-2 mb-3">Cambio a entregar: $${cambio.toFixed(2)}</div>`
                    : '';

                const r = await Swal.fire({
                    title: entregaTotal ? '¡Venta Exitosa!' : 'Entrega Parcial Registrada',
                    html: `
                <div class="alert bg-body-secondary text-body small text-start py-2 mb-3 rounded-3">
                    ${res.message || 'Operación realizada correctamente.'}
                </div>
                ${htmlCambio}
                <p class="mb-2">Folio: <span class="badge bg-body-secondary text-body border">${res.folio || 'N/A'}</span></p>
                <p class="text-body-secondary small mb-0">¿Deseas imprimir el comprobante?</p>`,
                    icon: entregaTotal ? 'success' : 'warning',
                    showDenyButton: true,
                    showCancelButton: true,
                    confirmButtonText: '<i class="bi bi-receipt"></i> Con Precios',
                    denyButtonText: '<i class="bi bi-receipt"></i> Ticket Formal',
                    cancelButtonText: 'Cerrar',
                    confirmButtonColor: '#34c759',
                    denyButtonColor: '#5856d6',
                    customClass: { popup: 'rounded-4 shadow-lg bg-body text-body' }
                });

                if (r.isConfirmed) {
                    VisorCP.abrir(`/myvet/app/backend/ventas/ticket_venta.php?id=${res.id_venta}`, 'Ticket Térmico',
                        { tipo: 'ticket', alCerrar: lanzarEvaluacionVale });
                } else if (r.isDenied) {
                    VisorCP.abrir(`/myvet/app/backend/ventas/ticketFormal.php?id=${res.id_venta}`, 'Remisión',
                        { tipo: 'normal', alCerrar: lanzarEvaluacionVale });
                } else {
                    await lanzarEvaluacionVale();
                }
            } catch (error) {
                err('[guardar_venta]', error);
                Swal.fire('Error', error.message || 'Fallo de conexión con el servidor', 'error');
                $btn.prop('disabled', false);
            }
        }

        /* ================= SALDOS ================= */
        function mostrarModalSaldo() {
            const total = parseFloat($('#totalCotizacionEditar').val()) || 0;
            $('#txtTotalOriginal').text(total_inicial.toFixed(2));
            $('#txtNuevoTotal').text(total.toFixed(2));
            $('#txtDiferencia').text((total_inicial - total).toFixed(2));

            const modal = document.getElementById('modalSaldoFavor');
            if (modal) new bootstrap.Modal(modal).show();
        }

        async function aplicarSaldoFavor() {
            const modal = document.getElementById('modalSaldoFavor');
            if (modal) bootstrap.Modal.getInstance(modal)?.hide();

            try {
                const fd = new FormData();
                fd.append('venta_id', $('#editar_venta_id').val());
                fd.append('cliente_id', $cliente().val());
                fd.append('diferencia', total_inicial - (parseFloat($('#totalCotizacionEditar').val()) || 0));

                const r = await fetch('/myvet/app/controllers/editarVentaController.php?action=guardarComoABono',
                    { method: 'POST', body: fd });
                const res = await r.json();
                if (!res.success && res.status !== 'success') throw new Error(res.message);

                await Swal.fire('Saldo aplicado', res.message || 'El saldo a favor fue registrado correctamente.', 'success');
                location.reload();
            } catch (e) {
                Swal.fire('Error', e.message, 'error');
            }
        }

        /* ================= GASTO / SALIDA DE DINERO ================= */
        async function guardarComoGastoSalidadeDinero() {
            try {
                const rFolio = await fetch(`${URL_EGRESOS}?action=getSiguienteFolioGasto`);
                const dFolio = await rFolio.json();
                if (!dFolio.success) throw new Error('No se pudo obtener el folio.');

                const fd = new FormData();
                fd.append('folio', dFolio.folio);
                fd.append('monto', total_inicial - (parseFloat($('#totalCotizacionEditar').val()) || 0));
                fd.append('fecha', new Date().toISOString().split('T')[0]);
                fd.append('observaciones', `SALIDA DE DINERO POR EDICIÓN DE VENTA ${$('#editar_venta_id').val()}`);
                fd.append('venta_id', $('#editar_venta_id').val());

                const r = await fetch(`${URL_EGRESOS}?action=guardarSalidaDinero`, { method: 'POST', body: fd });
                const d = await r.json();
                if (!d.success && d.status !== 'success') throw new Error(d.message || 'Error al procesar el egreso');

                await Swal.fire('Éxito', 'Salida de dinero registrada correctamente.', 'success');
                location.reload();
            } catch (e) {
                Swal.fire('Error', e.message, 'error');
            }
        }

        /* ================= ATAJOS: F2 buscar, F10 finalizar ================= */
        document.addEventListener('keydown', function (e) {
            if (e.key !== 'F2' && e.key !== 'F10') return;
            e.preventDefault();
            if (e.repeat || Swal.isVisible() || document.querySelector('.modal.show')) return;

            if (e.key === 'F2') enfocarBuscadorProducto();
            else if ($('#botonEnviar').hasClass('d-none')) $('#monto_pagar').trigger('focus'); // falta dinero
            else document.getElementById('botonEnviar').click();
        }, true);
        // Barra arrastrable entre el grid de productos y el carrito
        (function () {
            const izquierda = document.getElementById('buscarGrid')?.closest('[class*="col-xl-"]');
            if (!izquierda) return;

            const fila = izquierda.parentElement;
            const derecha = izquierda.nextElementSibling;
            const divisor = document.createElement('div');
            divisor.id = 'divisorPaneles';
            divisor.title = 'Arrastra para cambiar el ancho (doble clic para restaurar)';
            izquierda.after(divisor);

            fila.classList.add('fila-ajustable');
            izquierda.classList.add('panel-izq');
            derecha.classList.add('panel-der');

            const estilo = document.createElement('style');
            estilo.textContent = `
        #divisorPaneles { display: none; }
        @media (min-width: 992px) {
            .fila-ajustable { flex-wrap: nowrap !important; }
            .fila-ajustable > .panel-izq { flex: 0 0 var(--ancho-izq, 33%) !important;
                max-width: var(--ancho-izq, 33%) !important; }
            .fila-ajustable > .panel-der { flex: 1 1 0 !important; width: auto !important;
                min-width: 0; }
            .fila-ajustable > #divisorPaneles { display: block; flex: 0 0 8px; width: 8px;
                padding: 0; align-self: stretch; border-radius: 8px; cursor: col-resize;
                background: var(--bs-border-color); touch-action: none; }
            #divisorPaneles:hover, #divisorPaneles.activo { background: #198754; }
        }`;
            document.head.appendChild(estilo);

            const CLAVE = 'anchoPanelProductos';
            const guardado = localStorage.getItem(CLAVE); // recuerda el último ancho
            if (guardado) fila.style.setProperty('--ancho-izq', guardado);

            divisor.addEventListener('pointerdown', (e) => {
                e.preventDefault();
                divisor.setPointerCapture(e.pointerId);
                divisor.classList.add('activo');
            });

            divisor.addEventListener('pointermove', (e) => {
                if (!divisor.hasPointerCapture(e.pointerId)) return;
                const caja = fila.getBoundingClientRect();
                // Límites: productos mínimo 250px, carrito mínimo 450px
                const px = Math.max(250, Math.min(e.clientX - caja.left, caja.width - 450));
                fila.style.setProperty('--ancho-izq', `${(px / caja.width * 100).toFixed(1)}%`);
            });

            divisor.addEventListener('lostpointercapture', () => {
                divisor.classList.remove('activo');
                localStorage.setItem(CLAVE, fila.style.getPropertyValue('--ancho-izq'));
            });

            divisor.addEventListener('dblclick', () => {
                fila.style.removeProperty('--ancho-izq');
                localStorage.removeItem(CLAVE);
            });
        })();
    </script>

</body>

</html>