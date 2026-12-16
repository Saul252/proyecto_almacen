<!-- =========================================================
     MODAL AGREGAR PRODUCTO
     ========================================================= -->
<div class="modal fade" id="modalAgregarProducto" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content shadow-lg rounded-4 overflow-hidden">

            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle-fill me-2"></i> Nuevo Producto al Catálogo
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form id="formAgregarProducto" autocomplete="off">
                <div class="modal-body p-4">

                    <!-- INFORMACIÓN GENERAL -->
                    <div class="card shadow-sm mb-4 rounded-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3 text-dark">
                                <i class="bi bi-box-seam me-2"></i>Información del Producto
                            </h6>

                            <div class="row g-3">
                                <select name="prod_almacen_id" id="prod_almacen_id" class="form-select shadow-sm"
                                    required></select>

                                <input type="hidden" name="prod_precio_adquisicion" id="prod_precio_adquisicion"
                                    value="0">

                                <div class="col-md-8">
                                    <label class="form-label small text-body-secondary">Nombre del Producto</label>
                                    <input type="text" name="prod_nombre" id="prod_nombre"
                                        class="form-control shadow-sm" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label small text-body-secondary">SKU / Código</label>
                                    <input type="text" name="prod_sku" id="prod_sku" class="form-control shadow-sm"
                                        required>
                                </div>

                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <label class="form-label small text-body-secondary">Categoría</label>
                                        <button type="button" class="btn btn-sm btn-light border rounded-circle"
                                            onclick="pvAbrirSubModalCategoria()" title="Agregar categoría">
                                            <i class="bi bi-plus"></i>
                                        </button>
                                    </div>

                                    <!-- OJO: clase js-categoria-select para update masivo -->
                                    <select name="prod_categoria_id" id="prod_categoria_id"
                                        class="form-select shadow-sm js-categoria-select" required>
                                        <option value="">Seleccionar categoría...</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- UNIDADES -->
                    <div class="card shadow-sm mb-4 rounded-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3 text-dark">
                                <i class="bi bi-diagram-3 me-2"></i>Unidades y Conversión
                            </h6>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-secondary">UNIDAD MAYOREO</label>
                                    <select required name="prod_unidad_reporte" id="prod_unidad_reporte"
                                        class="form-select shadow-sm fw-bold">
                                        <option value="">Seleccione...</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-secondary">UNIDAD BASE (VENTA)</label>
                                    <select required name="prod_unidad_medida" id="prod_unidad_medida"
                                        class="form-select shadow-sm fw-bold">
                                        <option value="">Seleccione...</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label small text-body-secondary">Factor de conversión</label>
                                    <input type="number" id="prod_factor_conversion" name="prod_factor_conversion"
                                        class="form-control shadow-sm" value="1">
                                    <small id="helper-conversion" class="text-primary"></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- DATOS FISCALES -->
                    <div class="card shadow-sm mb-4 rounded-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3 text-dark">
                                <i class="bi bi-receipt me-2"></i>Datos Fiscales
                            </h6>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label small text-body-secondary">IVA (%)</label>
                                    <input type="number" name="prod_impuesto_iva" id="prod_impuesto_iva"
                                        class="form-control shadow-sm" value="16">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-body-secondary">Clave SAT</label>
                                    <input type="text" name="prod_fiscal_clave_prod" id="prod_fiscal_clave_prod"
                                        class="form-control shadow-sm">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-body-secondary">Clave Unidad</label>
                                    <input type="text" name="prod_fiscal_clave_unidad" id="prod_fiscal_clave_unidad"
                                        class="form-control shadow-sm">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PRECIOS -->
                    <div class="card shadow-sm rounded-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3 text-dark">
                                <i class="bi bi-cash-coin me-2"></i>Precios de Venta
                            </h6>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label small text-body-secondary">Minorista</label>
                                    <input type="number" step="0.01" name="prod_precio_minorista"
                                        id="prod_precio_minorista" class="form-control shadow-sm" value="0">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-body-secondary">Mayorista</label>
                                    <input type="number" step="0.01" name="prod_precio_mayorista"
                                        id="prod_precio_mayorista" class="form-control shadow-sm" value="0">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-body-secondary">Distribuidor</label>
                                    <input type="number" step="0.01" name="prod_precio_distribuidor"
                                        id="prod_precio_distribuidor" class="form-control shadow-sm" value="0">
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    <button type="submit" id="btnGuardarProducto" class="btn btn-dark rounded-pill px-4">
                        <i class="bi bi-save me-2"></i> Guardar producto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- =========================================================
     MODAL NUEVA CATEGORÍA (rápida)
     ========================================================= -->
<div class="modal fade" id="modalNuevaCategoria" style="z-index: 10000;" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h6 class="modal-title">Nueva Categoría</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formRapidoCategoria">
                    <div class="mb-3">
                        <select name="cat_almacen_id" id="cat_almacen_id" class="form-select shadow-sm rounded-3 py-2"
                            required>
                            <?php foreach ($almacenes as $a): ?>
                                <option value="<?= $a['id'] ?>">
                                    <?= htmlspecialchars($a['nombre']) ?> (<?= $a['id'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label class="form-label small">Nombre de la Categoría</label>
                        <input type="text" name="cat_nombre" id="cat_nombre" class="form-control"
                            placeholder="Ej: Herramientas" required>
                    </div>
                    <button type="button" onclick="pvGuardarCategoriaRapida()" class="btn btn-success w-100">
                        <i class="bi bi-save"></i> Guardar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================
     MODAL LISTA DE MEDIDAS
     ========================================================= -->
<div class="modal fade" id="modalListaMedidas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg overflow-hidden">

            <div class="modal-header bg-primary bg-gradient text-white border-0 p-4 position-relative">
                <div class="pe-4">
                    <h5 class="modal-title fw-bold mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-rulers fs-4"></i> Medidas Disponibles
                    </h5>
                    <small id="subtituloListaMedidas" class="text-white-50 fw-medium">
                        Cargando detalles...
                    </small>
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
                        <i class="bi bi-plus-circle-fill"></i>
                        <span>Agregar Medida</span>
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
     MODAL EDITAR MEDIDA
     ========================================================= -->
<div class="modal fade" id="modalEditarMedida" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <div class="modal-header bg-dark text-white px-4 py-3 border-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-25 text-primary p-2 rounded-3 d-flex align-items-center justify-content-center"
                        style="width: 42px; height: 42px;">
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
                <input type="hidden" id="edit_medida_id" name="edit_medida_id">
                <input type="hidden" id="edit_producto_id" name="edit_producto_id">

                <div class="modal-body p-4 bg-light">
                    <div class="mb-3">
                        <label for="edit_nombre_medida"
                            class="form-label fw-bold small text-muted text-uppercase tracking-wider">
                            Nombre de la medida
                        </label>
                        <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-end-0 text-muted ps-3">
                                <i class="bi bi-tag"></i>
                            </span>
                            <input type="text" id="edit_nombre_medida"
                                class="form-control border-start-0 ps-2 fs-6 bg-white" name="edit_nombre_medida"
                                placeholder="Ej. Caja, Gramo, Pieza" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small text-uppercase text-secondary mb-2">
                            Factor de equivalencia
                        </label>
                        <div class="border rounded-3 p-3 bg-white shadow-sm">
                            <div class="row g-2 align-items-center">
                                <div class="col-5">
                                    <div class="input-group input-group-sm">
                                        <input type="number"
                                            class="form-control fw-bold text-primary text-center bg-light border-end-0"
                                            id="edit_equivalencia" name="edit_equivalencia" step="0.000000001"
                                            min="0.00001" required>
                                        <span
                                            class="input-group-text bg-light text-muted fw-normal px-2 border-start-0 text-truncate"
                                            id="edit_unidad_text"
                                            style="max-width: 80px; font-size: 0.75rem;">Unidades</span>
                                    </div>
                                </div>
                                <div class="col-2 text-center text-muted fw-semibold" style="font-size: 0.8rem;">
                                    <span class="text-uppercase tracking-wider text-muted opacity-75"
                                        style="font-size: 0.65rem;">EQUIV. A</span>
                                </div>
                                <div class="col-5">
                                    <div class="input-group input-group-sm">
                                        <input type="number"
                                            class="form-control fw-bold text-success text-center bg-light border-end-0"
                                            id="edit_base" name="edit_base" step="0.000000001" min="0.00001" required>
                                        <span
                                            class="input-group-text bg-light text-muted fw-normal px-2 border-start-0 text-truncate"
                                            id="unidadMedidaMostrar"
                                            style="max-width: 80px; font-size: 0.75rem;">Base</span>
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
     MODAL CREAR MEDIDA ADICIONAL
     ========================================================= -->
<div class="modal fade" id="modalMedidaAdicional" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header text-white p-4 position-relative">
                <div class="pe-4">
                    <h5 class="modal-title fw-bold mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-rulers fs-4"></i> Nueva Medida
                    </h5>
                    <small id="infoProductoModal" class="text-white-50 fw-medium">
                        Configura equivalencia de unidades
                    </small>
                </div>
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-4"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formMedidaAdicional">
                <input type="hidden" name="medida_producto_id" id="medida_producto_id">
                <input type="hidden" name="medida_almacen_id" id="medida_almacen_id">

                <div class="modal-body p-4 bg-body">

                    <div class="mb-4">
                        <label for="medida_nombre"
                            class="form-label fw-bold small text-uppercase text-body-secondary tracking-wide">
                            Nombre de la nueva unidad
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-body-tertiary text-body-secondary border-end-0">
                                <i class="bi bi-tag-fill"></i>
                            </span>
                            <input type="text" name="medida_nombre" id="medida_nombre"
                                class="form-control border-start-0 ps-0" placeholder="Ej: Caja, Gramo, Tonelada"
                                required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase text-body-secondary mb-2 tracking-wide">
                            Tipo de conversión
                        </label>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="tipo-card h-100 p-3 rounded-4 d-flex align-items-center">
                                    <div class="d-flex align-items-center gap-3 w-100">
                                        <input type="radio" name="medida_tipo_conversion" value="grande"
                                            class="form-check-input flex-shrink-0 mt-0" checked>
                                        <div class="lh-sm">
                                            <small class="text-body-secondary d-block fs-7">
                                                MAS GRANDE QUE
                                                <span id="masg"
                                                    class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-2 py-1 ms-1">Unidad</span>
                                            </small>
                                        </div>
                                    </div>
                                </label>
                            </div>

                            <div class="col-md-6">
                                <label class="tipo-card h-100 p-3 rounded-4 d-flex align-items-center">
                                    <div class="d-flex align-items-center gap-3 w-100">
                                        <input type="radio" name="medida_tipo_conversion" value="pequena"
                                            class="form-check-input flex-shrink-0 mt-0">
                                        <div class="lh-sm">
                                            <small class="text-body-secondary d-block fs-7">
                                                MAS PEQUEÑA QUE
                                                <span id="masp"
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
                            <label for="medida_cantidad_conversion"
                                class="form-label fw-bold small text-uppercase text-body-secondary tracking-wide">
                                Conversión
                            </label>
                            <input type="number" id="medida_cantidad_conversion"
                                class="form-control text-center fw-bold fs-4" step="0.00000001" min="0"
                                placeholder="0.00">
                        </div>

                        <div class="alert bg-body border text-body text-center py-2 px-3 mb-3 shadow-sm rounded-3">
                            <span id="textoFormula" class="fw-medium small">
                                <i class="bi bi-calculator me-1 text-primary"></i> Fórmula de conversión
                            </span>
                        </div>

                        <div>
                            <label for="medida_equivalencia"
                                class="form-label fw-bold small text-uppercase text-body-secondary tracking-wide">
                                Equivalencia calculada
                            </label>
                            <input type="number" id="medida_equivalencia" name="medida_equivalencia"
                                class="form-control" step="0.000000001" readonly>
                        </div>
                    </div>

                    <div
                        class="alert alert-info bg-info-subtle text-info-emphasis d-flex align-items-start gap-2 m-0 p-3 rounded-3">
                        <i class="bi bi-info-circle-fill fs-5 flex-shrink-0 mt-n1"></i>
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
     ESTILOS
     ========================================================= -->
<style>
    #modalEditarMedida {
        z-index: 1065 !important;
    }

    #modalEditarMedida+.modal-backdrop {
        z-index: 1060 !important;
    }

    #modalMedidaAdicional {
        z-index: 1065 !important;
    }

    #modalMedidaAdicional+.modal-backdrop {
        z-index: 1060 !important;
    }

    .miSwalZ,
    .swal2-container {
        z-index: 10000 !important;
    }

    .tracking-wide {
        letter-spacing: 0.05em;
    }

    .tracking-wider {
        letter-spacing: 0.06em;
    }

    /* ===== Modal Medida Adicional ===== */
    #modalMedidaAdicional .modal-content {
        border-radius: 1.25rem;
        overflow: hidden;
        background-color: var(--bs-modal-bg);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
    }

    #modalMedidaAdicional .modal-header {
        background: linear-gradient(135deg, var(--bs-primary) 0%,
                var(--bs-primary-text-emphasis, #0a58ca) 100%);
    }

    #modalMedidaAdicional .form-control {
        height: 48px;
        border-radius: 0.75rem;
        background-color: var(--bs-body-bg);
        border: 1px solid var(--bs-border-color);
        color: var(--bs-body-color);
        transition: all 0.2s ease;
    }

    #modalMedidaAdicional .form-control:focus {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 0.25rem rgba(var(--bs-primary-rgb), 0.15);
    }

    #modalMedidaAdicional .formula-box {
        background-color: var(--bs-tertiary-bg);
        border: 1px dashed var(--bs-border-color-translucent);
        border-radius: 1rem;
        padding: 1.25rem;
    }

    #medida_equivalencia {
        background-color: var(--bs-warning-bg-subtle) !important;
        color: var(--bs-warning-text-emphasis) !important;
        border: 1px solid var(--bs-warning-border-subtle) !important;
        font-size: 1.15rem;
        font-weight: 700;
        text-align: center;
    }

    .tipo-card {
        border: 1px solid var(--bs-border-color);
        border-radius: 0.875rem;
        padding: 1rem;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        background-color: var(--bs-body-bg);
        display: block;
    }

    .tipo-card:hover {
        border-color: var(--bs-primary);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .tipo-card:has(input:checked) {
        border-color: var(--bs-primary) !important;
        background-color: var(--bs-primary-bg-subtle) !important;
    }

    .tipo-card input[type="radio"] {
        width: 1.15em;
        height: 1.15em;
        cursor: pointer;
    }
</style>

<!-- =========================================================
     SCRIPT ÚNICO CONSOLIDADO
     ========================================================= -->
<script>
    (function () {
        'use strict';

        const URL_PRODUCTOS = '/myvet/app/controllers/productosController.php';
        const URL_EGRESOS = '/myvet/app/controllers/egresosController.php';
        const URL_ACCESO = '/myvet/app/controllers/accesoController.php';

        /* =====================================================
           ESTADO (últimos valores usados por modal de medidas)
           ===================================================== */
        const Estado = {
            medidaProductoId: 0,
            medidaAlmacenId: 0,
            medidaNombreProducto: '',
            medidaUnidadBase: '',
            unidadBaseActual: 'Unidad'
        };

        /* =====================================================
           UTILIDADES GENÉRICAS
           ===================================================== */
        function normalizarMayusculas(nodo) {
            nodo.addEventListener('input', function () {
                this.value = this.value.toUpperCase();
            });
        }

        document.querySelectorAll('input[type="text"], textarea').forEach(normalizarMayusculas);

        /* =====================================================
           SKU AUTOMÁTICO (única definición)
           ===================================================== */
        function pvGenerarSKU(nombre) {
            if (!nombre) return '';
            const limpio = nombre
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .toUpperCase();
            const palabras = limpio.split(' ').filter(p => p.length > 0);
            const prefijo = palabras[0].substring(0, 2);
            const match = limpio.match(/\d+/);
            const numero = match ? match[0] : 1;
            const random = Math.floor(Math.random() * 10000);
            return `${prefijo}-${numero}-${random}`;
        }
        window.pvGenerarSKU = pvGenerarSKU;

        document.addEventListener('DOMContentLoaded', function () {
            const inputNombre = document.getElementById('prod_nombre');
            const inputSKU = document.getElementById('prod_sku');
            if (inputNombre && inputSKU) {
                inputNombre.addEventListener('input', function () {
                    inputSKU.value = pvGenerarSKU(this.value);
                });
            }
        });

        /* =====================================================
           CARGA DE ALMACENES (única definición)
           ===================================================== */
        function pvGetAlmacenes() {
            const select = document.getElementById('prod_almacen_id');
            if (!select) return;

            fetch(`${URL_ACCESO}?action=getAlmacenesJSON`)
                .then(res => res.json())
                .then(lista => {
                    select.innerHTML = '';
                    lista.forEach(a => {
                        select.add(new Option(a.nombre, a.id));
                    });
                })
                .catch(err => console.error('pvGetAlmacenes:', err));
        }
        window.pvGetAlmacenes = pvGetAlmacenes;

        /* =====================================================
           ABRIR SUBMODAL CATEGORÍA (única definición)
           ===================================================== */
        function pvAbrirSubModalCategoria() {
            const modalEl = document.getElementById('modalNuevaCategoria');
            const inst = bootstrap.Modal.getOrCreateInstance(modalEl, {
                backdrop: 'static',
                keyboard: false
            });
            inst.show();
        }
        window.pvAbrirSubModalCategoria = pvAbrirSubModalCategoria;

        /* =====================================================
           PAYLOAD CATEGORÍA RÁPIDA
           ===================================================== */
        function pvBuildCategoriaPayload() {
            return {
                nombre: (document.getElementById('cat_nombre')?.value || '').trim(),
                almacen: document.getElementById('cat_almacen_id')?.value || ''
            };
        }

        /* =====================================================
           GUARDAR CATEGORÍA RÁPIDA (única definición)
           ===================================================== */
        async function pvGuardarCategoriaRapida() {
            const payload = pvBuildCategoriaPayload();

            if (!payload.nombre) {
                return Swal.fire('Error', 'Escribe un nombre', 'error');
            }

            try {
                Swal.fire({
                    title: 'Guardando categoría...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading(),
                    customClass: { container: 'miSwalZ' }
                });

                const fd = new FormData();
                fd.append('nombre', payload.nombre);
                fd.append('almacen', payload.almacen);

                const resp = await fetch(`${URL_EGRESOS}?action=guardarCategoria`, {
                    method: 'POST',
                    body: fd
                });

                const text = await resp.text();
                let data;
                try { data = JSON.parse(text); }
                catch (e) {
                    console.error('Respuesta no JSON:', text);
                    Swal.close();
                    return Swal.fire('Error', 'Respuesta inválida del servidor', 'error');
                }

                Swal.close();

                if (data.status !== 'success') {
                    return Swal.fire('Atención',
                        data.message || 'No se pudo procesar la categoría', 'warning');
                }

                const id = data.id;

                // Actualizar TODOS los selects de categoría (por CLASE, no por name)
                document.querySelectorAll('select.js-categoria-select').forEach(sel => {
                    const existe = Array.from(sel.options).some(o => o.value == id);
                    if (!existe) sel.add(new Option(data.nombre, id));
                    sel.value = String(id);
                });

                // Cerrar submodal
                const modalEl = document.getElementById('modalNuevaCategoria');
                const inst = bootstrap.Modal.getOrCreateInstance(modalEl);
                inst.hide();

                // Limpiar input
                const input = document.getElementById('cat_nombre');
                if (input) input.value = '';

                // Restaurar scroll del modal padre
                setTimeout(() => {
                    if (document.querySelectorAll('.modal.show').length > 0) {
                        document.body.classList.add('modal-open');
                    }
                }, 300);

                Swal.fire({
                    title: '¡Éxito!',
                    text: 'Categoría guardada y seleccionada.',
                    icon: 'success',
                    timer: 1200,
                    showConfirmButton: false,
                    customClass: { container: 'miSwalZ' }
                });

            } catch (err) {
                console.error('pvGuardarCategoriaRapida:', err);
                Swal.close();
                Swal.fire('Error', 'No se pudo procesar la categoría', 'error');
            }
        }
        window.pvGuardarCategoriaRapida = pvGuardarCategoriaRapida;

        /* =====================================================
           PAYLOAD PRODUCTO
           ===================================================== */
        function pvBuildProductoPayload() {
            return {
                almacen_id: $('#prod_almacen_id').val(),
                precio_adquisicion: $('#prod_precio_adquisicion').val(),
                nombre: $('#prod_nombre').val(),
                sku: $('#prod_sku').val(),
                categoria_id: $('#prod_categoria_id').val(),
                unidad_reporte: $('#prod_unidad_reporte').val(),
                unidad_medida: $('#prod_unidad_medida').val(),
                factor_conversion: $('#prod_factor_conversion').val(),
                impuesto_iva: $('#prod_impuesto_iva').val(),
                fiscal_clave_prod: $('#prod_fiscal_clave_prod').val(),
                fiscal_clave_unidad: $('#prod_fiscal_clave_unidad').val(),
                precio_minorista: $('#prod_precio_minorista').val(),
                precio_mayorista: $('#prod_precio_mayorista').val(),
                precio_distribuidor: $('#prod_precio_distribuidor').val()
            };
        }
        window.pvBuildProductoPayload = pvBuildProductoPayload;

        /* =====================================================
           MÓDULO PRODUCTO (única definición)
           ===================================================== */
        const ProductoModulo = {

            urlControlador: URL_PRODUCTOS,

            init: function () {
                if (typeof $ === 'undefined') {
                    return setTimeout(ProductoModulo.init.bind(this), 100);
                }
                this.bindEvents();
                this.cargarCategorias();
                this.cargarUnidades();
                this.actualizarTexto();
            },

            bindEvents: function () {
                $('#prod_unidad_reporte, #prod_unidad_medida, #prod_factor_conversion')
                    .off('input')
                    .on('input', () => this.actualizarTexto());

                const modalEl = document.getElementById('modalAgregarProducto');
                if (modalEl) {
                    modalEl.addEventListener('show.bs.modal', () => {
                        this.cargarCategorias();
                        this.cargarUnidades();
                    });
                }

                $('#formAgregarProducto')
                    .off('submit')
                    .on('submit', (e) => {
                        e.preventDefault();
                        this.guardar();
                    });
            },

            cargarCategorias: function () {
                const select = $('#prod_categoria_id');
                const almacenId = $('#prod_almacen_id').val();
                select.html('<option value="">Cargando...</option>');

                $.ajax({
                    url: `${this.urlControlador}?action=getCategoriasJSON&idAlmacen=${almacenId}`,
                    type: 'GET',
                    dataType: 'json',
                    success: (data) => {
                        select.empty().append('<option value="">Seleccionar...</option>');
                        if (Array.isArray(data)) {
                            data.forEach(cat => {
                                select.append(`<option value="${cat.id}">${cat.nombre}</option>`);
                            });
                        }
                    },
                    error: () => {
                        select.html('<option value="">Error al cargar</option>');
                    }
                });
            },

            cargarUnidades: function () {
                const sMayoreo = $('#prod_unidad_reporte');
                const sBase = $('#prod_unidad_medida');

                sMayoreo.html('<option value="">Cargando...</option>');
                sBase.html('<option value="">Cargando...</option>');

                $.ajax({
                    url: `${this.urlControlador}?action=getUnidadesMedidaJSON`,
                    type: 'GET',
                    dataType: 'json',
                    success: (data) => {
                        sMayoreo.empty().append('<option value="">Seleccionar...</option>');
                        sBase.empty().append('<option value="">Seleccionar...</option>');
                        if (Array.isArray(data)) {
                            data.forEach(uni => {
                                const html = `<option value="${uni.clave}">${uni.nombre} - ${uni.clave}</option>`;
                                sMayoreo.append(html);
                                sBase.append(html);
                            });
                        }
                    },
                    error: (xhr) => {
                        console.error('cargarUnidades error:', xhr.responseText);
                        sMayoreo.html('<option value="">Error al cargar</option>');
                        sBase.html('<option value="">Error al cargar</option>');
                    }
                });
            },

            actualizarTexto: function () {
                const m = $('#prod_unidad_reporte').val() || 'Unidad';
                const b = $('#prod_unidad_medida').val() || 'PZA';
                const f = $('#prod_factor_conversion').val() || '1';
                $('#helper-conversion').text(`1 ${m} = ${f} ${b}(s)`);
            },

            guardar: function () {
                const btn = $('#btnGuardarProducto');
                btn.prop('disabled', true).html('Guardando...');

                const payload = pvBuildProductoPayload();

                $.ajax({
                    url: `${this.urlControlador}?action=guardarProducto`,
                    type: 'POST',
                    data: payload,
                    dataType: 'json',

                    success: (res) => {
                        if (res.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Producto guardado',
                                text: res.message,
                                timer: 1500,
                                showConfirmButton: false
                            });

                            if (typeof pvVerListaMedidas === 'function') {
                                pvVerListaMedidas(
                                    res.id, 1,
                                    $('#prod_nombre').val(),
                                    $('#prod_unidad_medida').val()
                                );
                            }
                            if (typeof recargarProductos === 'function') recargarProductos();

                            const modal = bootstrap.Modal.getInstance(
                                document.getElementById('modalAgregarProducto')
                            );
                            if (modal) modal.hide();

                            $('#formAgregarProducto')[0].reset();
                            this.actualizarTexto();

                            if (typeof refrescarListaProductosCompra === 'function') {
                                refrescarListaProductosCompra(res.id);
                            }
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    },

                    error: () => Swal.fire('Error', 'Error de conexión con el servidor', 'error'),

                    complete: () => {
                        btn.prop('disabled', false)
                            .html('<i class="bi bi-save me-2"></i> Guardar producto');
                    }
                });
            }
        };

        /* =====================================================
           VER LISTA DE MEDIDAS
           ===================================================== */
        async function pvVerListaMedidas(idProducto, idAlmacen, nombreProducto, unidadBase) {
            Estado.medidaProductoId = idProducto;
            Estado.medidaAlmacenId = idAlmacen;
            Estado.medidaNombreProducto = nombreProducto;
            Estado.medidaUnidadBase = unidadBase;

            const tbody = document.getElementById('tablaCuerpoMedidas');
            const subtitulo = document.getElementById('subtituloListaMedidas');
            const emptyState = document.getElementById('listaVacia');

            subtitulo.innerText = `Producto: ${nombreProducto}`;
            emptyState.classList.add('d-none');

            tbody.innerHTML = `
            <tr>
                <td colspan="3" class="text-center py-4">
                    <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                    <span class="ms-2 text-body-secondary fw-medium">Cargando medidas...</span>
                </td>
            </tr>`;

            const modalEl = document.getElementById('modalListaMedidas');
            const modalInst = bootstrap.Modal.getOrCreateInstance(modalEl);
            modalInst.show();

            try {
                const resp = await fetch(`${URL_PRODUCTOS}?action=obtnerMedidas&id=${idProducto}`);
                if (!resp.ok) throw new Error('Error en la red');

                const data = await resp.json();
                tbody.innerHTML = '';

                if (data.status && data.producto?.medidas?.length > 0) {

                    $('#agregarMedida').attr(
                        'onclick',
                        `pvPrepararNuevaMedida(${idProducto}, ${idAlmacen}, '${nombreProducto}', '${unidadBase}')`
                    );

                    const medidaBase = data.producto.medidas
                        .find(m => (parseFloat(m.equivalencia) || 0) === 1);
                    const idBase = medidaBase ? Number(medidaBase.id) : null;

                    data.producto.medidas.forEach(m => {
                        const medidaData = encodeURIComponent(JSON.stringify(m));
                        const equiv = parseFloat(m.equivalencia) || 0;
                        const idActual = Number(m.id);
                        const inversa = equiv > 0 ? (1 / equiv) : 0;
                        const equivFmt = Number(equiv.toFixed(6));
                        const invFmt = Number(inversa.toFixed(2));

                        const esProtegido = (
                            equivFmt === 1 ||
                            m.nombre === unidadBase ||
                            (idBase !== null && idActual <= idBase)
                        );

                        const botonEliminar = esProtegido ? '' : `
                        <button class="btn btn-sm btn-light-hover text-danger rounded-circle border-0 p-2 d-inline-flex align-items-center justify-content-center"
                                title="Eliminar medida"
                                style="width: 34px; height: 34px;"
                                onclick="pvEliminarMedida(${m.id})">
                            <i class="bi bi-trash-fill fs-6"></i>
                        </button>`;

                        let textoRelacion;
                        if (equiv >= 1) {
                            textoRelacion = `
                            <span class="badge bg-body-tertiary text-body border border-translucent rounded-pill px-3 py-2 fw-normal d-inline-flex align-items-center gap-2 shadow-sm">
                                <span><strong class="text-primary">${equivFmt}</strong> ${m.nombre}(s) = <strong>1</strong> ${unidadBase}</span>
                            </span>`;
                        } else {
                            textoRelacion = `
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 fw-normal d-inline-flex align-items-center gap-2 shadow-sm">
                                <i class="bi bi-arrow-left-right opacity-75"></i>
                                <span><strong>1</strong> ${m.nombre} = <strong>${invFmt}</strong> ${unidadBase}(s)</span>
                            </span>`;
                        }

                        tbody.insertAdjacentHTML('beforeend', `
                        <tr class="align-middle">
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="p-2 bg-body-tertiary rounded-circle d-flex align-items-center justify-content-center"
                                         style="width: 36px; height: 36px;">
                                        <i class="bi bi-rulers text-primary fs-6"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-body mb-0">${m.nombre}</div>
                                        <small class="text-body-secondary fs-7">Valor base: ${equivFmt}</small>
                                    </div>
                                </div>
                            </td>
                            <td>${textoRelacion}</td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1">
                                    <button class="btn btn-sm btn-light-hover text-primary rounded-circle border-0 p-2 d-inline-flex align-items-center justify-content-center"
                                            title="Editar medida"
                                            style="width: 34px; height: 34px;"
                                            onclick="pvAbrirEditarMedida('${medidaData}','${unidadBase}')">
                                        <i class="bi bi-pencil-fill fs-6"></i>
                                    </button>
                                    ${botonEliminar}
                                </div>
                            </td>
                        </tr>`);
                    });
                } else {
                    emptyState.classList.remove('d-none');
                    $('#agregarMedida').attr(
                        'onclick',
                        `pvPrepararNuevaMedida(${idProducto}, ${idAlmacen}, '${nombreProducto}', '${unidadBase}')`
                    );
                }
            } catch (err) {
                console.error('pvVerListaMedidas:', err);
                tbody.innerHTML = `
                <tr>
                    <td colspan="3" class="text-center py-4 text-danger">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        No se pudo cargar la información
                    </td>
                </tr>`;
            }
        }
        window.pvVerListaMedidas = pvVerListaMedidas;

        function pvRecargarModalMedidas() {
            pvVerListaMedidas(
                Estado.medidaProductoId,
                Estado.medidaAlmacenId,
                Estado.medidaNombreProducto,
                Estado.medidaUnidadBase
            );
        }
        window.pvRecargarModalMedidas = pvRecargarModalMedidas;

        /* =====================================================
           ABRIR EDITAR MEDIDA
           ===================================================== */
        function pvAbrirEditarMedida(data, unidadM) {
            const medida = JSON.parse(decodeURIComponent(data));

            let equi = 0, mayor = 1;
            if (medida.equivalencia && Number(medida.equivalencia) !== 0) {
                let calculo = 1 / parseFloat(medida.equivalencia);
                const tolerancia = 0.001;
                if (Math.abs(calculo - Math.round(calculo)) < tolerancia) {
                    calculo = Math.round(calculo);
                }
                if (calculo < 1) {
                    equi = Math.round(1 / calculo);
                    mayor = 1;
                } else {
                    equi = 1;
                    mayor = calculo;
                }
            }

            document.getElementById('edit_medida_id').value = medida.id;
            document.getElementById('edit_producto_id').value = medida.producto_id;
            document.getElementById('edit_equivalencia').value = equi;
            document.getElementById('edit_base').value = mayor;
            document.getElementById('edit_unidad_text').innerText = medida.nombre;
            document.getElementById('unidadMedidaMostrar').innerText = unidadM;
            document.getElementById('edit_nombre_medida').value = medida.nombre;

            const modalEl = document.getElementById('modalEditarMedida');
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
        window.pvAbrirEditarMedida = pvAbrirEditarMedida;

        /* =====================================================
           PAYLOAD EDITAR MEDIDA
           ===================================================== */
        function pvBuildEditMedidaPayload() {
            const f = document.getElementById('formEditarMedida');
            return {
                id: f.querySelector('[name="edit_medida_id"]').value,
                producto_id: f.querySelector('[name="edit_producto_id"]').value,
                nombre_edit: f.querySelector('[name="edit_nombre_medida"]').value,
                equivalencia: f.querySelector('[name="edit_equivalencia"]').value,
                base: f.querySelector('[name="edit_base"]').value
            };
        }

        document.getElementById('formEditarMedida')
            .addEventListener('submit', async function (e) {
                e.preventDefault();

                try {
                    Swal.fire({
                        title: 'Actualizando...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading(),
                        customClass: { popup: 'miSwalZ' }
                    });

                    const payload = pvBuildEditMedidaPayload();
                    const fd = new FormData();
                    Object.entries(payload).forEach(([k, v]) => fd.append(k, v));

                    const resp = await fetch(
                        `${URL_PRODUCTOS}?action=actualizarMedidaAdicional`,
                        { method: 'POST', body: fd }
                    );

                    const data = await resp.json();
                    Swal.close();

                    if (data.status || data.success) {
                        await Swal.fire({
                            icon: 'success',
                            title: 'Actualizado',
                            text: 'La medida fue actualizada correctamente',
                            timer: 1500,
                            showConfirmButton: false,
                            customClass: { popup: 'miSwalZ' }
                        });

                        const modalEditar = bootstrap.Modal.getInstance(
                            document.getElementById('modalEditarMedida')
                        );
                        if (modalEditar) modalEditar.hide();

                        pvRecargarModalMedidas();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message || 'No se pudo actualizar',
                            customClass: { popup: 'miSwalZ' }
                        });
                    }
                } catch (err) {
                    console.error('actualizarMedida:', err);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Falló la comunicación con el servidor',
                        customClass: { popup: 'miSwalZ' }
                    });
                }
            });

        /* =====================================================
           ELIMINAR MEDIDA
           ===================================================== */
        async function pvEliminarMedida(id) {
            const confirmacion = await Swal.fire({
                title: '¿Estás seguro?',
                text: 'Esta acción no se puede deshacer',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                customClass: { container: 'miSwalZ' }
            });

            if (!confirmacion.isConfirmed) return;

            try {
                Swal.fire({
                    title: 'Eliminando...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading(),
                    customClass: { container: 'miSwalZ' }
                });

                const fd = new FormData();
                fd.append('id', id);

                const resp = await fetch(
                    `${URL_PRODUCTOS}?action=eliminarMedidaAdicional`,
                    { method: 'POST', body: fd }
                );

                const data = await resp.json();

                if (data.status || data.success) {
                    await Swal.fire({
                        icon: 'success',
                        title: '¡Eliminado!',
                        text: 'La medida ha sido removida.',
                        timer: 1500,
                        showConfirmButton: false,
                        customClass: { container: 'miSwalZ' }
                    });
                    pvRecargarModalMedidas();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'No se pudo eliminar',
                        customClass: { container: 'miSwalZ' }
                    });
                }
            } catch (err) {
                console.error('pvEliminarMedida:', err);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Fallo de comunicación con el servidor',
                    customClass: { container: 'miSwalZ' }
                });
            }
        }
        window.pvEliminarMedida = pvEliminarMedida;

        /* =====================================================
           PREPARAR NUEVA MEDIDA (abrir modal)
           ===================================================== */
        function pvPrepararNuevaMedida(idProducto, idAlmacen, nombreProducto, unidadBase) {
            Estado.unidadBaseActual = unidadBase || 'Unidad';

            document.getElementById('medida_producto_id').value = idProducto;
            document.getElementById('medida_almacen_id').value = idAlmacen;

            document.getElementById('masg').innerText = Estado.unidadBaseActual;
            document.getElementById('masp').innerText = Estado.unidadBaseActual;

            document.getElementById('infoProductoModal').innerText = `Producto: ${nombreProducto}`;

            document.getElementById('medida_cantidad_conversion').value = '';
            document.getElementById('medida_equivalencia').value = '';
            document.getElementById('medida_nombre').value = '';

            pvActualizarFormula();

            const modalEl = document.getElementById('modalMedidaAdicional');
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
        window.pvPrepararNuevaMedida = pvPrepararNuevaMedida;

        /* =====================================================
           ACTUALIZAR FÓRMULA
           ===================================================== */
        function pvActualizarFormula() {
            const tipoRadio = document.querySelector('input[name="medida_tipo_conversion"]:checked');
            const tipo = tipoRadio ? tipoRadio.value : 'grande';

            const cantidad = parseFloat(document.getElementById('medida_cantidad_conversion').value) || 0;
            const nuevaUnidad = document.getElementById('medida_nombre').value.trim() || 'Nueva Unidad';

            const texto = document.getElementById('textoFormula');
            const equivalencia = document.getElementById('medida_equivalencia');
            const ejemplo = document.getElementById('ejemploConversion');

            if (tipo === 'grande') {
                texto.innerHTML = `<i class="bi bi-calculator me-1 text-primary"></i> <strong>${cantidad || '?'}</strong> ${Estado.unidadBaseActual} caben en <strong>1 ${nuevaUnidad}</strong>`;

                if (cantidad > 0) {
                    const equivVal = (1 / cantidad).toFixed(8);
                    equivalencia.value = equivVal;
                    ejemplo.innerHTML = `
                    <strong>${cantidad} ${Estado.unidadBaseActual}</strong> = <strong>1 ${nuevaUnidad}</strong><br>
                    <span class="text-body-secondary">Entonces: 1 ${Estado.unidadBaseActual} = ${equivVal} ${nuevaUnidad}</span>`;
                } else {
                    ejemplo.innerText = 'Ingresa una cantidad válida para calcular la equivalencia.';
                }
            } else {
                texto.innerHTML = `<i class="bi bi-calculator me-1 text-primary"></i> <strong>1 ${Estado.unidadBaseActual}</strong> contiene <strong>${cantidad || '?'} ${nuevaUnidad}</strong>`;

                if (cantidad > 0) {
                    const equivVal = cantidad.toFixed(8);
                    equivalencia.value = equivVal;
                    ejemplo.innerHTML = `<strong>1 ${Estado.unidadBaseActual}</strong> = <strong>${cantidad} ${nuevaUnidad}</strong>`;
                } else {
                    ejemplo.innerText = 'Ingresa una cantidad válida para calcular la equivalencia.';
                }
            }
        }
        window.pvActualizarFormula = pvActualizarFormula;

        document.getElementById('medida_cantidad_conversion')
            .addEventListener('input', pvActualizarFormula);
        document.getElementById('medida_nombre')
            .addEventListener('input', pvActualizarFormula);

        document.querySelectorAll('input[name="medida_tipo_conversion"]')
            .forEach(r => r.addEventListener('change', pvActualizarFormula));

        /* =====================================================
           PAYLOAD MEDIDA NUEVA
           ===================================================== */
        function pvBuildMedidaNuevaPayload() {
            const f = document.getElementById('formMedidaAdicional');
            const tipo = f.querySelector('[name="medida_tipo_conversion"]:checked');
            return {
                producto_id: f.querySelector('[name="medida_producto_id"]').value,
                almacen_id: f.querySelector('[name="medida_almacen_id"]').value,
                nombre: f.querySelector('[name="medida_nombre"]').value,
                tipoConversion: tipo ? tipo.value : 'grande',
                equivalencia: f.querySelector('[name="medida_equivalencia"]').value
            };
        }

        document.getElementById('formMedidaAdicional')
            .addEventListener('submit', async function (e) {
                e.preventDefault();

                try {
                    Swal.fire({
                        title: 'Guardando...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading(),
                        customClass: { container: 'miSwalZ' }
                    });

                    const payload = pvBuildMedidaNuevaPayload();
                    const fd = new FormData();
                    Object.entries(payload).forEach(([k, v]) => fd.append(k, v));

                    const resp = await fetch(
                        `${URL_PRODUCTOS}?action=guardarOpcionMedida`,
                        { method: 'POST', body: fd }
                    );

                    const data = await resp.json();
                    Swal.close();

                    if (data.success || data.status === 'success') {
                        await Swal.fire({
                            icon: 'success',
                            title: 'Guardado',
                            text: 'Medida agregada correctamente',
                            timer: 1500,
                            showConfirmButton: false,
                            customClass: { container: 'miSwalZ' }
                        });

                        const modalEl = document.getElementById('modalMedidaAdicional');
                        const modalInst = bootstrap.Modal.getInstance(modalEl);
                        if (modalInst) modalInst.hide();

                        document.getElementById('formMedidaAdicional').reset();

                        if (typeof pvRecargarModalMedidas === 'function') {
                            pvRecargarModalMedidas();
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message || 'No se pudo guardar',
                            customClass: { container: 'miSwalZ' }
                        });
                    }
                } catch (err) {
                    console.error('guardarOpcionMedida:', err);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Falló la comunicación con el servidor',
                        customClass: { container: 'miSwalZ' }
                    });
                }
            });

        /* =====================================================
           API GLOBAL DE APERTURA
           ===================================================== */
        window.pvAbrirModalProducto = function () {
            bootstrap.Modal.getOrCreateInstance(
                document.getElementById('modalAgregarProducto')
            ).show();
        };

        window.pvAbrirModalCategoria = function () {
            bootstrap.Modal.getOrCreateInstance(
                document.getElementById('modalNuevaCategoria')
            ).show();
        };

        /* =====================================================
           ARRANQUE ÚNICO
           ===================================================== */
        document.addEventListener('DOMContentLoaded', function () {
            pvGetAlmacenes();
            ProductoModulo.init();
        });

    })();
</script>