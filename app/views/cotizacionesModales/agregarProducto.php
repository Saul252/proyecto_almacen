<!-- =========================================================
MODAL NUEVO PRODUCTO + MEDIDAS ADICIONALES (todo en un solo archivo)

Incluye:
  1. #mpcModal              -> Nuevo producto
  2. #modalListaMedidas     -> Lista de medidas (se abre al guardar el producto)
  3. #modalEditarMedida     -> Editar medida
  4. #modalMedidaAdicional  -> Crear medida

Funciones globales expuestas:
  abrirModalProducto(), verListaMedidas(), recargarModalMedidas(),
  abrirEditarMedida(), eliminarMedida(), prepararNuevaMedida()
========================================================= -->

<style>
    /* ---------- Swal siempre arriba ---------- */
    .swal2-container,
    .miSwalZ {
        z-index: 20000 !important;
    }

    .tracking-wide {
        letter-spacing: .05em;
    }

    /* ---------- Scroll interno en todos los modales de este archivo ----------
       (el <form> entre .modal-content y .modal-body rompe el scroll de Bootstrap) */
    #mpcModal .modal-content,
    #modalListaMedidas .modal-content,
    #modalEditarMedida .modal-content,
    #modalMedidaAdicional .modal-content {
        max-height: calc(100vh - 2rem);
        overflow: hidden;
    }

    #mpcModal form,
    #modalEditarMedida form,
    #modalMedidaAdicional form {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }

    #mpcModal .modal-body,
    #modalListaMedidas .modal-body,
    #modalEditarMedida .modal-body,
    #modalMedidaAdicional .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
    }

    #mpcModal .modal-header,
    #mpcModal .modal-footer,
    #modalListaMedidas .modal-header,
    #modalListaMedidas .modal-footer,
    #modalEditarMedida .modal-header,
    #modalEditarMedida .modal-footer,
    #modalMedidaAdicional .modal-header,
    #modalMedidaAdicional .modal-footer {
        flex-shrink: 0;
    }

    /* ---------- Producto ---------- */
    #mpcModal .mpc-card {
        border: 1px solid var(--bs-border-color);
        border-radius: 1rem;
    }

    #mpcModal .mpc-title {
        font-size: .8rem;
        letter-spacing: .05em;
        text-transform: uppercase;
        font-weight: 700;
    }

    /* ---------- Crear medida ---------- */
    #modalMedidaAdicional .modal-content {
        border-radius: 1.25rem;
        background-color: var(--bs-modal-bg);
        box-shadow: 0 20px 40px rgba(0, 0, 0, .25);
    }

    #modalMedidaAdicional .modal-header {
        background: linear-gradient(135deg, var(--bs-primary) 0%, var(--bs-primary-text-emphasis, #0a58ca) 100%);
    }

    #modalMedidaAdicional .form-control {
        height: 48px;
        border-radius: .75rem;
        background-color: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        color: var(--bs-body-color);
    }

    #modalMedidaAdicional .form-control:focus {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 .25rem rgba(var(--bs-primary-rgb), .15);
    }

    #modalMedidaAdicional .formula-box {
        background-color: var(--bs-tertiary-bg);
        border: 1px dashed var(--bs-border-color-translucent);
        border-radius: 1rem;
        padding: 1.25rem;
    }

    #modalMedidaAdicional #equivalencia {
        background-color: var(--bs-warning-bg-subtle) !important;
        color: var(--bs-warning-text-emphasis) !important;
        border: 1px solid var(--bs-warning-border-subtle) !important;
        font-size: 1.15rem;
        font-weight: 700;
        text-align: center;
    }

    #modalMedidaAdicional .tipo-card {
        border: 1px solid var(--bs-border-color);
        border-radius: .875rem;
        padding: 1rem;
        cursor: pointer;
        transition: all .2s ease-in-out;
        background-color: var(--bs-body-bg);
        display: block;
    }

    #modalMedidaAdicional .tipo-card:hover {
        border-color: var(--bs-primary);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, .08);
    }

    #modalMedidaAdicional .tipo-card:has(input:checked) {
        border-color: var(--bs-primary) !important;
        background-color: var(--bs-primary-bg-subtle) !important;
    }

    #modalMedidaAdicional .tipo-card input[type="radio"] {
        width: 1.15em;
        height: 1.15em;
        cursor: pointer;
    }
</style>

<!-- =========================================================
1. MODAL NUEVO PRODUCTO
========================================================= -->
<div class="modal fade" id="mpcModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">

            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title"><i class="bi bi-plus-circle-fill me-2"></i> Nuevo Producto</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="mpcForm" autocomplete="off">
                <div class="modal-body p-4">

                    <input type="hidden" name="precio_adquisicion" value="0">

                    <div class="mpc-card p-3 mb-3">
                        <div class="mpc-title mb-3"><i class="bi bi-box-seam me-2"></i>Información</div>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label small text-body-secondary">Nombre del producto</label>
                                <input type="text" name="nombre" id="mpcNombre" class="form-control mpc-upper" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">SKU / Código</label>
                                <input type="text" name="sku" id="mpcSku" class="form-control mpc-upper" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small text-body-secondary">Categoría</label>
                                <div class="input-group">
                                    <select name="categoria_id" id="mpcCategoria" class="form-select" required>
                                        <option value="">Seleccionar categoría...</option>
                                    </select>
                                    <button type="button" class="btn btn-outline-secondary" id="mpcBtnToggleCat"
                                        title="Agregar categoría"><i class="bi bi-plus-lg"></i></button>
                                </div>
                                <div class="input-group mt-2 d-none" id="mpcCatRapida">
                                    <input type="text" id="mpcCatNombre" class="form-control mpc-upper"
                                        placeholder="Nombre de la nueva categoría">
                                    <button type="button" class="btn btn-success" id="mpcBtnGuardarCat">
                                        <i class="bi bi-save me-1"></i> Guardar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mpc-card p-3 mb-3">
                        <div class="mpc-title mb-3"><i class="bi bi-diagram-3 me-2"></i>Unidades y conversión</div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">Unidad mayor (venta)</label>
                                <select name="unidad_reporte" id="mpcUMayor" class="form-select" required>
                                    <option value="">Seleccione...</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">Unidad base (venta)</label>
                                <select name="unidad_medida" id="mpcUBase" class="form-select" required>
                                    <option value="">Seleccione...</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">Factor de conversión</label>
                                <input type="number" name="factor_conversion" id="mpcFactor" class="form-control"
                                    value="1" step="0.001" min="0.001">
                                <small id="mpcHelper" class="text-primary"></small>
                            </div>
                        </div>
                    </div>

                    <div class="mpc-card p-3 mb-3">
                        <div class="mpc-title mb-3"><i class="bi bi-receipt me-2"></i>Datos fiscales</div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">IVA (%)</label>
                                <input type="number" name="impuesto_iva" class="form-control" value="16">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">Clave SAT</label>
                                <input type="text" name="fiscal_clave_prod" class="form-control mpc-upper">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">Clave unidad</label>
                                <input type="text" name="fiscal_clave_unidad" class="form-control mpc-upper">
                            </div>
                        </div>
                    </div>

                    <div class="mpc-card p-3">
                        <div class="mpc-title mb-3"><i class="bi bi-cash-coin me-2"></i>Precios de venta</div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">Minorista</label>
                                <input type="number" step="0.01" min="0" name="precio_minorista" class="form-control"
                                    placeholder="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">Mayorista</label>
                                <input type="number" step="0.01" min="0" name="precio_mayorista" class="form-control"
                                    placeholder="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-body-secondary">Distribuidor</label>
                                <input type="number" step="0.01" min="0" name="precio_distribuidor" class="form-control"
                                    placeholder="0">
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" id="mpcBtnGuardar" class="btn btn-dark rounded-pill px-4">
                        <i class="bi bi-save me-2"></i> Guardar producto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =========================================================
2. MODAL LISTA DE MEDIDAS
========================================================= -->
<div class="modal fade" id="modalListaMedidas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">

            <div class="modal-header bg-primary bg-gradient text-white border-0 p-4 position-relative">
                <div class="pe-4">
                    <h5 class="modal-title fw-bold mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-rulers fs-4"></i> Medidas Disponibles
                    </h5>
                    <small id="subtituloListaMedidas" class="text-white-50 fw-medium">Cargando detalles...</small>
                </div>
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-4"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-0 bg-body">
                <div class="p-3 border-bottom bg-body-tertiary d-flex justify-content-between align-items-center">
                    <span class="text-body-secondary small fw-semibold text-uppercase tracking-wide">
                        Lista de Equivalencias
                    </span>
                    <button type="button" id="agregarMedida"
                        class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm d-flex align-items-center gap-2">
                        <i class="bi bi-plus-circle-fill"></i><span>Agregar Medida</span>
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-body-tertiary border-bottom">
                            <tr>
                                <th class="ps-4 text-body-secondary small text-uppercase">Nombre Medida</th>
                                <th class="text-body-secondary small text-uppercase">Equivalencia</th>
                                <th class="text-end pe-4 text-body-secondary small text-uppercase">Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tablaCuerpoMedidas"></tbody>
                    </table>
                </div>

                <div id="listaVacia" class="text-center py-5 d-none">
                    <i class="bi bi-inbox fs-1 text-body-tertiary d-block mb-2"></i>
                    <p class="text-body-secondary fw-medium mb-0">
                        No hay medidas adicionales configuradas para este producto.
                    </p>
                </div>
            </div>

            <div class="modal-footer border-top bg-body-tertiary px-4 py-3">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold"
                    data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================
3. MODAL EDITAR MEDIDA
========================================================= -->
<div class="modal fade" id="modalEditarMedida" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">

            <div class="modal-header bg-dark text-white px-4 py-3 border-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-25 text-primary p-2 rounded-3 d-flex align-items-center justify-content-center"
                        style="width:42px;height:42px;">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0 text-white">Editar Medida</h5>
                        <p class="text-white-50 small mb-0">Actualiza los parámetros de conversión</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <form id="formEditarMedida">
                <input type="hidden" id="edit_medida_id" name="id">
                <input type="hidden" id="edit_producto_id" name="producto_id">

                <div class="modal-body p-4 bg-light">
                    <div class="mb-3">
                        <label for="edit_nombre_medida"
                            class="form-label fw-bold small text-muted text-uppercase">Nombre de la medida</label>
                        <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-end-0 text-muted ps-3"><i
                                    class="bi bi-tag"></i></span>
                            <input type="text" id="edit_nombre_medida"
                                class="form-control border-start-0 ps-2 fs-6 bg-white" name="nombre_edit"
                                placeholder="Ej. Caja, Gramo, Pieza" required>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold small text-uppercase text-secondary mb-2">Factor de
                            equivalencia</label>
                        <div class="border rounded-3 p-3 bg-white shadow-sm">
                            <div class="row g-2 align-items-center">
                                <div class="col-5">
                                    <div class="input-group input-group-sm">
                                        <input type="number"
                                            class="form-control fw-bold text-primary text-center bg-light border-end-0"
                                            id="edit_equivalencia" name="equivalencia" step="0.000000001" min="0.00001"
                                            required>
                                        <span
                                            class="input-group-text bg-light text-muted fw-normal px-2 border-start-0 text-truncate"
                                            id="edit_unidad_text"
                                            style="max-width:80px;font-size:.75rem;">Unidades</span>
                                    </div>
                                </div>
                                <div class="col-2 text-center text-muted fw-semibold">
                                    <span class="text-uppercase opacity-75" style="font-size:.65rem;">EQUIV. A</span>
                                </div>
                                <div class="col-5">
                                    <div class="input-group input-group-sm">
                                        <input type="number"
                                            class="form-control fw-bold text-success text-center bg-light border-end-0"
                                            id="edit_base" name="base" step="0.000000001" min="0.00001" required>
                                        <span
                                            class="input-group-text bg-light text-muted fw-normal px-2 border-start-0 text-truncate"
                                            id="unidadMedidaMostrar"
                                            style="max-width:80px;font-size:.75rem;">Base</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-white border-0 px-4 py-3 gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold text-secondary"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-semibold shadow-sm">
                        <i class="bi bi-check2 me-1"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =========================================================
4. MODAL CREAR MEDIDA ADICIONAL
========================================================= -->
<div class="modal fade" id="modalMedidaAdicional" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header text-white p-4 position-relative">
                <div class="pe-4">
                    <h5 class="modal-title fw-bold mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-rulers fs-4"></i> Nueva Medida
                    </h5>
                    <small id="infoProductoModal" class="text-white-50 fw-medium">Configura equivalencia de
                        unidades</small>
                </div>
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-4"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formMedidaAdicional">
                <input type="hidden" name="producto_id" id="id_producto_crear">
                <input type="hidden" name="almacen_id" id="id_almacen_crear">

                <div class="modal-body p-4 bg-body">

                    <div class="mb-4">
                        <label for="nombreNuevaUnidad"
                            class="form-label fw-bold small text-uppercase text-body-secondary tracking-wide">Nombre
                            de la nueva unidad</label>
                        <div class="input-group">
                            <span class="input-group-text bg-body-tertiary text-body-secondary border-end-0"><i
                                    class="bi bi-tag-fill"></i></span>
                            <input type="text" name="nombre" id="nombreNuevaUnidad"
                                class="form-control border-start-0 ps-0" placeholder="Ej: Caja, Gramo, Tonelada"
                                required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label
                            class="form-label fw-bold small text-uppercase text-body-secondary mb-2 tracking-wide">Tipo
                            de conversión</label>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="tipo-card h-100 p-3 rounded-4 d-flex align-items-center">
                                    <div class="d-flex align-items-center gap-3 w-100">
                                        <input type="radio" name="tipoConversion" value="grande"
                                            class="form-check-input flex-shrink-0 mt-0" checked>
                                        <div class="lh-sm">
                                            <small class="text-body-secondary d-block">
                                                MAS GRANDE QUE <span id="masg"
                                                    class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 py-1 ms-1">Unidad</span>
                                            </small>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="tipo-card h-100 p-3 rounded-4 d-flex align-items-center">
                                    <div class="d-flex align-items-center gap-3 w-100">
                                        <input type="radio" name="tipoConversion" value="pequena"
                                            class="form-check-input flex-shrink-0 mt-0">
                                        <div class="lh-sm">
                                            <small class="text-body-secondary d-block">
                                                MAS PEQUEÑA QUE <span id="masp"
                                                    class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-2 py-1 ms-1">Unidad</span>
                                            </small>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="formula-box mb-4">
                        <div class="mb-3">
                            <label for="cantidadConversion"
                                class="form-label fw-bold small text-uppercase text-body-secondary tracking-wide">Conversión</label>
                            <input type="number" id="cantidadConversion" class="form-control text-center fw-bold fs-4"
                                step="0.00000001" min="0" placeholder="0.00">
                        </div>

                        <div class="alert bg-body border text-body text-center py-2 px-3 mb-3 shadow-sm rounded-3">
                            <span id="textoFormula" class="fw-medium small">
                                <i class="bi bi-calculator me-1 text-primary"></i> Fórmula de conversión
                            </span>
                        </div>

                        <div>
                            <label for="equivalencia"
                                class="form-label fw-bold small text-uppercase text-body-secondary tracking-wide">Equivalencia
                                calculada</label>
                            <input type="number" id="equivalencia" name="equivalencia" class="form-control"
                                step="0.000000001" readonly>
                        </div>
                    </div>

                    <div
                        class="alert alert-info bg-info-subtle text-info-emphasis d-flex align-items-start gap-2 m-0 p-3 rounded-3">
                        <i class="bi bi-info-circle-fill fs-5 flex-shrink-0"></i>
                        <small id="ejemploConversion" class="fw-medium">Esperando datos...</small>
                    </div>
                </div>

                <div class="modal-footer bg-body px-4 pb-4 pt-0 gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold"
                        data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-semibold shadow-sm">
                        <i class="bi bi-check-lg me-1"></i> Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =========================================================
JAVASCRIPT (un solo bloque)
========================================================= -->
<script>
    (function () {
        'use strict';

        const URL_PROD = '/myvet/app/controllers/productosController.php';
        const URL_CAT = '/myvet/app/controllers/egresosController.php?action=guardarCategoria';
        const BTN_HTML = '<i class="bi bi-save me-2"></i> Guardar producto';
        const g = (id) => document.getElementById(id);

        const mpcEl = g('mpcModal');
        const listaEl = g('modalListaMedidas');
        const editarEl = g('modalEditarMedida');
        const crearEl = g('modalMedidaAdicional');

        /* =====================================================
           APILAMIENTO GENÉRICO DE MODALES
           Cada modal se coloca encima del que ya esté abierto.
           ===================================================== */
        function registrarApilamiento(el) {
            // Mover al <body>: evita quedar atrapado dentro de otro modal
            document.body.appendChild(el);

            el.addEventListener('show.bs.modal', () => {
                const abiertos = [...document.querySelectorAll('.modal.show')].filter(m => m !== el);

                if (abiertos.length) {
                    const max = Math.max(...abiertos.map(m => parseInt(getComputedStyle(m).zIndex, 10) || 1055));
                    el.style.zIndex = max + 20;
                }
                // Evita que el focus trap de los modales de abajo robe el foco
                abiertos.forEach(m => {
                    try { bootstrap.Modal.getInstance(m)?._focustrap?.deactivate(); } catch (_) { }
                });
            });

            el.addEventListener('shown.bs.modal', () => {
                const z = parseInt(el.style.zIndex, 10);
                if (z) {
                    const bds = document.querySelectorAll('.modal-backdrop');
                    const ultimo = bds[bds.length - 1];
                    if (ultimo) ultimo.style.zIndex = z - 5;
                }
            });

            el.addEventListener('hidden.bs.modal', () => {
                el.style.zIndex = '';
                const abiertos = [...document.querySelectorAll('.modal.show')];
                if (abiertos.length) {
                    document.body.classList.add('modal-open');
                    abiertos.sort((a, b) =>
                        (parseInt(getComputedStyle(a).zIndex, 10) || 0) - (parseInt(getComputedStyle(b).zIndex, 10) || 0));
                    const top = abiertos[abiertos.length - 1];
                    try { bootstrap.Modal.getInstance(top)?._focustrap?.activate(); } catch (_) { }
                }
            });
        }
        [mpcEl, listaEl, editarEl, crearEl].forEach(registrarApilamiento);

        const mostrar = (el) => bootstrap.Modal.getOrCreateInstance(el).show();
        const ocultar = (el) => bootstrap.Modal.getInstance(el)?.hide();

        /* =====================================================
           1. PRODUCTO
           ===================================================== */
        mpcEl.querySelectorAll('.mpc-upper').forEach(el => {
            el.addEventListener('input', () => { el.value = el.value.toUpperCase(); });
        });

        function generarSKU(nombre) {
            if (!nombre) return '';
            const limpio = nombre.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toUpperCase().trim();
            const palabras = limpio.split(/\s+/).filter(Boolean);
            if (!palabras.length) return '';
            const num = (limpio.match(/\d+/) || [1])[0];
            return `${palabras[0].substring(0, 2)}-${num}-${Math.floor(Math.random() * 10000)}`;
        }
        g('mpcNombre').addEventListener('input', function () { g('mpcSku').value = generarSKU(this.value); });

        function actualizarHelper() {
            const m = g('mpcUMayor').value || 'Unidad';
            const b = g('mpcUBase').value || 'PZA';
            const f = g('mpcFactor').value || '1';
            g('mpcHelper').textContent = `1 ${m} = ${f} ${b}(s)`;
        }
        ['mpcUMayor', 'mpcUBase'].forEach(id => g(id).addEventListener('change', actualizarHelper));
        g('mpcFactor').addEventListener('input', actualizarHelper);

        async function cargarCategorias() {
            const sel = g('mpcCategoria');
            sel.innerHTML = '<option value="">Cargando...</option>';
            const almacenId = g('almacen_id')?.value || '';
            try {
                const r = await fetch(`${URL_PROD}?action=getCategoriasJSON&idAlmacen=${encodeURIComponent(almacenId)}`);
                const data = await r.json();
                sel.innerHTML = '<option value="">Seleccionar categoría...</option>';
                (Array.isArray(data) ? data : []).forEach(c => sel.add(new Option(c.nombre, c.id)));
            } catch (e) {
                console.error(e);
                sel.innerHTML = '<option value="">Error al cargar</option>';
            }
        }

        async function cargarUnidades() {
            const may = g('mpcUMayor'), base = g('mpcUBase');
            may.innerHTML = base.innerHTML = '<option value="">Cargando...</option>';
            try {
                const r = await fetch(`${URL_PROD}?action=getUnidadesMedidaJSON`);
                const data = await r.json();
                may.innerHTML = base.innerHTML = '<option value="">Seleccione...</option>';
                (Array.isArray(data) ? data : []).forEach(u => {
                    const txt = `${u.nombre} - ${u.clave}`;
                    may.add(new Option(txt, u.clave));
                    base.add(new Option(txt, u.clave));
                });
            } catch (e) {
                console.error(e);
                may.innerHTML = base.innerHTML = '<option value="">Error al cargar</option>';
            }
        }

        g('mpcBtnToggleCat').addEventListener('click', () => {
            g('mpcCatRapida').classList.toggle('d-none');
            g('mpcCatNombre').focus();
        });

        g('mpcBtnGuardarCat').addEventListener('click', async () => {
            const nombre = g('mpcCatNombre').value.trim();
            if (!nombre) return Swal.fire('Error', 'Escribe un nombre', 'error');

            const fd = new FormData();
            fd.append('nombre', nombre);
            fd.append('almacen', g('almacen_id')?.value || '');

            try {
                const r = await fetch(URL_CAT, { method: 'POST', body: fd });
                const txt = await r.text();
                let data;
                try { data = JSON.parse(txt); } catch (e) {
                    console.error('Respuesta inválida:', txt);
                    return Swal.fire('Error', 'Respuesta inválida del servidor', 'error');
                }
                if (data.status !== 'success') {
                    return Swal.fire('Atención', data.message || 'No se pudo guardar', 'warning');
                }
                const sel = g('mpcCategoria');
                if (![...sel.options].some(o => o.value == data.id)) sel.add(new Option(data.nombre || nombre, data.id));
                sel.value = String(data.id);
                g('mpcCatNombre').value = '';
                g('mpcCatRapida').classList.add('d-none');
            } catch (e) {
                console.error(e);
                Swal.fire('Error', 'No se pudo conectar con el servidor', 'error');
            }
        });

        mpcEl.addEventListener('show.bs.modal', () => { cargarCategorias(); cargarUnidades(); actualizarHelper(); });
        mpcEl.addEventListener('shown.bs.modal', () => g('mpcNombre').focus());
        mpcEl.addEventListener('hidden.bs.modal', () => g('mpcCatRapida').classList.add('d-none'));

        /* ---------- Guardar producto -> abrir lista de medidas ---------- */
        g('mpcForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = g('mpcBtnGuardar');
            btn.disabled = true;
            btn.textContent = 'Guardando...';

            // Capturar datos ANTES de resetear el formulario
            const nombreProd = g('mpcNombre').value;
            const unidadBase = g('mpcUBase').value;
            const almacenId = g('almacen_id')?.value || 1;

            try {
                const r = await fetch(`${URL_PROD}?action=guardarProducto`, {
                    method: 'POST',
                    body: new FormData(g('mpcForm'))
                });
                const res = await r.json();

                if (res.status !== 'success') {
                    return Swal.fire('Error', res.message || 'No se pudo guardar', 'error');
                }

                // Al terminar de cerrarse este modal, se abre la lista de medidas
                mpcEl.addEventListener('hidden.bs.modal', () => {
                    verListaMedidas(res.id, almacenId, nombreProd, unidadBase);
                }, { once: true });

                ocultar(mpcEl);
                g('mpcForm').reset();
                actualizarHelper();

                // Refrescar productos de la cotización y agregar el nuevo a la tabla
                if (typeof recargarProductos === 'function') {
                    await recargarProductos();
                    const sel = g('buscadorProductos');
                    const opt = sel && [...sel.options].find(o => o.value == res.id);
                    if (opt && window.jQuery) {
                        window.jQuery(sel).trigger({
                            type: 'select2:select',
                            params: { data: { id: String(res.id), element: opt } }
                        });
                    }
                }
                if (typeof refrescarListaProductosCompra === 'function') {
                    refrescarListaProductosCompra(res.id);
                }
            } catch (err) {
                console.error(err);
                Swal.fire('Error', 'Error de conexión con el servidor', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = BTN_HTML;
            }
        });

        /* =====================================================
           2. LISTA DE MEDIDAS
           ===================================================== */
        let ultimaMedidaProductoId = 0;
        let ultimaMedidaAlmacenId = 0;
        let ultimaMedidaNombreProducto = '';
        let ultimaUnidadMedida = '';

        async function verListaMedidas(idProducto, idAlmacen, nombreProducto, unidad_medida) {
            ultimaMedidaProductoId = idProducto;
            ultimaMedidaAlmacenId = idAlmacen;
            ultimaMedidaNombreProducto = nombreProducto;
            ultimaUnidadMedida = unidad_medida;

            const tbody = g('tablaCuerpoMedidas');
            const emptyState = g('listaVacia');

            g('subtituloListaMedidas').innerText = `Producto: ${nombreProducto}`;
            emptyState.classList.add('d-none');

            // Botón "Agregar medida"
            g('agregarMedida').onclick = () =>
                prepararNuevaMedida(idProducto, idAlmacen, nombreProducto, unidad_medida);

            tbody.innerHTML = `
                <tr><td colspan="3" class="text-center py-4">
                    <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                    <span class="ms-2 text-body-secondary fw-medium">Cargando medidas...</span>
                </td></tr>`;

            mostrar(listaEl);

            try {
                const resp = await fetch(`${URL_PROD}?action=obtnerMedidas&id=${idProducto}`);
                if (!resp.ok) throw new Error('Error en la red');
                const data = await resp.json();
                tbody.innerHTML = '';

                if (data.status && data.producto.medidas && data.producto.medidas.length > 0) {
                    const medidaBase = data.producto.medidas.find(m => (parseFloat(m.equivalencia) || 0) === 1);
                    const idBase = medidaBase ? Number(medidaBase.id) : null;

                    data.producto.medidas.forEach(m => {
                        const medidaData = encodeURIComponent(JSON.stringify(m));
                        const equiv = parseFloat(m.equivalencia) || 0;
                        const idActual = Number(m.id);
                        const inversa = equiv > 0 ? (1 / equiv) : 0;
                        const equivFormateada = Number(equiv.toFixed(6));
                        const inversaFormateada = Number(inversa.toFixed(2));

                        const esProtegido = (equivFormateada === 1)
                            || (m.nombre === unidad_medida)
                            || (idBase !== null && idActual <= idBase);

                        const boton = esProtegido ? '' : `
                            <button class="btn btn-sm btn-light-hover text-danger rounded-circle border-0 p-2 d-inline-flex align-items-center justify-content-center"
                                title="Eliminar medida" style="width:34px;height:34px;"
                                onclick="eliminarMedida(${m.id})">
                                <i class="bi bi-trash-fill fs-6"></i>
                            </button>`;

                        const textoRelacion = equiv >= 1 ? `
                            <span class="badge bg-body-tertiary text-body border border-translucent rounded-pill px-3 py-2 fw-normal d-inline-flex align-items-center gap-2 shadow-sm">
                                <span><strong class="text-primary">${equivFormateada}</strong> ${m.nombre}(s)= <strong>1</strong> ${unidad_medida}</span>
                            </span>` : `
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 fw-normal d-inline-flex align-items-center gap-2 shadow-sm">
                                <i class="bi bi-arrow-left-right opacity-75"></i>
                                <span><strong>1</strong> ${m.nombre} = <strong>${inversaFormateada}</strong> ${unidad_medida}(s)</span>
                            </span>`;

                        tbody.insertAdjacentHTML('beforeend', `
                            <tr class="align-middle">
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="p-2 bg-body-tertiary rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                                            <i class="bi bi-rulers text-primary fs-6"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-body mb-0">${m.nombre}</div>
                                            <small class="text-body-secondary">Valor base: ${equivFormateada}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>${textoRelacion}</td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-1">
                                        <button class="btn btn-sm btn-light-hover text-primary rounded-circle border-0 p-2 d-inline-flex align-items-center justify-content-center"
                                            title="Editar medida" style="width:34px;height:34px;"
                                            onclick="abrirEditarMedida('${medidaData}','${unidad_medida}')">
                                            <i class="bi bi-pencil-fill fs-6"></i>
                                        </button>
                                        ${boton}
                                    </div>
                                </td>
                            </tr>`);
                    });
                } else {
                    emptyState.classList.remove('d-none');
                }
            } catch (error) {
                console.error('Error:', error);
                tbody.innerHTML = `
                    <tr><td colspan="3" class="text-center py-4 text-danger">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>No se pudo cargar la información
                    </td></tr>`;
            }
        }

        function recargarModalMedidas() {
            verListaMedidas(ultimaMedidaProductoId, ultimaMedidaAlmacenId, ultimaMedidaNombreProducto, ultimaUnidadMedida);
        }

        /* =====================================================
           3. EDITAR MEDIDA
           ===================================================== */
        function abrirEditarMedida(data, unidadM) {
            const medida = JSON.parse(decodeURIComponent(data));

            let equi = 0;
            let mayor = 1;
            if (medida.equivalencia && Number(medida.equivalencia) !== 0) {
                let calculo = 1 / parseFloat(medida.equivalencia);
                if (Math.abs(calculo - Math.round(calculo)) < 0.001) calculo = Math.round(calculo);

                if (calculo < 1) {
                    equi = Math.round(1 / calculo);
                    mayor = 1;
                } else {
                    equi = 1;
                    mayor = calculo;
                }
            }

            g('edit_medida_id').value = medida.id;
            g('edit_producto_id').value = medida.producto_id;
            g('edit_equivalencia').value = equi;
            g('edit_base').value = mayor;
            g('edit_unidad_text').innerText = medida.nombre;
            g('unidadMedidaMostrar').innerText = unidadM;
            g('edit_nombre_medida').value = medida.nombre;

            mostrar(editarEl);
        }

        g('formEditarMedida').addEventListener('submit', async function (e) {
            e.preventDefault();
            try {
                Swal.fire({ title: 'Actualizando...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

                const resp = await fetch(`${URL_PROD}?action=actualizarMedidaAdicional`, {
                    method: 'POST',
                    body: new FormData(this)
                });
                const data = await resp.json();
                Swal.close();

                if (data.status || data.success) {
                    await Swal.fire({
                        icon: 'success', title: 'Actualizado',
                        text: 'La medida fue actualizada correctamente',
                        timer: 1500, showConfirmButton: false
                    });
                    ocultar(editarEl);
                    recargarModalMedidas();
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'No se pudo actualizar' });
                }
            } catch (error) {
                console.error(error);
                Swal.fire({ icon: 'error', title: 'Error', text: 'Falló la comunicación con el servidor' });
            }
        });

        /* =====================================================
           ELIMINAR MEDIDA
           ===================================================== */
        async function eliminarMedida(id) {
            const confirmacion = await Swal.fire({
                title: '¿Estás seguro?',
                text: 'Esta acción no se puede deshacer',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            });
            if (!confirmacion.isConfirmed) return;

            try {
                Swal.fire({ title: 'Eliminando...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

                const fd = new FormData();
                fd.append('id', id);
                const resp = await fetch(`${URL_PROD}?action=eliminarMedidaAdicional`, { method: 'POST', body: fd });
                const data = await resp.json();

                if (data.status || data.success) {
                    await Swal.fire({
                        icon: 'success', title: '¡Eliminado!',
                        text: 'La medida ha sido removida.', timer: 1500, showConfirmButton: false
                    });
                    recargarModalMedidas();
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'No se pudo eliminar' });
                }
            } catch (error) {
                console.error(error);
                Swal.fire({ icon: 'error', title: 'Error', text: 'Fallo de comunicación con el servidor' });
            }
        }

        /* =====================================================
           4. CREAR MEDIDA ADICIONAL
           ===================================================== */
        let unidadBaseActual = 'Unidad';

        function prepararNuevaMedida(idProducto, idAlmacen, nombreProducto, unidadBase) {
            unidadBaseActual = unidadBase || 'Unidad';

            g('id_producto_crear').value = idProducto;
            g('id_almacen_crear').value = idAlmacen;
            g('masg').innerText = unidadBaseActual;
            g('masp').innerText = unidadBaseActual;
            g('infoProductoModal').innerText = `Producto: ${nombreProducto}`;

            g('cantidadConversion').value = '';
            g('equivalencia').value = '';
            g('nombreNuevaUnidad').value = '';

            actualizarFormula();
            mostrar(crearEl);
        }

        function actualizarFormula() {
            const tipoRadio = document.querySelector('input[name="tipoConversion"]:checked');
            const tipo = tipoRadio ? tipoRadio.value : 'grande';
            const cantidad = parseFloat(g('cantidadConversion').value) || 0;
            const nuevaUnidad = g('nombreNuevaUnidad').value.trim() || 'Nueva Unidad';

            const texto = g('textoFormula');
            const equivalencia = g('equivalencia');
            const ejemplo = g('ejemploConversion');

            if (tipo === 'grande') {
                texto.innerHTML = `<i class="bi bi-calculator me-1 text-primary"></i> <strong>${cantidad || '?'}</strong> ${unidadBaseActual} caben en <strong>1 ${nuevaUnidad}</strong>`;

                if (cantidad > 0) {
                    const equivVal = (1 / cantidad).toFixed(8);
                    equivalencia.value = equivVal;
                    ejemplo.innerHTML = `
                        <strong>${cantidad} ${unidadBaseActual}</strong> = <strong>1 ${nuevaUnidad}</strong><br>
                        <span class="text-body-secondary">Entonces: 1 ${unidadBaseActual} = ${equivVal} ${nuevaUnidad}</span>`;
                } else {
                    equivalencia.value = '';
                    ejemplo.innerText = 'Ingresa una cantidad válida para calcular la equivalencia.';
                }
            } else {
                texto.innerHTML = `<i class="bi bi-calculator me-1 text-primary"></i> <strong>1 ${unidadBaseActual}</strong> contiene <strong>${cantidad || '?'} ${nuevaUnidad}</strong>`;

                if (cantidad > 0) {
                    equivalencia.value = cantidad.toFixed(8);
                    ejemplo.innerHTML = `<strong>1 ${unidadBaseActual}</strong> = <strong>${cantidad} ${nuevaUnidad}</strong>`;
                } else {
                    equivalencia.value = '';
                    ejemplo.innerText = 'Ingresa una cantidad válida para calcular la equivalencia.';
                }
            }
        }

        g('cantidadConversion').addEventListener('input', actualizarFormula);
        g('nombreNuevaUnidad').addEventListener('input', actualizarFormula);
        document.querySelectorAll('input[name="tipoConversion"]').forEach(r => r.addEventListener('change', actualizarFormula));

        g('formMedidaAdicional').addEventListener('submit', async function (e) {
            e.preventDefault();
            try {
                Swal.fire({ title: 'Guardando...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

                const resp = await fetch(`${URL_PROD}?action=guardarOpcionMedida`, {
                    method: 'POST',
                    body: new FormData(this)
                });
                const data = await resp.json();
                Swal.close();

                if (data.success || data.status === 'success') {
                    await Swal.fire({
                        icon: 'success', title: 'Guardado',
                        text: 'Medida agregada correctamente', timer: 1500, showConfirmButton: false
                    });
                    ocultar(crearEl);
                    this.reset();
                    recargarModalMedidas();
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'No se pudo guardar' });
                }
            } catch (error) {
                console.error(error);
                Swal.fire({ icon: 'error', title: 'Error', text: 'Falló la comunicación con el servidor' });
            }
        });

        /* =====================================================
           API GLOBAL
           ===================================================== */
        window.abrirModalProducto = () => mostrar(mpcEl);
        window.verListaMedidas = verListaMedidas;
        window.recargarModalMedidas = recargarModalMedidas;
        window.abrirEditarMedida = abrirEditarMedida;
        window.eliminarMedida = eliminarMedida;
        window.prepararNuevaMedida = prepararNuevaMedida;
    })();
</script>