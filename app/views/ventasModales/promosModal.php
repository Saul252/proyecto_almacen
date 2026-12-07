<!-- MODAL LISTADO DE OFERTAS -->
<div class="modal fade" id="modalListaOfertas" tabindex="-1" aria-labelledby="modalListaOfertasLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header border-0 pb-2 pt-4 px-4">
                <h5 class="modal-title fw-bold" id="modalListaOfertasLabel">
                    <i class="fas fa-tags text-primary me-2"></i>Productos en Oferta para vales en proxima compra
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body px-4 pb-4">
                <div class="table-responsive border rounded-3">
                    <table class="table table-sm table-hover align-middle mb-0" id="tablaModalOfertas">
                        <thead class="small text-body-secondary text-uppercase bg-body-tertiary">
                            <tr>

                                <th class="py-2">Producto</th>

                                <th class="text-end pe-3 py-2">Cantidad</th>
                                <th class="text-end py-2">POR CADA</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyModalOfertas">
                            <tr>
                                <td colspan="4" class="text-center text-body-secondary py-4">Cargando...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="modal-footer border-0 pt-0 pb-4 px-4">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
<script>
    /**
 * Consulta la lista de ofertas al backend y abre un modal mostrando todas.
 * @param {string} termino Opcional: filtra ofertas si se pasa un texto.
 */
    async function verProductosEnOferta(termino = '') {
        const modalEl = document.getElementById('modalListaOfertas');
        const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        const tbody = document.getElementById('tbodyModalOfertas');

        tbody.innerHTML = `
        <tr>
            <td colspan="4" class="text-center text-body-secondary py-4">
                <i class="fas fa-spinner fa-spin me-2"></i>Consultando ofertas...
            </td>
        </tr>`;

        modalInstance.show();

        try {
            const q = (termino || '').trim();
            const url = q !== ''
                ? `/myvet/app/controllers/ofertasController.php?action=buscar&q=${encodeURIComponent(q)}`
                : `/myvet/app/controllers/ofertasController.php?action=listar`;

            const resp = await fetch(url);
            const res = await resp.json();

            const lista = (res.success && Array.isArray(res.data)) ? res.data : [];

            if (lista.length === 0) {
                tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center text-body-secondary py-4">
                        No hay productos en oferta registrados.
                    </td>
                </tr>`;
                return;
            }

            tbody.innerHTML = lista.map(item => {
                const nombreProd = item.producto
                    ? `<strong>${item.producto}</strong> <small class="text-body-secondary"></small>`
                    : `Producto ID: ${item.producto_id}`;

                const cant = Number(item.cantidad) || 0;
                const fac = Number(item.factor) || 1;
                const enPresentacion = parseFloat((cant / fac).toFixed(2));

                const cantidadFinal = enPresentacion >= 1
                    ? `${enPresentacion} ${item.ur}`
                    : `${cant} ${item.um}`;
                return `
                <tr>
                   
                    <td>${nombreProd}</td>
                    <td class="text-end fw-semibold text-success">$${parseFloat(item.descuento || 0).toFixed(2)}</td>
                    <td class="text-end pe-3 fw-bold">${cantidadFinal}</td>
                </tr>`;
            }).join('');
        } catch (err) {
            console.error('Error al obtener ofertas:', err);
            tbody.innerHTML = `
            <tr>
                <td colspan="4" class="text-center text-danger py-4">
                    Error al cargar las ofertas.
                </td>
            </tr>`;
        }
    }
</script>