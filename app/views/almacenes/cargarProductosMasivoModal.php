<script src="https://cdnjs.cloudflare.com/ajax/libs/PapaParse/5.4.1/papaparse.min.js"></script>




<script>
    async function importarProductos(input) {
        const archivo = input.files[0];
        if (!archivo) return;

        const url = '/myvet/app/controllers/productosController.php?action=guardarProductosCsv';
        const CAMPO = 'archivo_csv';
        const MODO = 'guardar_atomico';

        const boton = document.getElementById('btnImportar');
        if (boton) boton.disabled = true;

        try {
            // ------------------------------------------------------------------
            // 1. Leer CSV (UTF-8 / Windows-1252)
            // ------------------------------------------------------------------
            const bytes = await archivo.arrayBuffer();
            let contenido;
            try {
                contenido = new TextDecoder('utf-8', { fatal: true }).decode(bytes);
            } catch {
                contenido = new TextDecoder('windows-1252').decode(bytes);
            }

            const tabla = Papa.parse(contenido.replace(/^\uFEFF/, ''), {
                delimitersToGuess: [',', ';', '\t']
            }).data;

            const encabezados = (tabla.shift() || []).map(h => h.trim());
            const col = nombre => encabezados.indexOf(nombre);

            if (['almacen', 'sku', 'nombre', 'categoria'].some(n => col(n) < 0)) {
                throw new Error('Usa la plantilla descargada del sistema (faltan columnas: almacen, sku, nombre, categoria).');
            }

            if (col('categoria_id') < 0) encabezados.push('categoria_id');

            // ------------------------------------------------------------------
            // 2. Caché + helpers de categorías
            // ------------------------------------------------------------------
            const limpiar = t => (t || '').trim().toLowerCase();
            const porAlmacen = {}; // almacen → array de categorías

            // Carga categorías de un almacén (una sola vez)
            const cargarCategorias = async (almacen) => {
                if (!porAlmacen[almacen]) {
                    const r = await fetch(
                        `/myvet/app/controllers/productosController.php?action=getCategoriasJSON&idAlmacen=${encodeURIComponent(almacen)}`
                    );
                    if (!r.ok) {
                        throw new Error(`No se pudieron obtener las categorías del almacén ${almacen}.`);
                    }
                    porAlmacen[almacen] = await r.json();
                }
                return porAlmacen[almacen];
            };

            // Determina el almacén efectivo de una fila:
            // CSV → select en el DOM (que se manda como POST) → null
            const obtenerAlmacenEfectivo = (almacenCsv) => {
                const raw = (almacenCsv || '').trim();
                if (raw !== '') {
                    const n = Number(raw);
                    if (n > 0) return n;
                }
                const sel = document.getElementById('select_almacen_id')
                    || document.getElementById('almacen_id');
                if (sel && sel.value && Number(sel.value) > 0) return Number(sel.value);
                return null;
            };

            // Busca categoría por nombre; si NO existe, la crea vía guardarCategoria.
            // Devuelve { id, creada:boolean }
            const obtenerOCrearCategoria = async (almacen, nombre) => {
                const nombreLimpio = (nombre || '').trim();
                if (!nombreLimpio) {
                    throw new Error('Falta el nombre de la categoría.');
                }

                const cats = await cargarCategorias(almacen);

                // ¿Ya existe? (case-insensitive, trim-insensitive)
                const existente = cats.find(c => limpiar(c.nombre) === limpiar(nombreLimpio));
                if (existente) {
                    return { id: existente.id, creada: false };
                }

                // No existe → CREAR
                const fd = new FormData();
                fd.append('nombre', nombreLimpio);
                fd.append('almacen', almacen);

                const r = await fetch('/myvet/app/controllers/egresosController.php?action=guardarCategoria', {
                    method: 'POST',
                    body: fd
                });

                const txt = await r.text();
                let data;
                try { data = JSON.parse(txt); }
                catch {
                    throw new Error(`Respuesta inválida del servidor al crear la categoría "${nombreLimpio}".`);
                }

                if (data.status !== 'success' || !data.id) {
                    throw new Error(
                        `No se pudo crear la categoría "${nombreLimpio}" en el almacén ${almacen}: ` +
                        (data.message || 'error desconocido')
                    );
                }

                // Agregar a la caché para reutilizarla en filas siguientes
                cats.push({ id: data.id, nombre: data.nombre || nombreLimpio });

                return { id: data.id, creada: true };
            };

            // ------------------------------------------------------------------
            // 3. Procesar filas: resolver / crear categoría, armar CSV normalizado
            // ------------------------------------------------------------------
            const filas = [];
            const categoriasNuevas = []; // para el resumen previo a confirmar

            for (const [i, datos] of tabla.entries()) {
                const v = n => (datos[col(n)] || '').trim();
                if (!v('sku') && !v('nombre')) continue; // fila vacía

                const almacenApi = obtenerAlmacenEfectivo(v('almacen'));
                if (!almacenApi) {
                    throw new Error(
                        `Fila ${i + 2}: falta el almacén y no hay uno por defecto. ` +
                        `Llena la columna "almacen" con un ID válido.`
                    );
                }

                const catNombre = v('categoria');
                const res = await obtenerOCrearCategoria(almacenApi, catNombre);

                if (res.creada) {
                    categoriasNuevas.push({ almacen: almacenApi, nombre: catNombre });
                }

                // Reconstruir fila con categoria_id correcto
                const fila = encabezados.map((_, c) => (datos[c] || '').trim());
                fila[col('categoria_id')] = String(res.id);

                // Si el CSV traía almacen vacío, fijarlo al efectivo para que el
                // controlador use el mismo valor que usamos aquí.
                if (v('almacen') === '') {
                    fila[col('almacen')] = String(almacenApi);
                }

                filas.push(fila);
            }

            if (!filas.length) throw new Error('El archivo no tiene productos.');

            // ------------------------------------------------------------------
            // 4. Confirmación con aviso de categorías nuevas
            // ------------------------------------------------------------------
            let htmlConfirm = `Se guardarán <b>${filas.length}</b> producto(s).`;

            if (categoriasNuevas.length) {
                const lista = categoriasNuevas.slice(0, 8).map(c =>
                    `• "${c.nombre}" <span class="text-muted">(almacén ${c.almacen})</span>`
                ).join('<br>');
                const mas = categoriasNuevas.length > 8
                    ? `<br>… y ${categoriasNuevas.length - 8} más.` : '';

                htmlConfirm += `
                <hr style="margin:10px 0">
                <div style="text-align:left">
                    <b>⚠️ Se crearán ${categoriasNuevas.length} categoría(s) nueva(s):</b>
                    <div class="mt-1">${lista}${mas}</div>
                </div>`;
            }

            htmlConfirm += `
            <hr style="margin:10px 0">
            <small class="text-muted">Si hay errores de validación, no se guardará nada (modo atómico).</small>`;

            const confirmacion = await Swal.fire({
                icon: 'question',
                title: `¿Cargar ${filas.length} producto(s)?`,
                html: htmlConfirm,
                width: 620,
                showCancelButton: true,
                confirmButtonText: 'Cargar',
                cancelButtonText: 'Cancelar'
            });
            if (!confirmacion.isConfirmed) return;

            // ------------------------------------------------------------------
            // 5. Reconstruir CSV en UTF-8
            // ------------------------------------------------------------------
            const csv = [encabezados, ...filas]
                .map(f => f.map(v => `"${String(v).replace(/"/g, '""')}"`).join(','))
                .join('\r\n');

            // ------------------------------------------------------------------
            // 6. Enviar al controlador
            // ------------------------------------------------------------------
            const fd = new FormData();
            fd.append(CAMPO, new Blob(['\uFEFF' + csv], { type: 'text/csv' }), 'productos.csv');
            fd.append('modo', MODO);

            const selAlmacen = document.getElementById('select_almacen_id')
                || document.getElementById('almacen_id');
            if (selAlmacen && selAlmacen.value !== '') {
                fd.append('select_almacen_id', selAlmacen.value);
            }
            const inpIva = document.getElementById('impuesto_iva');
            if (inpIva && inpIva.value !== '') {
                fd.append('impuesto_iva', inpIva.value);
            }

            const resp = await fetch(url, { method: 'POST', body: fd });
            const respuesta = await resp.json();

            // ------------------------------------------------------------------
            // 7. Interpretar respuesta
            // ------------------------------------------------------------------
            const okStatus = ['success', 'partial', 'warning'].includes(respuesta.status)
                || respuesta.status === true;

            if (!okStatus) {
                let html = respuesta.message || 'No se pudo importar.';
                if (Array.isArray(respuesta.errores) && respuesta.errores.length) {
                    const lista = respuesta.errores.slice(0, 10).map(e =>
                        `• Fila ${e.fila}${e.sku ? ' (' + e.sku + ')' : ''}: ${e.detalle || (e.errores || []).join(' ')}`
                    ).join('<br>');
                    const mas = respuesta.errores.length > 10
                        ? `<br>… y ${respuesta.errores.length - 10} más.` : '';
                    html += `<hr style="margin:10px 0"><div style="text-align:left">${lista}${mas}</div>`;
                }
                throw new Error(html);
            }

            if (respuesta.status === 'partial') {
                let html = respuesta.message;
                if (Array.isArray(respuesta.errores) && respuesta.errores.length) {
                    const lista = respuesta.errores.slice(0, 10).map(e =>
                        `• Fila ${e.fila}${e.sku ? ' (' + e.sku + ')' : ''}: ${e.detalle || (e.errores || []).join(' ')}`
                    ).join('<br>');
                    html += `<hr style="margin:10px 0"><div style="text-align:left">${lista}</div>`;
                }
                await Swal.fire({ icon: 'warning', title: 'Guardado parcial', html });
                location.reload();
                return;
            }

            await Swal.fire('Listo', respuesta.message || 'Productos cargados.', 'success');
            location.reload();

        } catch (e) {
            console.error(e);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                html: e.message || 'Error desconocido.'
            });
        } finally {
            if (boton) boton.disabled = false;
            input.value = '';
        }
    }
</script>
<!-- ============================================================
     MODAL: Carga masiva de productos
     ============================================================ -->
<div class="modal fade" id="modalImportarProductos" tabindex="-1" aria-labelledby="modalImportarProductosLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content border-0 shadow-lg rounded-4">

            <!-- HEADER -->
            <div class="modal-header border-0 pb-2">
                <h5 class="modal-title d-flex align-items-center gap-2 fw-bold" id="modalImportarProductosLabel">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3
                                 bg-primary-subtle text-primary-emphasis" style="width:40px;height:40px;">
                        <i class="bi bi-filetype-csv fs-5"></i>
                    </span>
                    Carga masiva de productos
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <!-- BODY -->
            <div class="modal-body pt-2">

                <!-- Aviso importante -->


                <!-- Pasos -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="card h-100 border-0 bg-body-tertiary">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="badge rounded-pill bg-primary">1</span>
                                    <h6 class="mb-0 fw-bold">Descarga la plantilla</h6>
                                </div>
                                <p class="small text-body-secondary mb-0">
                                    Usa <strong>exclusivamente</strong> la plantilla oficial del sistema.
                                    No borres ni cambies el orden de las columnas.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 bg-body-tertiary">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="badge rounded-pill bg-primary">2</span>
                                    <h6 class="mb-0 fw-bold">Llena y convierte a CSV</h6>
                                </div>
                                <p class="small text-body-secondary mb-0">
                                    Llena la plantilla en Excel y guárdala como
                                    <strong>.csv (UTF-8)</strong>. Si la conviertes a otro formato
                                    la carga fallará.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 bg-body-tertiary">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="badge rounded-pill bg-primary">3</span>
                                    <h6 class="mb-0 fw-bold">Sube el archivo</h6>
                                </div>
                                <p class="small text-body-secondary mb-0">
                                    Arrastra el CSV o selecciónalo desde el botón. El sistema validará
                                    cada fila antes de guardar.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Descargar plantilla -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2
                            p-3 rounded-3 bg-success-subtle border border-success-subtle mb-4">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-arrow-down-fill text-success fs-4"></i>
                        <div>
                            <div class="fw-semibold">Plantilla oficial de productos</div>
                            <div class="small text-body-secondary">
                                Contiene todas las columnas requeridas por el sistema.
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold"
                        onclick="descargarPlantillaProductos()">
                        <i class="bi bi-download me-2"></i>Descargar plantilla
                    </button>
                </div>

                <!-- Videos tutoriales -->
                <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-play-btn text-danger"></i>
                    Videos de ayuda
                </h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="ratio ratio-16x9 rounded-3 overflow-hidden bg-body-tertiary
                                    d-flex align-items-center justify-content-center border">
                            <!-- Reemplaza este bloque por tu <iframe> cuando tengas el video -->
                            <div
                                class="d-flex flex-column align-items-center justify-content-center text-body-secondary">
                                <i class="bi bi-camera-video fs-2 mb-1"></i>
                                <small>Video 1 · Cómo llenar la plantilla</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="ratio ratio-16x9 rounded-3 overflow-hidden bg-body-tertiary
                                    d-flex align-items-center justify-content-center border">
                            <div
                                class="d-flex flex-column align-items-center justify-content-center text-body-secondary">
                                <i class="bi bi-camera-video fs-2 mb-1"></i>
                                <small>Video 2 · Convertir a CSV</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="ratio ratio-16x9 rounded-3 overflow-hidden bg-body-tertiary
                                    d-flex align-items-center justify-content-center border">
                            <div
                                class="d-flex flex-column align-items-center justify-content-center text-body-secondary">
                                <i class="bi bi-camera-video fs-2 mb-1"></i>
                                <small>Video 3 · Subir el archivo</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Disclaimer -->
                <div class="alert alert-secondary d-flex gap-2 align-items-start small" role="alert">
                    <i class="bi bi-shield-exclamation mt-1"></i>
                    <div>
                        <strong>Aviso:</strong> el sistema <strong>no se hace responsable</strong> por el
                        mal llenado de los datos del archivo (SKUs duplicados, precios incorrectos, categorías mal
                        escritas, etc.). Verifica la información
                        antes de confirmar la carga.
                    </div>
                </div>

                <!-- Zona de carga -->
                <label for="archivoProductos" id="dropZone" class="d-flex flex-column align-items-center justify-content-center text-center
                              border border-2 border-dashed rounded-4 p-4 mb-0 bg-body-tertiary"
                    style="cursor:pointer; min-height:180px; transition:.2s;">
                    <i class="bi bi-cloud-arrow-up-fill text-primary mb-2" style="font-size:2.5rem;"></i>
                    <div class="fw-semibold">Haz clic o arrastra tu archivo CSV aquí</div>
                    <div class="text-body-secondary small mt-1">
                        Formato <strong>.csv</strong> (UTF-8) · máx. 5 MB
                    </div>
                    <input type="file" id="archivoProductos" accept=".csv" class="d-none"
                        onchange="importarProductos(this)">
                </label>

                <!-- Preview del archivo -->
                <div id="previewArchivo" class="d-none mt-3">
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3
                                bg-success-subtle border border-success-subtle">
                        <i class="bi bi-file-earmark-check-fill text-success fs-4"></i>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold small text-truncate" id="nombreArchivo"></div>
                            <div class="text-body-secondary small" id="tamanoArchivo"></div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle"
                            onclick="limpiarArchivoSeleccionado()" title="Quitar archivo">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                </div>

            </div>

            <!-- FOOTER -->
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    Cancelar
                </button>
                <button type="button" id="btnConfirmarImportar" class="btn btn-primary rounded-pill px-4 fw-semibold"
                    disabled onclick="confirmarImportar()">
                    <i class="bi bi-upload me-2"></i>Importar productos
                </button>
            </div>

        </div>
    </div>
</div>
<script>
    // ===== Carga masiva: preview + drag&drop =====
    document.addEventListener('DOMContentLoaded', () => {
        const inputArch = document.getElementById('archivoProductos');
        const dropZone = document.getElementById('dropZone');
        const preview = document.getElementById('previewArchivo');
        const nomArch = document.getElementById('nombreArchivo');
        const tamArch = document.getElementById('tamanoArchivo');
        const btnConfirm = document.getElementById('btnConfirmarImportar');

        const fmtBytes = b => {
            if (b < 1024) return b + ' B';
            if (b < 1024 * 1024) return (b / 1024).toFixed(1) + ' KB';
            return (b / (1024 * 1024)).toFixed(2) + ' MB';
        };

        const mostrarPreview = (file) => {
            if (!file) {
                preview.classList.add('d-none');
                btnConfirm.disabled = true;
                return;
            }
            nomArch.textContent = file.name;
            tamArch.textContent = fmtBytes(file.size);
            preview.classList.remove('d-none');
            btnConfirm.disabled = false;
        };

        // Selección normal
        inputArch.addEventListener('change', () => {
            mostrarPreview(inputArch.files[0]);
        });

        // Drag & drop
        ['dragenter', 'dragover'].forEach(evt =>
            dropZone.addEventListener(evt, e => {
                e.preventDefault();
                dropZone.classList.add('border-primary');
            })
        );
        ['dragleave', 'drop'].forEach(evt =>
            dropZone.addEventListener(evt, e => {
                e.preventDefault();
                dropZone.classList.remove('border-primary');
            })
        );
        dropZone.addEventListener('drop', e => {
            const f = e.dataTransfer.files[0];
            if (!f) return;
            if (!f.name.toLowerCase().endsWith('.csv')) {
                Swal.fire('Error', 'Solo se permiten archivos .csv', 'error');
                return;
            }
            inputArch.files = e.dataTransfer.files; // asigna para reutilizar importarProductos
            mostrarPreview(f);
        });

        // Limpiar al cerrar el modal
        document.getElementById('modalImportarProductos')
            .addEventListener('hidden.bs.modal', () => {
                inputArch.value = '';
                mostrarPreview(null);
            });
    });

    // Quitar archivo seleccionado
    function limpiarArchivoSeleccionado() {
        const inputArch = document.getElementById('archivoProductos');
        inputArch.value = '';
        inputArch.dispatchEvent(new Event('change'));
    }

    // Confirma e invoca tu importarProductos existente
    function confirmarImportar() {
        const inputArch = document.getElementById('archivoProductos');
        if (!inputArch.files[0]) {
            Swal.fire('Atención', 'Selecciona primero un archivo CSV.', 'warning');
            return;
        }
        importarProductos(inputArch); // ← tu función actual, sin cambios
    }
</script>
<!-- Incluir en la vista .php. Llamar con: descargarPlantillaProductos() -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.4.0/exceljs.min.js"></script>
<script>
    async function descargarPlantillaProductos() {
        const url = '/myvet/app/controllers/productosController.php';
        const almacenSesion = <?= intval($_SESSION['almacen_id'] > 0 ? $_SESSION['almacen_id'] : 1) ?>;
        const FILAS = 10;

        // 🔑 Texto que verá el usuario en el dropdown como pista
        const PLACEHOLDER_CATEGORIA = 'Escribe categoría';

        try {
            if (almacenSesion < 0) throw new Error('La sesión no tiene almacén.');

            const pedir = async (consulta) => {
                const r = await fetch(`${url}?${consulta}`);
                if (!r.ok) throw new Error('No se pudieron cargar las listas.');
                return r.json();
            };

            const [categorias, unidades] = await Promise.all([
                pedir(`action=getCategoriasJSON&idAlmacen=${almacenSesion}`),
                pedir('action=getUnidadesMedidaJSON')
            ]);

            if (!categorias.length || !unidades.length) {
                throw new Error('No hay categorías o unidades para mostrar.');
            }

            const libro = new ExcelJS.Workbook();
            const hoja = libro.addWorksheet('Productos', { views: [{ state: 'frozen', ySplit: 1 }] });
            const listas = libro.addWorksheet('Listas', { state: 'veryHidden' });

            // 🔑 Fila 1: placeholder visual (sin ID asociado)
            listas.getCell(1, 1).value = PLACEHOLDER_CATEGORIA;
            listas.getCell(1, 3).value = ''; // sin ID → fórmula devolverá ""

            // Fila 2 en adelante: categorías reales
            categorias.forEach((c, i) => {
                listas.getCell(i + 2, 1).value = c.nombre;
                listas.getCell(i + 2, 3).value = Number(c.id);
            });

            unidades.forEach((u, i) => listas.getCell(i + 1, 2).value = u.clave);

            // 🔑 Total de filas en columna A (placeholder + categorías reales)
            const totalCat = categorias.length + 1;

            hoja.columns = [
                { header: 'almacen', width: 14 },
                { header: 'sku', width: 18 },
                { header: 'nombre', width: 40 },
                { header: 'categoria', width: 28 },
                { header: 'unidad_reporte', width: 18 },
                { header: 'unidad_medida', width: 18 },
                { header: 'factor_conversion', width: 20 },
                ...['impuesto_iva', 'descripcion', 'fiscal_clave_prod', 'fiscal_clave_unidad',
                    'precio_minorista', 'precio_mayorista', 'precio_distribuidor', 'stock', 'stock_minimo']
                    .map(h => ({ header: h, width: h === 'descripcion' ? 40 : 20 })),
                { header: 'categoria_id', width: 14, hidden: true }
            ];
            hoja.getRow(1).font = { bold: true };

            const listaEstricta = (formula) => ({
                type: 'list',
                allowBlank: true,
                formulae: [formula],
                showErrorMessage: true,
                errorTitle: 'Valor no válido',
                error: 'Elige una opción de la lista.'
            });

            const listaCategoriaLibre = (formula) => ({
                type: 'list',
                allowBlank: true,
                formulae: [formula],
                showErrorMessage: false // deja escribir libremente
            });

            for (let f = 2; f <= FILAS + 1; f++) {
                const fila = hoja.getRow(f);

                for (let c = 1; c <= 16; c++) {
                    fila.getCell(c).protection = { locked: false };
                }

                // --- Almacén ---
                const almacen = fila.getCell(1);
                if (almacenSesion > 0) {
                    almacen.value = almacenSesion;
                    almacen.protection = { locked: true };
                } else {
                    almacen.dataValidation = {
                        type: 'whole',
                        operator: 'greaterThan',
                        formulae: [0],
                        allowBlank: true,
                        showErrorMessage: true,
                        error: 'Escribe el número del almacén.'
                    };
                }

                // --- Categoría (placeholder + reales, texto libre) ---
                fila.getCell(4).dataValidation = listaCategoriaLibre(
                    `Listas!$A$1:$A$${totalCat}`
                );

                // --- categoria_id oculto (fórmula) ---
                // Si elige placeholder o escribe una nueva → devuelve ""
                fila.getCell(17).value = {
                    formula:
                        `IFERROR(INDEX(Listas!$C$1:$C$${totalCat},` +
                        `MATCH(D${f},Listas!$A$1:$A$${totalCat},0)),"")`
                };

                [2, 10, 11].forEach(c => fila.getCell(c).numFmt = '@');

                [7, 12, 13, 14, 15, 16].forEach(c => {
                    fila.getCell(c).dataValidation = {
                        type: 'decimal',
                        operator: 'greaterThanOrEqual',
                        formulae: [0],
                        allowBlank: true,
                        showErrorMessage: true,
                        error: 'Escribe un número de 0 en adelante.'
                    };
                });

                // Unidades (estrictas)
                fila.getCell(5).dataValidation = listaEstricta(`Listas!$B$1:$B$${unidades.length}`);
                fila.getCell(6).dataValidation = listaEstricta(`Listas!$B$1:$B$${unidades.length}`);
            }

            await hoja.protect('', {
                selectLockedCells: true,
                selectUnlockedCells: true,
                formatColumns: true
            });

            const buffer = await libro.xlsx.writeBuffer();
            const enlace = document.createElement('a');
            enlace.href = URL.createObjectURL(new Blob([buffer], {
                type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            }));
            enlace.download = 'plantilla_productos.xlsx';
            enlace.click();
            setTimeout(() => URL.revokeObjectURL(enlace.href), 1000);

        } catch (e) {
            console.error(e);
            Swal.fire('Error', e.message, 'error');
        }
    }
</script>