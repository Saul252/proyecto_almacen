<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vales | Control de Inventario</title>
    <link rel="icon" type="image/png" href="/myvet/public/assets/logo.png">
    <link rel="shortcut icon" href="/myvet/public/assets/logo.ico" type="image/x-icon">

    <!-- CSS Frameworks & Iconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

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

        .badge-estado {
            border-radius: 20px;
            padding: 0.4em 0.85em;
            font-weight: 600;
            font-size: 0.75rem;
        }

        .badge-activo {
            background: rgba(52, 199, 89, 0.15);
            color: #1f8f3d;
        }

        .badge-usado {
            background: rgba(0, 113, 227, 0.12);
            color: #0062c4;
        }

        .badge-expirado,
        .badge-cancelado {
            background: rgba(255, 59, 48, 0.12);
            color: #d12b21;
        }


        /* Scroll vertical por CSS (no por DataTables) para que encabezado y filas queden alineados */
        .tabla-scroll {
            max-height: 65vh;
            overflow-y: auto;
            overflow-x: auto;
        }

        .tabla-scroll thead th {
            position: sticky;
            top: 0;
            z-index: 2;

            box-shadow: 0 1px 0 #e5e5ea;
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
        renderizarLayout('Vales'); ?>

    <div class="main-content  p-4">
        <!-- ENCABEZADO -->
        <div class="velo-tema m-4 p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white rounded-3 p-3 me-3 shadow-sm">
                        <i class="fas fa-ticket-alt fa-lg"></i>
                    </div>
                    <div>
                        <h2 class="header-title mb-0">Gestión de Vales</h2>
                        <p class="text-body-secondary mb-0">Consulta, edita y controla el uso de cada vale</p>
                    </div>
                </div>

                <button type="button" class="btn btn-apple-primary shadow-sm" id="btnAbrirModalCrear">
                    <i class="fas fa-plus me-2"></i> Nuevo Vale
                </button>

            </div>

            <!-- TARJETA LISTADO Y FILTROS -->
            <div class="card card-apple shadow-sm rounded-4">
                <div class="p-3 border-bottom rounded-top-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <h6 class="m-0 fw-bold me-auto">
                            <i class="fas fa-list me-2 text-primary"></i>Catálogo de Vales
                        </h6>
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3"
                            id="btnLimpiarFiltros">
                            <i class="fas fa-sync-alt me-1"></i> Limpiar filtros
                        </button>
                    </div>

                    <div class="row g-2 align-items-end pt-2">
                        <div class="col-md-3">
                            <label class="form-label text-xs fw-semibold text-secondary mb-1">Código</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text"><i class="fas fa-search text-muted"></i></span>
                                <input type="text" id="f_codigo" class="form-control form-control-sm"
                                    placeholder="Buscar código...">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-xs fw-semibold text-secondary mb-1">Estado</label>
                            <select id="f_estado" class="form-select form-select-sm">
                                <option value="">Todos</option>
                                <option value="activo">Activo</option>
                                <option value="usado">Usado</option>
                                <option value="expirado">Expirado</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-xs fw-semibold text-secondary mb-1">Desde</label>
                            <input type="date" id="f_fecha_inicio" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-xs fw-semibold text-secondary mb-1">Hasta</label>
                            <input type="date" id="f_fecha_fin" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-xs fw-semibold text-secondary mb-1">Almacen</label>
                            <select name="almacen_id" id="almacen_id" class="form-select shadow-sm rounded-3 py-2"
                                required onchange="cargarTablaVales()">
                                <?php foreach ($listaAlmacenes as $a): ?>
                                    <option value="<?= $a['id'] ?>">
                                        <?= htmlspecialchars($a['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- TABLA VALES -->
                <div class="table-responsive tabla-scroll p-0">
                    <table class="table table-hover align-middle mb-0" id="tablaVales"
                        style="font-size: 0.95rem; width: 100%;">
                        <thead>
                            <tr>
                                <th class="ps-4 py-3 text-uppercase small fw-bold text-body-secondary">ID</th>
                                <th class="py-3 text-uppercase small fw-bold text-body-secondary">Código</th>
                                <th class="py-3 text-uppercase small fw-bold text-body-secondary text-end">Monto</th>
                                <th class="py-3 text-uppercase small fw-bold text-body-secondary">Expira</th>
                                <th class="py-3 text-uppercase small fw-bold text-body-secondary">Estado</th>
                                <th class="py-3 text-uppercase small fw-bold text-body-secondary">Observaciones</th>
                                <th class="pe-4 py-3 text-uppercase small fw-bold text-body-secondary text-end">Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Carga dinámica vía AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL CREAR VALE                                                      -->
    <!-- ===================================================================== -->
    <div class="modal fade" id="modalCrearVale" tabindex="-1" aria-labelledby="modalCrearValeLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold" id="modalCrearValeLabel">
                        <i class="fas fa-plus-circle text-primary me-2"></i>Nuevo Vale
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <form id="formCrearVale">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <select name="almacen_id_crear" id="almacen_id_crear"
                                class="form-select shadow-sm rounded-3 py-2" required onchange="cargarTablaOfertas()">
                                <?php foreach ($listaAlmacenes as $a): ?>
                                    <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <label class="form-label small text-uppercase fw-bold text-body-secondary">Código</label>
                            <div class="input-group">
                                <input type="text" name="codigo_cupon" id="crear_codigo" class="form-control"
                                    placeholder="Escribe un código o genera uno" required>
                                <button type="button" class="btn btn-outline-secondary" id="btnGenerarCodigo"
                                    title="Generar código único">
                                    <i class="fas fa-magic"></i>
                                </button>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small text-uppercase fw-bold text-body-secondary">Monto</label>
                                <input type="number" step="0.01" min="0.01" name="monto" id="crear_monto"
                                    class="form-control" placeholder="0.00" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-uppercase fw-bold text-body-secondary">Fecha de
                                    expiración</label>
                                <input type="date" name="fecha_expiracion" id="crear_fecha" class="form-control">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-uppercase fw-bold text-body-secondary">Cliente ID
                                (opcional)</label>
                            <input type="number" min="1" name="cliente_id" id="crear_cliente" class="form-control"
                                placeholder="Dejar vacío si aplica a cualquiera">
                        </div>

                        <div class="mb-0">
                            <label
                                class="form-label small text-uppercase fw-bold text-body-secondary">Observaciones</label>
                            <textarea name="observaciones" id="crear_observaciones" class="form-control"
                                rows="2"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer border-0 pt-0 pb-4 px-4">
                        <button type="button" class="btn btn-light rounded-pill px-4"
                            data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-apple-primary rounded-pill px-4" id="btnGuardarVale">
                            <i class="fas fa-save me-1"></i> Guardar vale
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- MODAL VER / EDITAR VALE                                               -->
    <!-- ===================================================================== -->
    <div class="modal fade" id="modalEditarVale" tabindex="-1" aria-labelledby="modalEditarValeLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold" id="modalEditarValeLabel">
                        <i class="fas fa-edit text-primary me-2"></i>Editar Vale
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <form id="formEditarVale">
                    <select name="almacen_id_editar" id="almacen_id_editar" class="form-select shadow-sm rounded-3 py-2"
                        required onchange="cargarTablaOfertas()">
                        <?php foreach ($listaAlmacenes as $a): ?>
                            <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="hidden" name="id" id="editar_id">

                    <div class="modal-body p-4">
                        <div id="infoUso" class="alert alert-primary small py-2 d-none mb-3"></div>

                        <div class="mb-3">
                            <label class="form-label small text-uppercase fw-bold text-body-secondary">Código</label>
                            <input type="text" name="codigo_cupon" id="editar_codigo" class="form-control" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small text-uppercase fw-bold text-body-secondary">Monto</label>
                                <input type="number" step="0.01" min="0.01" name="monto" id="editar_monto"
                                    class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-uppercase fw-bold text-body-secondary">Fecha de
                                    expiración</label>
                                <input type="date" name="fecha_expiracion" id="editar_fecha" class="form-control">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-uppercase fw-bold text-body-secondary">Estado</label>
                            <select name="estado" id="editar_estado" class="form-select">
                                <option value="activo">Activo</option>
                                <option value="usado">Usado</option>
                                <option value="expirado">Expirado</option>
                            </select>
                        </div>

                        <div class="mb-0">
                            <label
                                class="form-label small text-uppercase fw-bold text-body-secondary">Observaciones</label>
                            <textarea name="observaciones" id="editar_observaciones" class="form-control"
                                rows="2"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer border-0 pt-0 pb-4 px-4">
                        <button type="button" class="btn btn-light rounded-pill px-4"
                            data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-apple-primary rounded-pill px-4" id="btnActualizarVale">
                            <i class="fas fa-check me-1"></i> Guardar cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- LIBRERÍAS JAVASCRIPT -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const baseUrlVales = '/myvet/app/controllers/valesController.php';

        let tablaVales;
        let modalCrearInstance;
        let modalEditarInstance;

        /* =====================================================================
           UTILIDADES
           ===================================================================== */

        function esc(t) {
            return $('<div>').text(t ?? '').html();
        }

        // Tolerante: acepta '2025-12-31' o '2025-12-31 00:00:00'
        function soloFecha(f) {
            return f ? String(f).substring(0, 10) : '';
        }

        function formatoFecha(f) {
            const s = soloFecha(f);
            if (!s || s === '0000-00-00') return '<span class="text-muted">Sin vencimiento</span>';
            const [y, m, d] = s.split('-');
            return `${d}/${m}/${y}`;
        }

        function badgeEstado(estado) {
            const e = String(estado || '').toLowerCase();
            const clase = ['activo', 'usado', 'expirado', 'cancelado'].includes(e) ? `badge-${e}` : 'badge-otro';
            const texto = e ? e.charAt(0).toUpperCase() + e.slice(1) : '—';
            return `<span class="badge-estado ${clase}">${esc(texto)}</span>`;
        }

        function moneda(v) {
            return '$' + (parseFloat(v) || 0).toFixed(2);
        }

        async function postVales(params) {
            const body = new URLSearchParams(params);
            const r = await fetch(baseUrlVales, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: body.toString()
            });
            return r.json();
        }

        /* =====================================================================
           TABLA
           ===================================================================== */

        async function cargarTablaVales() {
            const params = new URLSearchParams({
                action: 'listarVales',
                codigo: $('#f_codigo').val().trim(),
                almacen_id: $('#almacen_id').val().trim(),
                estado: $('#f_estado').val(),
                fecha_inicio: $('#f_fecha_inicio').val(),
                fecha_fin: $('#f_fecha_fin').val()
            });

            try {
                const r = await fetch(`${baseUrlVales}?${params.toString()}`);
                const res = await r.json();
                const filas = (res.status === 'success' && Array.isArray(res.data)) ? res.data : [];

                if (res.status !== 'success') {
                    Swal.fire('Error', res.message || 'No se pudieron cargar los vales', 'error');
                }

                tablaVales.clear();
                tablaVales.rows.add(filas);
                tablaVales.draw();
            } catch (err) {
                console.error(err);
                Swal.fire('Error', 'Error de conexión con el servidor', 'error');
            }
        }

        /* =====================================================================
           EDITAR / USAR / ELIMINAR
           ===================================================================== */

        async function abrirModalEditarVale(id) {
            try {
                const r = await fetch(`${baseUrlVales}?action=obtenerVale&id=${encodeURIComponent(id)}`);
                const res = await r.json();

                if (res.status !== 'success' || !res.data) {
                    return Swal.fire('Error', res.message || 'No se pudo cargar el vale', 'error');
                }

                const v = res.data;
                $('#editar_id').val(v.id);
                $('#almacen_id_editar').val(v.almacen_id);
                $('#editar_codigo').val(v.codigo_cupon);
                $('#editar_monto').val(v.monto);
                $('#editar_fecha').val(soloFecha(v.fecha_expiracion) === '0000-00-00' ? '' : soloFecha(v.fecha_expiracion));
                $('#editar_estado').val(String(v.estado || 'activo').toLowerCase());
                $('#editar_observaciones').val(v.observaciones || '');

                // Información de uso (solo si el modelo devuelve estos campos)
                const $info = $('#infoUso');
                const partes = [];
                if (v.usado_por) partes.push(`Usado por usuario #${esc(v.usado_por)}`);
                if (v.fecha_uso) partes.push(`el ${esc(v.fecha_uso)}`);
                if (v.cliente_id) partes.push(`Cliente asignado: #${esc(v.cliente_id)}`);
                if (partes.length) {
                    $info.html('<i class="fas fa-info-circle me-1"></i>' + partes.join(' · ')).removeClass('d-none');
                } else {
                    $info.addClass('d-none').empty();
                }

                modalEditarInstance.show();
            } catch (err) {
                console.error(err);
                Swal.fire('Error', 'Error de conexión al consultar el vale', 'error');
            }
        }

        async function marcarUsado(id, codigo) {
            const c = await Swal.fire({
                title: `¿Marcar ${codigo} como usado?`,
                text: 'El vale quedará registrado como usado por tu usuario.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0071e3',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, marcar',
                cancelButtonText: 'Cancelar'
            });
            if (!c.isConfirmed) return;

            try {
                const res = await postVales({ action: 'marcarValeUsado', id });
                if (res.status !== 'success') {
                    return Swal.fire('Error', res.message || 'No se pudo marcar el vale', 'error');
                }
                await Swal.fire('Listo', res.message || 'Vale marcado como usado.', 'success');
                cargarTablaVales();
            } catch (err) {
                console.error(err);
                Swal.fire('Error', 'Error de conexión con el servidor', 'error');
            }
        }

        async function eliminarVale(id, codigo) {
            const c = await Swal.fire({
                title: `¿Eliminar vale ${codigo}?`,
                text: 'Esta acción no se puede deshacer.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            });
            if (!c.isConfirmed) return;

            try {
                const res = await postVales({ action: 'eliminarVale', id });
                if (res.status !== 'success') {
                    return Swal.fire('Error', res.message || 'No se pudo eliminar', 'error');
                }
                await Swal.fire('Eliminado', res.message || 'Vale eliminado correctamente.', 'success');
                cargarTablaVales();
            } catch (err) {
                console.error(err);
                Swal.fire('Error', 'Error de conexión con el servidor', 'error');
            }
        }

        /* =====================================================================
           DOCUMENT READY
           ===================================================================== */

        $(document).ready(function () {
            modalCrearInstance = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalCrearVale'));
            modalEditarInstance = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditarVale'));

            tablaVales = $('#tablaVales').DataTable({
                language: {
                    url: "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
                },
                data: [],
                // Lista continua: sin paginación. El scroll vertical lo maneja el CSS (.tabla-scroll)
                paging: false,
                info: false,
                columns: [
                    {
                        data: "id",
                        className: "ps-4 font-monospace"
                    },
                    {
                        data: "codigo_cupon",
                        className: "fw-bold font-monospace",
                        render: function (data) {
                            return esc(data);
                        }
                    },
                    {
                        data: "monto",
                        className: "text-end fw-semibold text-success",
                        render: function (data) {
                            return moneda(data);
                        }
                    },
                    {
                        data: "fecha_expiracion",
                        render: function (data) {
                            return formatoFecha(data);
                        }
                    },
                    {
                        data: "estado",
                        render: function (data) {
                            return badgeEstado(data);
                        }
                    },
                    {
                        data: "observaciones",
                        render: function (data) {
                            const t = (data || '').trim();
                            if (!t) return '<span class="text-muted">—</span>';
                            return `<span title="${esc(t)}">${esc(t.length > 40 ? t.substring(0, 40) + '…' : t)}</span>`;
                        }
                    },
                    {
                        data: null,
                        className: "pe-4 text-end text-nowrap",
                        orderable: false,
                        render: function (data, type, row) {
                            const activo = String(row.estado || '').toLowerCase() === 'activo';
                            const cod = esc(row.codigo_cupon).replace(/'/g, "\\'");
                            return `
                                ${activo ? `
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill me-1"
                                    onclick="marcarUsado(${row.id}, '${cod}')" title="Marcar como usado">
                                    <i class="fas fa-check-circle"></i>
                                </button>` : ''}
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill me-1"
                                    onclick="abrirModalEditarVale(${row.id})" title="Ver / Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill"
                                    onclick="eliminarVale(${row.id}, '${cod}')" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            `;
                        }
                    }
                ],
                order: [[0, "desc"]],
                dom: 'rt'
            });

            cargarTablaVales();

            /* ---------------- Filtros ---------------- */
            let searchTimer;
            $('#f_codigo').on('keyup', function () {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(cargarTablaVales, 300);
            });
            $('#f_estado, #f_fecha_inicio, #f_fecha_fin').on('change', cargarTablaVales);

            $('#btnLimpiarFiltros').on('click', function () {
                $('#f_codigo, #f_fecha_inicio, #f_fecha_fin').val('');
                $('#f_estado').val('');
                cargarTablaVales();
            });

            /* ---------------- Abrir modal crear ---------------- */
            $('#btnAbrirModalCrear').on('click', function () {
                $('#formCrearVale')[0].reset();
                modalCrearInstance.show();
            });

            $('#btnGenerarCodigo').on('click', async function () {
                const $btn = $(this).prop('disabled', true);
                try {
                    const r = await fetch(`${baseUrlVales}?action=generarCodigo`);
                    const res = await r.json();
                    if (res.status === 'success') {
                        $('#crear_codigo').val(res.codigo);
                    } else {
                        Swal.fire('Error', res.message || 'No se pudo generar el código', 'error');
                    }
                } catch (err) {
                    console.error(err);
                    Swal.fire('Error', 'Error de conexión con el servidor', 'error');
                } finally {
                    $btn.prop('disabled', false);
                }
            });

            /* ---------------- SUBMIT CREAR ---------------- */
            $('#formCrearVale').on('submit', async function (e) {
                e.preventDefault();
                const btn = document.getElementById('btnGuardarVale');
                const htmlOriginal = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Guardando...';

                try {
                    const formData = new FormData(this);
                    formData.append('action', 'crearVale');
                    formData.append('estado', 'activo');

                    if (!formData.get('cliente_id')) formData.delete('cliente_id');

                    const r = await fetch(baseUrlVales, { method: 'POST', body: formData });
                    const res = await r.json();

                    if (res.status !== 'success') {
                        return Swal.fire('Error', res.message || 'No se pudo guardar el vale', 'error');
                    }

                    modalCrearInstance.hide();
                    await Swal.fire('Guardado', res.message || 'Vale registrado correctamente.', 'success');
                    cargarTablaVales();
                } catch (err) {
                    console.error(err);
                    Swal.fire('Error', 'Error de conexión con el servidor', 'error');
                } finally {
                    btn.disabled = false;
                    btn.innerHTML = htmlOriginal;
                }
            });

            /* ---------------- SUBMIT EDITAR ---------------- */
            $('#formEditarVale').on('submit', async function (e) {
                e.preventDefault();
                const btn = document.getElementById('btnActualizarVale');
                const htmlOriginal = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Guardando...';

                try {
                    const formData = new FormData(this);
                    formData.append('action', 'actualizarVale');

                    const r = await fetch(baseUrlVales, { method: 'POST', body: formData });
                    const res = await r.json();

                    if (res.status !== 'success') {
                        return Swal.fire('Error', res.message || 'No se pudo actualizar el vale', 'error');
                    }

                    modalEditarInstance.hide();
                    await Swal.fire('Actualizado', res.message || 'Vale actualizado correctamente.', 'success');
                    cargarTablaVales();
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