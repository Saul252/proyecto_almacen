<style>
    /* ============================================================
       BASE (escritorio): el <form> entre modal-content y modal-body
       se vuelve columna flex y solo el body scrollea.
    ============================================================ */
    #modalGasto .modal-content {
        overflow: hidden;
    }

    #modalGasto .modal-content form {
        display: flex;
        flex-direction: column;
        min-height: 0;
        max-height: calc(100vh - 1rem);
        max-height: calc(100dvh - 1rem);
    }

    #modalGasto .modal-body {
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior: contain;
        flex: 1 1 auto;
        min-height: 0;
    }

    #modalGasto .modal-header,
    #modalGasto .modal-footer {
        flex-shrink: 0;
    }

    /* iOS hace zoom al enfocar campos con letra menor a 16px */
    @media (max-width: 767.98px) {

        #modalGasto .form-control,
        #modalGasto .form-select {
            font-size: 16px;
        }
    }

    /* ============================================================
       MÓVIL: modal a pantalla completa (100dvh), sin márgenes,
       con scroll SOLO dentro del modal-body.
    ============================================================ */
    @media (max-width: 767.98px) {
        #modalGasto .modal-dialog {
            max-width: 100vw;
            width: 100vw;
            margin: 0;
            height: 100vh;
            height: 100dvh;
        }

        #modalGasto .modal-content {
            height: 100%;
            border-radius: 0 !important;
        }

        #modalGasto .modal-content form {
            height: 100%;
            max-height: 100vh;
            max-height: 100dvh;
        }

        #modalGasto .modal-header {
            border-radius: 0 !important;
            position: sticky;
            top: 0;
            z-index: 2;
        }

        #modalGasto .modal-footer {
            position: sticky;
            bottom: 0;
            z-index: 2;
            background: var(--bs-body-bg, #fff);
        }

        #modalGasto .modal-body {
            padding-bottom: 1rem;
        }
    }
</style>

<!-- ============================================================
     MODAL PRINCIPAL DE GASTO
============================================================ -->
<div class="modal fade" id="modalGasto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg" style="border-radius: 22px;">
            <form id="formNuevoGasto" enctype="multipart/form-data">
                <div class="modal-header bg-warning text-dark" style="border-radius: 22px 22px 0 0;">
                    <h5 class="modal-title fw-bold"><i class="bi bi-cash-stack me-2"></i> Registrar Nuevo Gasto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Folio/Factura</label>
                            <input type="text" id="folio_gasto" name="folio" class="form-control border border-subtle"
                                style="border-radius: 12px;" placeholder="Cargando..." readonly required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Almacén Destino</label>
                            <select name="almacen_id" id="almacen_guardar_gasto"
                                class="form-select border border-subtle"
                                style="border-radius: 12px;<?= ($_SESSION['rol_id'] != 1) ? ' pointer-events: none;' : '' ?>"
                                <?= ($_SESSION['rol_id'] != 1) ? 'tabindex="-1"' : '' ?> required>
                                <?php foreach ($almacenes as $alm): ?>
                                    <option value="<?= $alm['id'] ?>" <?= ($_SESSION['almacen_id'] == $alm['id']) ? 'selected' : '' ?>>
                                        <?= $alm['nombre'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-primary">Categoría de Gasto</label>
                            <div class="input-group">
                                <select id="select_categoria_gasto" name="categoria_id"
                                    class="form-select border border-subtle" style="border-radius: 12px 0 0 12px;"
                                    required>
                                    <option value="">Seleccione categoría...</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Escriba el Proveedor ó elija uno</label>
                            <div class="input-group">
                                <input type="text" id="beneficiario" name="beneficiario"
                                    class="form-control border border-subtle" style="border-radius: 12px;"
                                    placeholder="Ej: CFE, Gasolinera..." required>
                                <select class="form-select" id="select-proveedor" name="proveedor_id"
                                    onchange="actualizar()">
                                    <option value="">Seleccione...</option>
                                </select>
                                <button class="btn btn-outline-success" type="button"
                                    onclick="abrirModalNuevoProveedor()">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Método de Pago</label>
                            <select name="metodo_pago" class="form-select border border-subtle"
                                style="border-radius: 12px;">
                                <option value="Efectivo">Efectivo</option>
                                <option value="Transferencia">Transferencia</option>
                                <option value="Tarjeta">Tarjeta</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Comprobante (Evidencia)</label>
                            <input type="file" name="documento" class="form-control border border-subtle"
                                style="border-radius: 12px;" accept=".jpg,.png,.pdf">
                        </div>
                    </div>

                    <hr class="text-body-secondary">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0 card-title-text">Conceptos del Gasto</h6>
                        <button type="button" class="btn btn-sm fw-bold border border-subtle card-title-text"
                            onclick="agregarFilaGasto()">
                            <i class="bi bi-plus-circle-fill"></i> Agregar Concepto
                        </button>
                    </div>

                    <div class="table-responsive mb-3">
                        <table class="table table-borderless align-middle" id="tablaConceptosGasto">
                            <thead class="border border-subtle">
                                <tr class="small text-uppercase">
                                    <th>Descripción</th>
                                    <th width="100">Cant.</th>
                                    <th width="130">Precio</th>
                                    <th width="120" class="text-end pe-3">Subtotal</th>
                                    <th width="40"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-bottom">
                                    <td><input type="text" name="desc[]"
                                            class="form-control form-control-sm border border-subtle"
                                            style="border-radius: 8px;" required></td>
                                    <td><input type="number" name="cant[]"
                                            class="form-control form-control-sm border border-subtle cant text-center"
                                            style="border-radius: 8px;" value="1" step="any" oninput="calcularGasto()">
                                    </td>
                                    <td><input type="number" name="precio[]"
                                            class="form-control form-control-sm border border-subtle precio"
                                            style="border-radius: 8px;" value="0.00" step="any"
                                            oninput="calcularGasto()"></td>
                                    <td class="text-end fw-bold subtotal_fila pe-3">$0.00</td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <label class="form-label small fw-bold">Observaciones</label>
                            <textarea name="observaciones" class="form-control text-uppercase border border-subtle"
                                style="border-radius: 12px;" rows="2" placeholder="Notas internas..."></textarea>
                            <input type="date" id="fecha" name="fecha" value="<?= date("Y-m-d") ?>"
                                class="form-control border border-subtle mt-2" style="border-radius: 12px;">
                        </div>
                        <div class="col-md-5 text-end">
                            <h4 class="text-body-secondary small fw-bold mb-0">TOTAL</h4>
                            <h2 class="fw-bold text-dark" id="txtTotalGasto">$ 0.00</h2>
                            <input type="hidden" name="total_final" id="inputTotalGasto" value="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal"
                        style="border-radius: 12px;">Cancelar</button>
                    <button type="submit" class="btn btn-warning fw-bold px-4 shadow-sm"
                        style="border-radius: 12px;">Guardar Gasto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================
     MODAL NUEVA CATEGORÍA
============================================================ -->
<div class="modal fade" id="modalNuevaCategoriaGasto" tabindex="-1" aria-hidden="true"
    style="background: rgba(0,0,0,0.4);">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content shadow-lg" style="border-radius: 20px;">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Nueva Categoría</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-0">
                <div class="mb-3">
                    <label class="small fw-bold text-body-secondary">Nombre</label>
                    <input type="text" id="nuevo_nombre_cat" class="form-control border border-subtle"
                        style="border-radius: 10px;" placeholder="Ej: Servicios">
                </div>
            </div>
            <div class="modal-footer pt-0">
                <button type="button" class="btn btn-primary w-100 fw-bold" onclick="guardarNuevaCategoria()"
                    style="border-radius: 10px;">Agregar</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     SCRIPT PRINCIPAL
============================================================ -->
<script>
    // ============================================================
    // PROVEEDORES
    // ============================================================
    cargarProveedoresSelect();
    async function cargarProveedoresSelect() {
        const select = document.getElementById('select-proveedor');
        if (!select) return;

        try {
            const url = '/myvet/app/controllers/egresosController.php?action=obtenerProveedores';
            const respuesta = await fetch(url);

            if (!respuesta.ok) throw new Error('Error en la respuesta del servidor');

            const resultado = await respuesta.json();

            if (resultado.success && Array.isArray(resultado.data)) {
                resultado.data.forEach(proveedor => {
                    const opcion = document.createElement('option');
                    opcion.value = proveedor.nombre_comercial;
                    opcion.textContent = `${proveedor.nombre_comercial}`;
                    select.appendChild(opcion);
                });
            } else {
                select.innerHTML = '<option value="">No se pudieron cargar los proveedores</option>';
                console.error('El backend no devolvió success:true o la estructura cambió');
            }
        } catch (error) {
            select.innerHTML = '<option value="">Error al cargar la lista</option>';
            console.error('Error al ejecutar cargarProveedoresSelect:', error);
        }
    }

    // ============================================================
    // VARIABLES GLOBALES
    // ============================================================
    const modalGastoEl = document.getElementById('modalGasto');
    const formGasto = document.getElementById('formNuevoGasto');

    function actualizar() {
        $('#beneficiario').val($('#select-proveedor').val());
    }

    document.addEventListener('DOMContentLoaded', function () {
        console.log('🚀 Sistema Gastos INICIADO');

        if (!modalGastoEl || !formGasto) {
            console.error('❌ Modal o Form no encontrados');
            return;
        }

        // 1. CARGAR CATEGORÍAS
        cargarCategorias();

        // 2. AL ABRIR MODAL
        modalGastoEl.addEventListener('show.bs.modal', function () {
            console.log('🟢 Modal ABIERTO');
            formGasto.reset();
            resetearBotonGuardarGasto();
            limpiarTabla();
            cargarFolio();
            calcularGasto();
        });

        // 3. SUBMIT FORM
        formGasto.addEventListener('submit', function (e) {
            e.preventDefault();
            console.log('📤 GUARDANDO...');
            guardarGasto();
        });

        // 4. CALCULAR TOTAL
        document.addEventListener('input', function (e) {
            if (e.target.matches('.cant, .precio')) calcularGasto();
        });
    });

    // FIX SCROLL iOS / MODALES APILADOS
    document.addEventListener('hidden.bs.modal', function () {
        if (document.querySelector('.modal.show')) {
            document.body.classList.add('modal-open');
        }
    });

    // ============================================================
    // CATEGORÍAS
    // ============================================================
    function cargarCategorias() {
        console.log('📂 Categorías...');
        fetch('/myvet/app/controllers/egresosController.php?action=get_categorias_egresos')
            .then(res => {
                if (!res.ok) throw new Error('HTTP: ' + res.status);
                return res.json();
            })
            .then(data => {
                const select = document.getElementById('select_categoria_gasto');
                if (data.success && select) {
                    let html = '<option value="">Seleccione...</option>';
                    data.data.forEach(cat => {
                        html += `<option value="${cat.id}">${cat.nombre}</option>`;
                    });
                    select.innerHTML = html;
                    console.log('✅ Categorías:', data.data.length);
                }
            })
            .catch(err => {
                console.error('❌ Categorías:', err);
                mostrarError('Error cargando categorías');
            });
    }

    // ============================================================
    // FOLIO
    // ============================================================
    function cargarFolio() {
        const almacen = document.getElementById("almacen_guardar_gasto")?.value || '';
        console.log('📄 Folio...');
        fetch(`/myvet/app/controllers/egresosController.php?action=getSiguienteFolioGasto&almacen=${encodeURIComponent(almacen)}`)
            .then(res => {
                if (!res.ok) throw new Error('HTTP: ' + res.status);
                return res.json();
            })
            .then(data => {
                const input = document.getElementById('folio_gasto');
                if (data.success && input) {
                    input.value = data.folio;
                    console.log('✅ Folio:', data.folio);
                }
            })
            .catch(err => {
                console.error('❌ Folio:', err);
                const input = document.getElementById('folio_gasto');
                if (input) input.value = 'ERR-' + Date.now();
            });
    }

    // ============================================================
    // RESET BOTÓN GUARDAR
    // ============================================================
    function resetearBotonGuardarGasto() {
        const btn = formGasto?.querySelector('button[type="submit"]');
        if (!btn) return;
        btn.disabled = false;
        const txt = btn.dataset.originalHtml;
        btn.innerHTML = (txt && !txt.includes('spinner-border'))
            ? txt
            : '<i class="bi bi-check2-circle me-1"></i>Guardar Gasto';
    }

    // ============================================================
    // GUARDAR GASTO
    // ============================================================
    function guardarGasto() {
        const inputTotal = document.getElementById('inputTotalGasto');
        const selectCat = document.getElementById('select_categoria_gasto');

        if (!selectCat || !selectCat.value) {
            return mostrarError('Por favor, seleccione una categoría');
        }

        const total = parseFloat(inputTotal ? inputTotal.value : 0);
        if (total <= 0) {
            return mostrarError('El total del gasto debe ser mayor a 0');
        }

        const formData = new FormData(formGasto);
        console.log('ID Categoría detectado:', formData.get('categoria_id'));

        const btn = formGasto.querySelector('button[type="submit"]');
        const textoOriginal = btn.dataset.originalHtml || btn.innerHTML;
        btn.dataset.originalHtml = textoOriginal;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Guardando...';

        fetch('/myvet/app/controllers/egresosController.php?action=guardarGasto', {
            method: 'POST',
            body: formData
        })
            .then(res => {
                if (!res.ok) throw new Error(`Error servidor: ${res.status}`);
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    // 🔑 Reset del botón EN CUANTO sabemos que hubo éxito
                    resetearBotonGuardarGasto();

                    return Swal.fire({
                        icon: 'success',
                        title: '¡Guardado!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        // 🔑 getOrCreateInstance: nunca devuelve null
                        const inst = bootstrap.Modal.getOrCreateInstance(modalGastoEl);
                        inst.hide();

                        if (typeof gastoDetalle_cargarVista === 'function') {
                            gastoDetalle_cargarVista('gasto', data.id);
                        }
                    });
                }
                throw new Error(data.message || 'Error al procesar el gasto');
            })
            .catch(err => {
                console.error('❌ Error en guardado:', err);
                mostrarError(err.message);
            })
            .finally(() => {
                // Doble seguridad
                resetearBotonGuardarGasto();
            });
    }

    // ============================================================
    // TABLA CONCEPTOS
    // ============================================================
    function limpiarTabla() {
        document.querySelectorAll('#tablaConceptosGasto tbody tr:not(:first-child)')
            .forEach(f => f.remove());

        const primera = document.querySelector('#tablaConceptosGasto tbody tr');
        if (primera) {
            primera.querySelector('input[name="desc[]"]').value = '';
            primera.querySelector('.cant').value = '1';
            primera.querySelector('.precio').value = '0.00';
            primera.querySelector('.subtotal_fila').textContent = '$0.00';
        }
    }

    function calcularGasto() {
        let total = 0;
        document.querySelectorAll('#tablaConceptosGasto tbody tr').forEach(fila => {
            const cant = parseFloat(fila.querySelector('.cant').value) || 0;
            const precio = parseFloat(fila.querySelector('.precio').value) || 0;
            const subtotal = cant * precio;
            fila.querySelector('.subtotal_fila').textContent = '$' + subtotal.toFixed(2);
            total += subtotal;
        });

        const txtTotal = document.getElementById('txtTotalGasto');
        const inputTotal = document.getElementById('inputTotalGasto');
        if (txtTotal) txtTotal.textContent = '$' + total.toLocaleString('es-MX', { minimumFractionDigits: 2 });
        if (inputTotal) inputTotal.value = total;
    }

    function agregarFilaGasto() {
        const tbody = document.querySelector('#tablaConceptosGasto tbody');
        const fila = document.createElement('tr');
        fila.innerHTML = `
        <td><input type="text" name="desc[]" class="form-control form-control-sm border border-subtle" style="border-radius: 8px;" required></td>
        <td><input type="number" name="cant[]" class="form-control form-control-sm border border-subtle cant text-center" style="border-radius: 8px;" value="1" min="0" step="any"></td>
        <td><input type="number" name="precio[]" class="form-control form-control-sm border border-subtle precio" style="border-radius: 8px;" value="0.00" min="0" step="0.01"></td>
        <td class="text-end fw-bold subtotal_fila pe-3">$0.00</td>
        <td><button type="button" class="btn btn-sm text-danger" onclick="this.closest('tr').remove(); calcularGasto();">
            <i class="bi bi-trash"></i>
        </button></td>`;
        tbody.appendChild(fila);
        calcularGasto();
    }

    // ============================================================
    // MODAL GASTO
    // ============================================================
    function mostrarError(msg) {
        Swal.fire({
            icon: 'error',
            title: 'Oops!',
            text: msg,
            toast: true,
            position: 'top-end'
        });
    }

    function abrirModalGasto() {
        if (modalGastoEl) {
            bootstrap.Modal.getOrCreateInstance(modalGastoEl).show();
        }
    }

    // ============================================================
    // CATEGORÍA (MODAL CHICO)
    // ============================================================
    function abrirModalNuevaCategoria() {
        const el = document.getElementById('modalNuevaCategoriaGasto');
        bootstrap.Modal.getOrCreateInstance(el).show();
    }

    function guardarNuevaCategoria() {
        const nombreInput = document.getElementById('nuevo_nombre_cat');
        const nombre = nombreInput.value.trim();

        if (!nombre) {
            return Swal.fire({
                icon: 'warning',
                title: 'Campo requerido',
                text: 'Debes escribir el nombre de la categoría',
                toast: true,
                position: 'top-end',
                timer: 3000
            });
        }

        const datos = new FormData();
        datos.append('ajax', 'guardar_categoria_egreso');
        datos.append('nombre', nombre);

        const btn = document.querySelector('#modalNuevaCategoriaGasto .btn-primary');
        const textoOriginal = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        fetch('/myvet/app/controllers/egresosController.php', {
            method: 'POST',
            body: datos
        })
            .then(res => {
                if (!res.ok) throw new Error('Respuesta del servidor no válida');
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Categoría creada',
                        timer: 1500,
                        showConfirmButton: false
                    });

                    nombreInput.value = '';
                    const descInput = document.getElementById('nuevo_desc_cat');
                    if (descInput) descInput.value = '';

                    const modalEl = document.getElementById('modalNuevaCategoriaGasto');
                    const modalInst = bootstrap.Modal.getInstance(modalEl);
                    if (modalInst) modalInst.hide();

                    cargarCategorias();
                } else {
                    throw new Error(data.message || 'Error al guardar');
                }
            })
            .catch(err => {
                console.error('❌ Error Cat:', err);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: err.message,
                    confirmButtonColor: '#0d6efd'
                });
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = textoOriginal;
            });
    }
</script>

<!-- ============================================================
     MAYÚSCULAS EN TIEMPO REAL
============================================================ -->
<script>
    document.addEventListener('input', function (e) {
        if (e.target.matches('input[type="text"], textarea')) {
            const pos = e.target.selectionStart;
            e.target.value = e.target.value.toUpperCase();
            e.target.setSelectionRange(pos, pos);
        }
    });
</script>